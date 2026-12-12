<?php

namespace App\Http\Requests\QuanLy;

use App\Models\Tang;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

/**
 * Dùng chung cho store() và update().
 * Đặt tại: app/Http/Requests/TangRequest.php
 */
class TangRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (int) Auth::guard('tai_khoan')->user()?->vai_tro === 1;
    }

    public function rules(): array
    {
        // Có giá trị khi sửa (PUT quanly/floors/{floor}), null khi thêm mới.
        $id = $this->route('floor') ?? $this->route('tang');

        return [
            // Mã tầng không được trùng. Nếu mã được phép trùng giữa các tòa,
            // thêm ->where('toa_nha_id', $this->input('toa_nha_id')) vào Rule::unique.
            'ma_tang' => ['required', 'string', 'max:50', Rule::unique('tang', 'ma_tang')->ignore($id)],
            'ten_tang' => ['required', 'string', 'max:100'],
            'toa_nha_id' => ['required', 'integer', 'exists:toa_nha,id'],
            'trang_thai' => ['required', Rule::in(array_keys(Tang::TRANG_THAI))],
        ];
    }

    public function attributes(): array
    {
        return [
            'ma_tang' => 'Mã tầng',
            'ten_tang' => 'Tên tầng',
            'toa_nha_id' => 'Tòa nhà',
            'trang_thai' => 'Trạng thái',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute không được để trống.',
            'max' => ':attribute không được vượt quá :max ký tự.',
            'unique' => ':attribute đã tồn tại.',
            'exists' => ':attribute không hợp lệ.',
            'integer' => ':attribute không hợp lệ.',
            'in' => ':attribute không hợp lệ.',
        ];
    }
}

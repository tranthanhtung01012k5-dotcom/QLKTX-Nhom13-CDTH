<?php

namespace App\Http\Requests\QuanLy;

use App\Models\ViPhamKiLuat;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ViPhamKiLuatRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'sinh_vien_id'    => ['required', 'integer', 'exists:sinh_vien,id'],
            'ten_vi_pham'     => ['required', 'string', 'max:150'],
            'hinh_thuc_xu_ly' => ['required', 'string', 'max:150'],
            'muc_phat'        => ['nullable', 'numeric', 'min:0', 'max:999999999'],
            'ngay_vi_pham'    => ['required', 'date'],
            'trang_thai'      => ['required', 'string', Rule::in(array_keys(ViPhamKiLuat::TRANG_THAI))],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'sinh_vien_id'    => 'Sinh viên',
            'ten_vi_pham'     => 'Loại vi phạm',
            'hinh_thuc_xu_ly' => 'Hình thức',
            'muc_phat'        => 'Mức phạt',
            'ngay_vi_pham'    => 'Ngày',
            'trang_thai'      => 'Trạng thái',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => ':attribute không được để trống.',
            'max'      => ':attribute không được vượt quá :max ký tự.',
            'exists'   => ':attribute không hợp lệ.',
            'integer'  => ':attribute không hợp lệ.',
            'numeric'  => ':attribute phải là số.',
            'min'      => ':attribute không được nhỏ hơn :min.',
            'date'     => ':attribute không đúng định dạng ngày.',
            'in'       => ':attribute không hợp lệ.',
        ];
    }
}

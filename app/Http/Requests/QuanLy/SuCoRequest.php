<?php

namespace App\Http\Requests\QuanLy;

use App\Models\SuCo;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class SuCoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (int) Auth::guard('tai_khoan')->user()?->vai_tro === 1;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'phong_id' => ['required', 'integer', 'exists:phong,id'],
            'loai_su_co' => ['required', 'string', 'max:100'],
            'vi_tri' => ['nullable', 'string', 'max:150'],
            'mo_ta' => ['required', 'string', 'max:2000'],
            'muc_do_uu_tien' => ['required', 'string', Rule::in(array_merge(SuCo::MUC_DO, array_keys(SuCo::MUC_DO_NHAN)))],
            'trang_thai' => ['required', 'string', Rule::in(array_keys(SuCo::TRANG_THAI))],
            'ghi_chu_xu_ly' => ['nullable', 'string', 'max:2000'],
            'quan_ly_id' => ['nullable', 'integer', 'exists:quan_ly,id'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'phong_id' => 'Phòng',
            'loai_su_co' => 'Loại sự cố',
            'vi_tri' => 'Vị trí',
            'mo_ta' => 'Mô tả',
            'muc_do_uu_tien' => 'Mức độ ưu tiên',
            'trang_thai' => 'Trạng thái',
            'ghi_chu_xu_ly' => 'Ghi chú xử lý',
            'quan_ly_id' => 'Người phụ trách',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => ':attribute không được để trống.',
            'max' => ':attribute không được vượt quá :max ký tự.',
            'exists' => ':attribute không hợp lệ.',
            'integer' => ':attribute không hợp lệ.',
            'in' => ':attribute không hợp lệ.',
        ];
    }
}

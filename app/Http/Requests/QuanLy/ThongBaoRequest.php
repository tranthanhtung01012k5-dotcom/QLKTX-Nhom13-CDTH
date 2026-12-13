<?php

namespace App\Http\Requests\QuanLy;

use App\Models\ThongBao;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ThongBaoRequest extends FormRequest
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
            'tieu_de'        => ['required', 'string', 'max:200'],
            'doi_tuong_nhan' => ['required', 'string', 'max:100'],
            'ngay_tao'       => ['required', 'date'],
            'trang_thai'     => ['required', 'string', Rule::in(array_keys(ThongBao::TRANG_THAI))],
            'noi_dung'       => ['nullable', 'string', 'max:5000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'tieu_de'        => 'Tiêu đề',
            'doi_tuong_nhan' => 'Đối tượng',
            'ngay_tao'       => 'Ngày',
            'trang_thai'     => 'Trạng thái',
            'noi_dung'       => 'Nội dung',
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
            'date'     => ':attribute không đúng định dạng ngày.',
            'in'       => ':attribute không hợp lệ.',
        ];
    }
}

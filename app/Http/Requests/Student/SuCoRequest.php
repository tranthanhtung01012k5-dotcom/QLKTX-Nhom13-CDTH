<?php

namespace App\Http\Requests\Student;

use App\Models\SuCo;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SuCoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'loai_su_co' => ['required', Rule::in(SuCo::LOAI)],
            'vi_tri' => ['required', 'string', 'max:150'],
            'muc_do_uu_tien' => ['required', Rule::in(SuCo::MUC_DO)],
            'mo_ta' => ['required', 'string', 'min:10', 'max:2000'],
            'anh_minh_hoa' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'xoa_anh' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'loai_su_co.required' => 'Vui lòng chọn loại sự cố.',
            'loai_su_co.in' => 'Loại sự cố không hợp lệ.',
            'vi_tri.required' => 'Vui lòng nhập vị trí xảy ra sự cố.',
            'vi_tri.max' => 'Vị trí không được vượt quá 150 ký tự.',
            'muc_do_uu_tien.required' => 'Vui lòng chọn mức độ ưu tiên.',
            'muc_do_uu_tien.in' => 'Mức độ ưu tiên không hợp lệ.',
            'mo_ta.required' => 'Vui lòng mô tả sự cố.',
            'mo_ta.min' => 'Mô tả cần có ít nhất 10 ký tự.',
            'mo_ta.max' => 'Mô tả không được vượt quá 2000 ký tự.',
            'anh_minh_hoa.image' => 'Ảnh minh họa phải là tệp hình ảnh.',
            'anh_minh_hoa.mimes' => 'Ảnh minh họa chỉ chấp nhận JPG, PNG hoặc WEBP.',
            'anh_minh_hoa.max' => 'Ảnh minh họa không được vượt quá 4 MB.',
            'anh_minh_hoa.uploaded' => 'Tải ảnh lên thất bại (có thể do dung lượng quá lớn).',
        ];
    }
}

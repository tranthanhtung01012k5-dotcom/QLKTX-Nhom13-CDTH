<?php

namespace App\Http\Requests\Student;

use Illuminate\Foundation\Http\FormRequest;

class YeuCauRoiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'ngay_roi' => ['required', 'date', 'after_or_equal:today'],
            'ly_do' => ['required', 'string', 'min:10', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'ngay_roi.required' => 'Vui lòng chọn ngày muốn rời KTX.',
            'ngay_roi.date' => 'Ngày rời KTX không hợp lệ.',
            'ngay_roi.after_or_equal' => 'Ngày rời KTX không được là ngày trong quá khứ.',
            'ly_do.required' => 'Vui lòng nhập lý do rời KTX.',
            'ly_do.min' => 'Lý do cần có ít nhất 10 ký tự.',
            'ly_do.max' => 'Lý do không được vượt quá 1000 ký tự.',
        ];
    }
}

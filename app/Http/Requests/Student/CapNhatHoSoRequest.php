<?php

namespace App\Http\Requests\Student;

use Illuminate\Foundation\Http\FormRequest;

class CapNhatHoSoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'so_dien_thoai' => ['required', 'string', 'regex:/^(0|\+84)[0-9]{9}$/'],
            'email' => ['nullable', 'email:rfc', 'max:120'],
            'dia_chi' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'so_dien_thoai.required' => 'Vui lòng nhập số điện thoại.',
            'so_dien_thoai.regex' => 'Số điện thoại không hợp lệ (ví dụ: 0912345678).',
            'email.email' => 'Email không đúng định dạng.',
            'email.max' => 'Email không được vượt quá 120 ký tự.',
            'dia_chi.max' => 'Địa chỉ không được vượt quá 255 ký tự.',
        ];
    }
}

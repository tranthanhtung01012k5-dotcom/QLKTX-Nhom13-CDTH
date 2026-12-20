<?php

namespace App\Http\Requests\Student;

use Illuminate\Foundation\Http\FormRequest;

class DoiMatKhauRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'mat_khau_hien_tai' => ['required', 'string'],
            'mat_khau_moi' => ['required', 'string', 'confirmed', 'different:mat_khau_hien_tai', 'min:8',
                function (string $attribute, mixed $value, \Closure $fail) {
                    if (! preg_match('/\pL/u', (string) $value)) {
                        $fail('Mật khẩu mới phải có ít nhất một chữ cái.');
                    }
                    if (! preg_match('/\pN/u', (string) $value)) {
                        $fail('Mật khẩu mới phải có ít nhất một chữ số.');
                    }
                },
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'mat_khau_hien_tai.required' => 'Vui lòng nhập mật khẩu hiện tại.',
            'mat_khau_moi.required' => 'Vui lòng nhập mật khẩu mới.',
            'mat_khau_moi.confirmed' => 'Xác nhận mật khẩu mới không khớp.',
            'mat_khau_moi.different' => 'Mật khẩu mới phải khác mật khẩu hiện tại.',
            'mat_khau_moi.min' => 'Mật khẩu mới cần có ít nhất 8 ký tự.',
        ];
    }
}

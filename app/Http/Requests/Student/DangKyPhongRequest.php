<?php

namespace App\Http\Requests\Student;

use Illuminate\Foundation\Http\FormRequest;

class DangKyPhongRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'loai_phong_id' => ['required', 'integer', 'exists:loai_phong,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'loai_phong_id.required' => 'Vui lòng chọn loại phòng muốn đăng ký.',
            'loai_phong_id.integer' => 'Loại phòng không hợp lệ.',
            'loai_phong_id.exists' => 'Loại phòng không tồn tại.',
        ];
    }
}

<?php

namespace App\Http\Requests\QuanLy;

use App\Models\SinhVien;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class SinhVienRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (int) Auth::guard('tai_khoan')->user()?->vai_tro === 1;
    }

    protected function prepareForValidation(): void
    {
        $code = $this->input('ma_sinh_vien');
        if (is_string($code)) {
            $this->merge(['ma_sinh_vien' => mb_strtoupper(trim($code))]);
        }

        $fullName = $this->input('ho_va_ten');
        if (is_string($fullName)) {
            $this->merge(['ho_va_ten' => trim($fullName)]);
        }
    }

    public function rules(): array
    {
        $routeStudent = $this->route('sinh_vien');
        $studentId = $routeStudent instanceof SinhVien ? $routeStudent->getKey() : $routeStudent;

        $studentCodeRules = [
            'required',
            'string',
            'max:50',
            Rule::unique('sinh_vien', 'ma_sinh_vien')->ignore($studentId),
        ];

        if ($this->isMethod('POST')) {
            $studentCodeRules[] = Rule::unique('tai_khoan', 'ten_dang_nhap');
        }

        return [
            'ma_sinh_vien' => $studentCodeRules,
            'ho_va_ten' => ['required', 'string', 'max:120'],
            'lop' => ['nullable', 'string', 'max:50'],
            'ngay_sinh' => ['nullable', 'date', 'before_or_equal:today'],
            'khoa_hoc' => ['nullable', 'string', 'max:50'],
            'so_cccd' => ['nullable', 'string', 'max:20', Rule::unique('sinh_vien', 'so_cccd')->ignore($studentId)],
            'so_dien_thoai' => ['nullable', 'string', 'max:20'],
            'dia_chi' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:120'],
            'phong_id' => ['nullable', 'integer', 'exists:phong,id'],
        ];
    }

    public function attributes(): array
    {
        return [
            'ma_sinh_vien' => 'Mã sinh viên',
            'ho_va_ten' => 'Họ và tên',
            'lop' => 'Lớp',
            'ngay_sinh' => 'Ngày sinh',
            'khoa_hoc' => 'Khóa học',
            'so_cccd' => 'Số CCCD',
            'so_dien_thoai' => 'Số điện thoại',
            'dia_chi' => 'Địa chỉ',
            'email' => 'Email',
            'phong_id' => 'Phòng ở',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute không được để trống.',
            'unique' => ':attribute đã tồn tại.',
            'email' => ':attribute không đúng định dạng.',
            'date' => ':attribute không hợp lệ.',
            'before_or_equal' => ':attribute không thể ở trong tương lai.',
            'exists' => ':attribute được chọn không tồn tại.',
            'integer' => ':attribute không hợp lệ.',
            'max' => ':attribute không được vượt quá :max ký tự.',
        ];
    }
}

<?php

namespace App\Http\Requests\QuanLy;

use App\Models\DotDangKy;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class DotDangKyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (int) Auth::guard('tai_khoan')->user()?->vai_tro === 1;
    }

    protected function prepareForValidation(): void
    {
        $code = $this->input('ma_dot');
        if (is_string($code)) {
            $this->merge(['ma_dot' => mb_strtoupper(trim($code))]);
        }

        $name = $this->input('ten_dot');
        if (is_string($name)) {
            $this->merge(['ten_dot' => trim($name)]);
        }
    }

    public function rules(): array
    {
        $routePeriod = $this->route('dot_dang_ky');
        $periodId = $routePeriod instanceof DotDangKy ? $routePeriod->getKey() : $routePeriod;

        return [
            'ma_dot' => ['required', 'string', 'max:50', Rule::unique('dot_dang_ky', 'ma_dot')->ignore($periodId)],
            'ten_dot' => ['required', 'string', 'max:150'],
            'ngay_bat_dau' => ['nullable', 'date'],
            'ngay_ket_thuc' => ['nullable', 'date', 'after_or_equal:ngay_bat_dau'],
            'chi_tieu' => ['required', 'integer', 'min:0'],
            'trang_thai' => ['required', Rule::in(['Mo', 'Dong'])],
        ];
    }

    public function attributes(): array
    {
        return [
            'ma_dot' => 'Mã đợt',
            'ten_dot' => 'Tên đợt',
            'ngay_bat_dau' => 'Ngày bắt đầu',
            'ngay_ket_thuc' => 'Ngày kết thúc',
            'chi_tieu' => 'Chỉ tiêu',
            'trang_thai' => 'Trạng thái',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute không được để trống.',
            'unique' => ':attribute đã tồn tại.',
            'max' => ':attribute không được vượt quá :max ký tự.',
            'date' => ':attribute không hợp lệ.',
            'after_or_equal' => 'Ngày kết thúc phải sau hoặc cùng ngày bắt đầu.',
            'integer' => ':attribute phải là số nguyên.',
            'min' => ':attribute không được nhỏ hơn :min.',
            'in' => ':attribute không hợp lệ.',
        ];
    }
}

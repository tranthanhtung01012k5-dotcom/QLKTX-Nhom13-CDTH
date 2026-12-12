<?php

namespace App\Http\Requests\QuanLy;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UpdateToaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (int) Auth::guard('tai_khoan')->user()?->vai_tro === 1;
    }

    public function rules(): array
    {
        $toa = $this->route('toa'); // tòa đang sửa

        return [
            'ma_toa' => ['required', 'max:50', 'starts_with:TN', Rule::unique($toa->getTable(), 'ma_toa')->ignore($toa)],
            'ten_toa' => ['required', 'max:255'],
            'so_tang' => ['required', 'integer', 'min:1'],
            'trang_thai' => ['required', Rule::in(['Dang hoat dong', 'Ngung hoat dong', 'Dang sua chua'])],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute không được để trống.',
            'max' => ':attribute không được quá :max ký tự.',
            'ma_toa.unique' => 'Mã tòa đã tồn tại.',
            'so_tang.integer' => 'Số tầng phải là số nguyên.',
            'so_tang.min' => 'Số tầng phải từ 1 trở lên.',
            'trang_thai.in' => 'Trạng thái không hợp lệ.',
        ];
    }

    public function attributes(): array
    {
        return [
            'ma_toa' => 'Mã tòa',
            'ten_toa' => 'Tên tòa',
            'so_tang' => 'Số tầng',
            'trang_thai' => 'Trạng thái',
        ];
    }
}

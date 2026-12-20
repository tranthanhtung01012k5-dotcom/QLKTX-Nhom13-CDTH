<?php

namespace App\Http\Requests\QuanLy;

use App\Models\SinhVien;
use App\Models\ViPhamKiLuat;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class ViPhamKiLuatRequest extends FormRequest
{
    private bool $ambiguousStudent = false;

    public function authorize(): bool
    {
        return (int) Auth::guard('tai_khoan')->user()?->vai_tro === 1;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('ma_sinh_vien')) {
            $keyword = trim((string) $this->input('ma_sinh_vien', ''));
            $selectedId = $this->filled('sinh_vien_id') ? (int) $this->input('sinh_vien_id') : null;
            $resolved = SinhVien::resolveForLookup($keyword, $selectedId);
            $this->ambiguousStudent = $resolved['ambiguous'];

            $this->merge([
                'ma_sinh_vien' => $keyword,
                'sinh_vien_id' => $resolved['id'],
            ]);
        }
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'ma_sinh_vien' => [Rule::requiredIf($this->has('ma_sinh_vien')), 'nullable', 'string', 'max:50'],
            'sinh_vien_id' => [Rule::requiredIf(! $this->has('ma_sinh_vien')), 'nullable', 'integer', 'exists:sinh_vien,id'],
            'ten_vi_pham' => ['required', 'string', 'max:150'],
            'ten_vi_pham_khac' => ['nullable', 'string', 'max:150', 'required_if:ten_vi_pham,Khác'],
            'hinh_thuc_xu_ly' => ['required', 'string', 'max:150'],
            'muc_phat' => ['nullable', 'numeric', 'min:0', 'max:999999999'],
            'ngay_vi_pham' => ['required', 'date'],
            'trang_thai' => ['required', 'string', Rule::in(array_keys(ViPhamKiLuat::TRANG_THAI))],
            'ly_do_huy' => ['nullable', 'string', 'max:2000', Rule::requiredIf($this->input('trang_thai') === 'Da huy')],
        ];
    }

    /**
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if (
                    $this->has('ma_sinh_vien')
                    && filled($this->input('ma_sinh_vien'))
                    && blank($this->input('sinh_vien_id'))
                ) {
                    $message = $this->ambiguousStudent
                        ? 'Có nhiều sinh viên trùng tên, vui lòng chọn từ danh sách gợi ý hoặc nhập MSSV.'
                        : 'Không tìm thấy sinh viên phù hợp với tên hoặc mã số này.';

                    $validator->errors()->add('ma_sinh_vien', $message);
                }
            },
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'ma_sinh_vien' => 'Sinh viên',
            'sinh_vien_id' => 'Sinh viên',
            'ten_vi_pham' => 'Loại vi phạm',
            'ten_vi_pham_khac' => 'Loại vi phạm khác',
            'hinh_thuc_xu_ly' => 'Hình thức',
            'muc_phat' => 'Mức phạt',
            'ngay_vi_pham' => 'Ngày',
            'trang_thai' => 'Trạng thái',
            'ly_do_huy' => 'Lý do hủy vi phạm',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => ':attribute không được để trống.',
            'required_if' => ':attribute không được để trống.',
            'max' => ':attribute không được vượt quá :max ký tự.',
            'exists' => ':attribute không hợp lệ.',
            'integer' => ':attribute không hợp lệ.',
            'numeric' => ':attribute phải là số.',
            'min' => ':attribute không được nhỏ hơn :min.',
            'date' => ':attribute không đúng định dạng ngày.',
            'in' => ':attribute không hợp lệ.',
        ];
    }
}

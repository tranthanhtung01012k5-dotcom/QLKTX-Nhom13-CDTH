<?php

namespace App\Http\Requests\QuanLy;

use App\Models\SinhVien;
use App\Models\ThongBao;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class ThongBaoRequest extends FormRequest
{
    private bool $ambiguousStudent = false;

    public function authorize(): bool
    {
        return (int) Auth::guard('tai_khoan')->user()?->vai_tro === 1;
    }

    protected function prepareForValidation(): void
    {
        $audience = (string) $this->input('doi_tuong_nhan', '');

        if ($audience !== 'Theo toa nha') {
            $this->merge(['toa_nha_id' => null]);
        }

        if ($audience !== 'Theo phong') {
            $this->merge(['phong_id' => null]);
        }

        if ($audience !== 'Sinh vien chi dinh') {
            if ($this->has('ma_sinh_vien') || $this->has('sinh_vien_id')) {
                $this->merge([
                    'ma_sinh_vien' => '',
                    'sinh_vien_id' => null,
                ]);
            }

            return;
        }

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
        $audience = (string) $this->input('doi_tuong_nhan', '');
        $isTargetedStudent = $audience === 'Sinh vien chi dinh';

        return [
            'tieu_de' => ['required', 'string', 'max:200'],
            'doi_tuong_nhan' => ['required', 'string', Rule::in(array_keys(ThongBao::DOI_TUONG))],
            'toa_nha_id' => [
                'nullable',
                'integer',
                Rule::requiredIf($audience === 'Theo toa nha'),
                'exists:toa_nha,id',
            ],
            'phong_id' => [
                'nullable',
                'integer',
                Rule::requiredIf($audience === 'Theo phong'),
                'exists:phong,id',
            ],
            'ma_sinh_vien' => [
                'nullable',
                'string',
                'max:50',
                Rule::requiredIf($isTargetedStudent && $this->has('ma_sinh_vien')),
            ],
            'sinh_vien_id' => [
                'nullable',
                'integer',
                Rule::requiredIf($isTargetedStudent && ! $this->has('ma_sinh_vien')),
                'exists:sinh_vien,id',
            ],
            'ngay_tao' => ['required', 'date'],
            'trang_thai' => ['required', 'string', Rule::in(array_keys(ThongBao::TRANG_THAI))],
            'noi_dung' => ['nullable', 'string', 'max:5000'],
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
                    $this->input('doi_tuong_nhan') === 'Sinh vien chi dinh'
                    && $this->has('ma_sinh_vien')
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
            'tieu_de' => 'Tiêu đề',
            'doi_tuong_nhan' => 'Đối tượng',
            'toa_nha_id' => 'Tòa nhà',
            'phong_id' => 'Phòng',
            'ma_sinh_vien' => 'Sinh viên chỉ định',
            'sinh_vien_id' => 'Sinh viên chỉ định',
            'ngay_tao' => 'Ngày',
            'trang_thai' => 'Trạng thái',
            'noi_dung' => 'Nội dung',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => ':attribute không được để trống.',
            'max' => ':attribute không được vượt quá :max ký tự.',
            'date' => ':attribute không đúng định dạng ngày.',
            'exists' => ':attribute không hợp lệ.',
            'integer' => ':attribute không hợp lệ.',
            'in' => ':attribute không hợp lệ.',
        ];
    }
}

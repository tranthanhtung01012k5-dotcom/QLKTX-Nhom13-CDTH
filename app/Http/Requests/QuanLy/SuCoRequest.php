<?php

namespace App\Http\Requests\QuanLy;

use App\Models\SuCo;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SuCoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $incidentType = $this->input('loai_su_co_kieu');
        $customType = trim((string) $this->input('loai_su_co_tuy_chinh', ''));

        $this->merge([
            'loai_su_co' => $incidentType === 'Khác' ? $customType : $incidentType,
        ]);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'toa_nha_id' => ['required', 'integer', 'exists:toa_nha,id'],
            'tang_id' => [
                'required',
                'integer',
                Rule::exists('tang', 'id')->where('toa_nha_id', $this->input('toa_nha_id')),
            ],
            'phong_id' => [
                'required',
                'integer',
                Rule::exists('phong', 'id')->where('tang_id', $this->input('tang_id')),
            ],
            'loai_su_co_kieu' => ['required', 'string', Rule::in(SuCo::LOAI)],
            'loai_su_co_tuy_chinh' => ['required_if:loai_su_co_kieu,Khác', 'nullable', 'string', 'max:100'],
            'loai_su_co' => ['required', 'string', 'max:100'],
            'vi_tri' => ['nullable', 'string', 'max:150'],
            'mo_ta' => ['required', 'string', 'max:2000'],
            'muc_do_uu_tien' => ['required', 'string', Rule::in(array_merge(SuCo::MUC_DO, array_keys(SuCo::MUC_DO_NHAN)))],
            'trang_thai' => ['required', 'string', Rule::in(array_keys(SuCo::TRANG_THAI))],
            'ghi_chu_xu_ly' => ['nullable', 'string', 'max:2000'],
            'quan_ly_id' => ['nullable', 'integer', 'exists:quan_ly,id'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'toa_nha_id' => 'Tòa nhà',
            'tang_id' => 'Tầng',
            'phong_id' => 'Phòng',
            'loai_su_co_kieu' => 'Loại sự cố',
            'loai_su_co_tuy_chinh' => 'Loại sự cố khác',
            'loai_su_co' => 'Loại sự cố',
            'vi_tri' => 'Vị trí',
            'mo_ta' => 'Mô tả',
            'muc_do_uu_tien' => 'Mức độ ưu tiên',
            'trang_thai' => 'Trạng thái',
            'ghi_chu_xu_ly' => 'Ghi chú xử lý',
            'quan_ly_id' => 'Người phụ trách',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => ':attribute không được để trống.',
            'required_if' => 'Vui lòng nhập :attribute khi chọn Khác.',
            'max' => ':attribute không được vượt quá :max ký tự.',
            'exists' => ':attribute không hợp lệ hoặc không thuộc lựa chọn phía trên.',
            'integer' => ':attribute không hợp lệ.',
            'in' => ':attribute không hợp lệ.',
        ];
    }
}

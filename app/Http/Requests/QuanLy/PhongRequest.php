<?php

namespace App\Http\Requests\QuanLy;

use App\Models\Phong;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class PhongRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (int) Auth::guard('tai_khoan')->user()?->vai_tro === 1;
    }

    protected function prepareForValidation(): void
    {
        $code = $this->input('ma_phong');

        if (is_string($code)) {
            $this->merge(['ma_phong' => mb_strtoupper(trim($code))]);
        }
    }

    public function rules(): array
    {
        $routeRoom = $this->route('phong');
        $roomId = $routeRoom instanceof Phong ? $routeRoom->getKey() : $routeRoom;
        $buildingId = is_numeric($this->input('toa_nha_id')) ? (int) $this->input('toa_nha_id') : 0;

        return [
            'ma_phong' => ['required', 'string', 'max:50', Rule::unique('phong', 'ma_phong')->ignore($roomId)],
            'ten_phong' => ['required', 'string', 'max:100'],
            'toa_nha_id' => ['required', 'integer', 'exists:toa_nha,id'],
            'tang_id' => ['required', 'integer', Rule::exists('tang', 'id')->where('toa_nha_id', $buildingId)],
            'loai_phong_id' => ['nullable', 'integer', 'exists:loai_phong,id'],
            'loai_phong' => ['required_without:loai_phong_id', 'nullable', 'string', 'max:50'],
            'mo_ta' => ['nullable', 'string', 'max:2000'],
            'suc_chua' => ['required', 'integer', 'min:1', 'max:100'],
            'gia_phong' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'trang_thai' => ['required', Rule::in(['Trong', 'Bao tri', 'Khoa', 'Dong cua', 'Ngung hoat dong'])],
        ];
    }

    public function attributes(): array
    {
        return [
            'ma_phong' => 'Mã phòng',
            'ten_phong' => 'Tên phòng',
            'toa_nha_id' => 'Tòa nhà',
            'tang_id' => 'Tầng',
            'loai_phong_id' => 'Loại phòng',
            'loai_phong' => 'Loại phòng',
            'mo_ta' => 'Mô tả',
            'suc_chua' => 'Sức chứa',
            'gia_phong' => 'Giá phòng',
            'trang_thai' => 'Tình trạng khai thác',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute không được để trống.',
            'required_without' => 'Hãy chọn loại phòng trong danh mục hoặc nhập tên loại phòng.',
            'max' => ':attribute không được vượt quá :max ký tự.',
            'unique' => ':attribute đã tồn tại.',
            'exists' => ':attribute không hợp lệ.',
            'integer' => ':attribute phải là số nguyên.',
            'numeric' => ':attribute phải là số.',
            'min' => ':attribute phải lớn hơn hoặc bằng :min.',
            'in' => ':attribute không hợp lệ.',
        ];
    }
}

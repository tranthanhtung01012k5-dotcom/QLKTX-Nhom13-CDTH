<?php

namespace Tests\Unit\Requests;

use App\Http\Requests\DangNhapRequest;
use App\Http\Requests\QuanLy\DotDangKyRequest;
use App\Http\Requests\QuanLy\StoreToaRequest;
use App\Http\Requests\QuanLy\SuCoRequest;
use Illuminate\Support\Facades\Validator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class FormRequestRulesTest extends TestCase
{
    /**
     * @return array<string, array{array<string, mixed>, bool, array<int, string>}>
     */
    public static function loginValidationProvider(): array
    {
        return [
            'hop le day du' => [
                ['username' => 'SV2026001', 'password' => '123456'],
                true,
                [],
            ],
            'thieu username' => [
                ['username' => '', 'password' => '123456'],
                false,
                ['username'],
            ],
            'thieu password' => [
                ['username' => 'SV2026001', 'password' => ''],
                false,
                ['password'],
            ],
            'username vuot qua 100 ky tu' => [
                ['username' => str_repeat('A', 101), 'password' => '123456'],
                false,
                ['username'],
            ],
        ];
    }

    #[Test]
    #[DataProvider('loginValidationProvider')]
    public function dang_nhap_request_cac_du_lieu_dau_vao_kiem_tra_validate_dung(
        array $data,
        bool $shouldPass,
        array $expectedErrorKeys,
    ): void {
        // Arrange
        $request = new DangNhapRequest;

        // Act
        $validator = Validator::make($data, $request->rules(), $request->messages());

        // Assert
        $this->assertSame($shouldPass, ! $validator->fails());
        foreach ($expectedErrorKeys as $key) {
            $this->assertTrue($validator->errors()->has($key));
        }
    }

    #[Test]
    public function dang_nhap_request_authorize_luon_cho_phep_true(): void
    {
        // Arrange
        $request = new DangNhapRequest;

        // Act
        $authorized = $request->authorize();

        // Assert
        $this->assertTrue($authorized);
    }

    #[Test]
    public function dot_dang_ky_request_ngay_ket_thuc_truoc_ngay_bat_dau_that_bai_validate(): void
    {
        // Arrange
        $rules = [
            'ngay_bat_dau' => ['nullable', 'date'],
            'ngay_ket_thuc' => ['nullable', 'date', 'after_or_equal:ngay_bat_dau'],
            'chi_tieu' => ['required', 'integer', 'min:0'],
            'trang_thai' => ['required', 'in:Mo,Dong'],
        ];
        $request = new DotDangKyRequest;

        // Act
        $validator = Validator::make([
            'ngay_bat_dau' => '2026-11-10',
            'ngay_ket_thuc' => '2026-11-05',
            'chi_tieu' => -1,
            'trang_thai' => 'Khac',
        ], $rules, $request->messages(), $request->attributes());

        // Assert
        $this->assertTrue($validator->fails());
        $this->assertTrue($validator->errors()->has('ngay_ket_thuc'));
        $this->assertTrue($validator->errors()->has('chi_tieu'));
        $this->assertTrue($validator->errors()->has('trang_thai'));
    }

    #[Test]
    public function store_toa_request_ma_toa_khong_bat_dau_bang_t_n_that_bai_validate(): void
    {
        // Arrange
        $rules = [
            'ma_toa' => ['required', 'max:50', 'starts_with:TN'],
            'ten_toa' => ['required', 'max:255'],
            'so_tang' => ['required', 'integer', 'min:1'],
            'trang_thai' => ['required', 'in:Dang hoat dong,Ngung hoat dong,Dang sua chua'],
        ];
        $request = new StoreToaRequest;

        // Act
        $validator = Validator::make([
            'ma_toa' => 'AB01',
            'ten_toa' => 'Tòa A',
            'so_tang' => 0,
            'trang_thai' => 'Dang hoat dong',
        ], $rules, $request->messages(), $request->attributes());

        // Assert
        $this->assertTrue($validator->fails());
        $this->assertTrue($validator->errors()->has('ma_toa'));
        $this->assertTrue($validator->errors()->has('so_tang'));
    }

    #[Test]
    public function su_co_request_chon_loai_khac_nhung_khong_nhap_tuy_chinh_that_bai_validate(): void
    {
        // Arrange
        $request = new SuCoRequest;
        $rules = [
            'loai_su_co_kieu' => ['required', 'string'],
            'loai_su_co_tuy_chinh' => ['required_if:loai_su_co_kieu,Khác', 'nullable', 'string', 'max:100'],
            'mo_ta' => ['required', 'string', 'max:2000'],
        ];

        // Act
        $validator = Validator::make([
            'loai_su_co_kieu' => 'Khác',
            'loai_su_co_tuy_chinh' => '',
            'mo_ta' => 'Mô tả sự cố',
        ], $rules, $request->messages(), $request->attributes());

        // Assert
        $this->assertTrue($validator->fails());
        $this->assertTrue($validator->errors()->has('loai_su_co_tuy_chinh'));
    }
}

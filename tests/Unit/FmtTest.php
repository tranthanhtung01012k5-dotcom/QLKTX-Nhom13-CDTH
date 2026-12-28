<?php

namespace Tests\Unit;

use App\Support\Fmt;
use Carbon\Carbon;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class FmtTest extends TestCase
{
    /**
     * @return array<string, array{float|int|string|null, string}>
     */
    public static function vndProvider(): array
    {
        return [
            'so nguyen duong' => [1500000, '1.500.000 ₫'],
            'so thap phan lam tron' => [123456.78, '123.457 ₫'],
            'chuoi so' => ['250000', '250.000 ₫'],
            'gia tri khong' => [0, '0 ₫'],
            'gia tri null' => [null, '0 ₫'],
            'so am' => [-50000, '-50.000 ₫'],
        ];
    }

    #[Test]
    #[DataProvider('vndProvider')]
    public function vnd_cac_gia_tri_bien_tra_ve_chuoi_tien_te_dung(float|int|string|null $input, string $expected): void
    {
        // Arrange — du lieu dau vao duoc cung cap boi DataProvider

        // Act
        $result = Fmt::vnd($input);

        // Assert
        $this->assertSame($expected, $result);
    }

    #[Test]
    public function date_gia_tri_null_hoac_rong_tra_ve_gach_ngang(): void
    {
        // Arrange
        $nullValue = null;
        $emptyValue = '';

        // Act
        $fromNull = Fmt::date($nullValue);
        $fromEmpty = Fmt::date($emptyValue);

        // Assert
        $this->assertSame('—', $fromNull);
        $this->assertSame('—', $fromEmpty);
    }

    #[Test]
    public function date_chuoi_ngay_va_carbon_tra_ve_dung_dinh_dang(): void
    {
        // Arrange
        $dateString = '2026-10-18';
        $carbon = Carbon::create(2026, 12, 25, 14, 30, 0);

        // Act
        $fromString = Fmt::date($dateString);
        $fromCarbon = Fmt::date($carbon, 'Y/m/d');

        // Assert
        $this->assertSame('18/10/2026', $fromString);
        $this->assertSame('2026/12/25', $fromCarbon);
    }

    #[Test]
    public function datetime_gia_tri_hop_le_va_null_tra_ve_dung_dinh_dang(): void
    {
        // Arrange
        $carbon = Carbon::create(2026, 12, 25, 9, 5, 0);

        // Act
        $formatted = Fmt::datetime($carbon);
        $nullResult = Fmt::datetime(null);

        // Assert
        $this->assertSame('25/12/2026 09:05', $formatted);
        $this->assertSame('—', $nullResult);
    }

    /**
     * @return array<string, array{?string, string}>
     */
    public static function initialsProvider(): array
    {
        return [
            'ho ten day du tieng viet' => ['Nguyễn Văn An', 'A'],
            'ten co dau tieng viet' => ['Trần Thị Ánh', 'Á'],
            'mot tu duy nhat' => ['minh', 'M'],
            'nhieu khoang trang thua' => ['   Lê   Thu   Hà   ', 'H'],
            'chuoi rong' => ['', '?'],
            'gia tri null' => [null, '?'],
        ];
    }

    #[Test]
    #[DataProvider('initialsProvider')]
    public function initials_cac_truong_hop_ten_tra_ve_chu_cai_dau_cua_ten(?string $name, string $expected): void
    {
        // Arrange — du lieu dau vao duoc cung cap boi DataProvider

        // Act
        $result = Fmt::initials($name);

        // Assert
        $this->assertSame($expected, $result);
    }
}

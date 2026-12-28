<?php

namespace Tests\Unit;

use App\Models\ViPhamKiLuat;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class ViPhamKiLuatTest extends TestCase
{
    /**
     * @return array<string, array{?string, string, string, string}>
     */
    public static function statusProvider(): array
    {
        return [
            'da ghi nhan' => ['Da ghi nhan', 'Da ghi nhan', 'Mới ghi nhận', 'wa'],
            'dang xu ly' => ['Dang xu ly', 'Dang xu ly', 'Đang xử lý', 'wa'],
            'da xu ly' => ['Da xu ly', 'Da xu ly', 'Đã xử lý', 'ok'],
            'da huy' => ['Da huy', 'Da huy', 'Đã hủy', 'er'],
            'gia tri la fallback ve da ghi nhan' => ['Khong hop le', 'Da ghi nhan', 'Mới ghi nhận', 'wa'],
            'null fallback ve da ghi nhan' => [null, 'Da ghi nhan', 'Mới ghi nhận', 'wa'],
        ];
    }

    #[Test]
    #[DataProvider('statusProvider')]
    public function trang_thai_code_label_css_cac_trang_thai_tra_ve_dung_gia_tri(
        ?string $status,
        string $expectedCode,
        string $expectedLabel,
        string $expectedCss,
    ): void {
        // Arrange
        $viPham = (new ViPhamKiLuat)->forceFill(['trang_thai' => $status]);

        // Act & Assert
        $this->assertSame($expectedCode, $viPham->trangThaiCode());
        $this->assertSame($expectedLabel, $viPham->trangThaiLabel());
        $this->assertSame($expectedCss, $viPham->trangThaiCss());
    }

    /**
     * @return array<string, array{?string, bool}>
     */
    public static function fineMethodProvider(): array
    {
        return [
            'phat tien co dau' => ['Phạt tiền', true],
            'phat tien va thu giu' => ['Phạt tiền và thu giữ thiết bị', true],
            'phat tien khong dau chu hoa' => ['PHAT TIEN 200K', true],
            'canh cao khong phat tien' => ['Cảnh cáo', false],
            'nhac nho khong phat tien' => ['Nhắc nhở', false],
            'null khong phat tien' => [null, false],
        ];
    }

    #[Test]
    #[DataProvider('fineMethodProvider')]
    public function hinh_thuc_co_phat_tien_cac_hinh_thuc_xu_ly_phan_biet_dung(?string $hinhThuc, bool $expected): void
    {
        // Arrange — du lieu dau vao duoc cung cap boi DataProvider

        // Act
        $result = ViPhamKiLuat::hinhThucCoPhatTien($hinhThuc);

        // Assert
        $this->assertSame($expected, $result);
    }
}

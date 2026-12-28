<?php

namespace Tests\Unit;

use App\Models\SuCo;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class SuCoTest extends TestCase
{
    #[Test]
    public function trang_thai_key_co_ngay_hoan_thanh_tra_ve_hoan_thanh(): void
    {
        // Arrange
        $suCo = (new SuCo)->forceFill([
            'quan_ly_id' => 1,
            'ghi_chu_xu_ly' => 'Đã sửa',
            'ngay_hoan_thanh' => '2026-10-20 10:00:00',
        ]);

        // Act
        $key = $suCo->trangThaiKey();

        // Assert
        $this->assertSame('hoan_thanh', $key);
        $this->assertFalse($suCo->choPhepSua());
    }

    #[Test]
    public function trang_thai_key_co_quan_ly_hoac_ghi_chu_va_chua_hoan_thanh_tra_ve_dang_xu_ly(): void
    {
        // Arrange
        $coQuanLy = (new SuCo)->forceFill(['quan_ly_id' => 2]);
        $coGhiChu = (new SuCo)->forceFill(['ghi_chu_xu_ly' => 'Đang kiểm tra']);

        // Act & Assert
        $this->assertSame('dang_xu_ly', $coQuanLy->trangThaiKey());
        $this->assertSame('dang_xu_ly', $coGhiChu->trangThaiKey());
        $this->assertFalse($coQuanLy->choPhepSua());
        $this->assertFalse($coGhiChu->choPhepSua());
    }

    #[Test]
    public function trang_thai_key_chua_tiep_nhan_tra_ve_cho_va_cho_phep_sua(): void
    {
        // Arrange
        $suCo = (new SuCo)->forceFill([
            'quan_ly_id' => null,
            'ghi_chu_xu_ly' => null,
            'ngay_hoan_thanh' => null,
        ]);

        // Act
        $key = $suCo->trangThaiKey();

        // Assert
        $this->assertSame('cho', $key);
        $this->assertTrue($suCo->choPhepSua());
    }

    /**
     * @return array<string, array{?string, string, string, string}>
     */
    public static function statusDisplayProvider(): array
    {
        return [
            'chua xu ly' => ['Chua xu ly', 'Chua xu ly', 'Chưa xử lý', 'er'],
            'da tiep nhan' => ['Da tiep nhan', 'Da tiep nhan', 'Đã tiếp nhận', 'wa'],
            'dang xu ly' => ['Dang xu ly', 'Dang xu ly', 'Đang xử lý', 'wa'],
            'da hoan thanh' => ['Da hoan thanh', 'Da hoan thanh', 'Đã xử lý', 'ok'],
        ];
    }

    #[Test]
    #[DataProvider('statusDisplayProvider')]
    public function trang_thai_label_va_css_ma_trang_thai_hop_le_tra_ve_nhan_va_css_dung(
        ?string $rawStatus,
        string $expectedCode,
        string $expectedLabel,
        string $expectedCss,
    ): void {
        // Arrange
        $suCo = (new SuCo)->forceFill(['trang_thai' => $rawStatus]);

        // Act & Assert
        $this->assertSame($expectedCode, $suCo->trangThaiCode());
        $this->assertSame($expectedLabel, $suCo->trangThaiLabel());
        $this->assertSame($expectedCss, $suCo->trangThaiCss());
    }

    #[Test]
    public function trang_thai_code_trang_thai_null_suy_ra_tu_du_lieu_thuc_te(): void
    {
        // Arrange
        $suCoHoanThanh = (new SuCo)->forceFill(['ngay_hoan_thanh' => '2026-10-20 08:00:00']);
        $suCoDangXuLy = (new SuCo)->forceFill(['quan_ly_id' => 3]);
        $suCoMoi = (new SuCo)->forceFill([]);

        // Act & Assert
        $this->assertSame('Da hoan thanh', $suCoHoanThanh->trangThaiCode());
        $this->assertSame('Dang xu ly', $suCoDangXuLy->trangThaiCode());
        $this->assertSame('Chua xu ly', $suCoMoi->trangThaiCode());
    }

    /**
     * @return array<string, array{?string, string}>
     */
    public static function priorityProvider(): array
    {
        return [
            'khong dau thap' => ['Thap', 'Thấp'],
            'khong dau trung binh' => ['Trung binh', 'Trung bình'],
            'khong dau khan cap' => ['Khan cap', 'Khẩn cấp'],
            'co dau giu nguyen' => ['Cao', 'Cao'],
            'rong tra ve gach ngang' => ['   ', '—'],
            'null tra ve gach ngang' => [null, '—'],
        ];
    }

    #[Test]
    #[DataProvider('priorityProvider')]
    public function muc_do_label_cac_gia_tri_muc_do_tra_ve_nhan_chuan(?string $raw, string $expected): void
    {
        // Arrange
        $suCo = (new SuCo)->forceFill(['muc_do_uu_tien' => $raw]);

        // Act
        $label = $suCo->mucDoLabel();

        // Assert
        $this->assertSame($expected, $label);
    }
}

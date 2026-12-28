<?php

namespace Tests\Unit;

use App\Models\ThongBao;
use Carbon\Carbon;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ThongBaoTest extends TestCase
{
    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    #[Test]
    public function la_moi_trong_vong_bay_ngay_tra_ve_true_va_qua_bay_ngay_tra_ve_false(): void
    {
        // Arrange (kiem thu bien tai moc dung 7 ngay)
        Carbon::setTestNow(Carbon::create(2026, 10, 20, 12, 0, 0));

        $dungBayNgay = (new ThongBao)->forceFill(['ngay_tao' => '2026-10-13 12:00:00']);
        $quaBayNgay = (new ThongBao)->forceFill(['ngay_tao' => '2026-10-13 11:59:59']);
        $khongCoNgay = (new ThongBao)->forceFill(['ngay_tao' => null, 'created_at' => null]);

        // Act & Assert
        $this->assertTrue($dungBayNgay->laMoi());
        $this->assertFalse($quaBayNgay->laMoi());
        $this->assertFalse($khongCoNgay->laMoi());
    }

    #[Test]
    public function la_nhap_va_trang_thai_cac_gia_tri_nhap_va_hien_thi_phan_biet_dung(): void
    {
        // Arrange
        $nhap = (new ThongBao)->forceFill(['trang_thai' => 'Nháp']);
        $an = (new ThongBao)->forceFill(['trang_thai' => 'An']);
        $hienThi = (new ThongBao)->forceFill(['trang_thai' => 'Hien thi']);

        // Act & Assert
        $this->assertTrue($nhap->laNhap());
        $this->assertSame('An', $an->trangThaiCode());
        $this->assertSame('Nháp', $an->trangThaiLabel());
        $this->assertSame('wa', $an->trangThaiCss());

        $this->assertFalse($hienThi->laNhap());
        $this->assertSame('Hien thi', $hienThi->trangThaiCode());
        $this->assertSame('Đã gửi', $hienThi->trangThaiLabel());
        $this->assertSame('ok', $hienThi->trangThaiCss());
    }

    /**
     * @return array<string, array{?string, ?int, string, string}>
     */
    public static function audienceProvider(): array
    {
        return [
            'rong khong co sinh vien id' => ['', null, 'Sinh vien', 'Toàn bộ sinh viên'],
            'rong nhung co sinh vien id' => ['', 12, 'Sinh vien chi dinh', 'Sinh viên chỉ định'],
            'tat ca co dau' => ['Tất cả', null, 'Sinh vien', 'Toàn bộ sinh viên'],
            'theo toa nha co dau' => ['Theo tòa nhà', null, 'Theo toa nha', 'Theo tòa nhà'],
            'theo phong co dau' => ['Theo phòng', null, 'Theo phong', 'Theo phòng'],
            'ca nhan' => ['Cá nhân', 5, 'Sinh vien chi dinh', 'Sinh viên chỉ định'],
            'ban quan ly' => ['Ban quản lý', null, 'Ban quan ly', 'Ban quản lý'],
        ];
    }

    #[Test]
    #[DataProvider('audienceProvider')]
    public function doi_tuong_code_va_label_cac_doi_tuong_nhan_chuan_hoa_dung(
        ?string $rawAudience,
        ?int $sinhVienId,
        string $expectedCode,
        string $expectedLabel,
    ): void {
        // Arrange
        $thongBao = (new ThongBao)->forceFill([
            'doi_tuong_nhan' => $rawAudience,
            'sinh_vien_id' => $sinhVienId,
        ]);

        // Act
        $code = $thongBao->doiTuongCode();
        $label = $thongBao->doiTuongLabel();

        // Assert
        $this->assertSame($expectedCode, $code);
        $this->assertSame($expectedLabel, $label);
    }
}

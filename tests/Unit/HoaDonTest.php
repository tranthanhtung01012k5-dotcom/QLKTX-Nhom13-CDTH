<?php

namespace Tests\Unit;

use App\Models\HoaDon;
use Carbon\Carbon;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class HoaDonTest extends TestCase
{
    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    /**
     * @return array<string, array{string, bool, bool, bool}>
     */
    public static function statusFlagsProvider(): array
    {
        return [
            'chua thanh toan' => ['Chua thanh toan', true, false, false],
            'qua han' => ['Qua han', true, false, false],
            'tu choi' => ['Tu choi', true, false, false],
            'cho xac nhan' => ['Cho xac nhan', false, false, true],
            'da thanh toan' => ['Da thanh toan', false, true, false],
        ];
    }

    #[Test]
    #[DataProvider('statusFlagsProvider')]
    public function co_trang_thai_tung_trang_thai_hoa_don_tra_ve_dung_gia_tri_boolean(
        string $status,
        bool $canPay,
        bool $isPaid,
        bool $isPending,
    ): void {
        // Arrange
        $hoaDon = (new HoaDon)->forceFill(['trang_thai' => $status]);

        // Act & Assert
        $this->assertSame($canPay, $hoaDon->canThanhToan());
        $this->assertSame($isPaid, $hoaDon->daThanhToan());
        $this->assertSame($isPending, $hoaDon->choXacNhan());
    }

    #[Test]
    public function qua_han_han_thanh_toan_hom_qua_va_chua_thanh_toan_tra_ve_true(): void
    {
        // Arrange
        Carbon::setTestNow(Carbon::create(2026, 10, 15, 10, 0, 0));
        $hoaDon = (new HoaDon)->forceFill([
            'trang_thai' => 'Chua thanh toan',
            'han_thanh_toan' => '2026-10-14',
        ]);

        // Act
        $isOverdue = $hoaDon->quaHan();

        // Assert
        $this->assertTrue($isOverdue);
    }

    #[Test]
    public function trang_thai_hien_thi_chua_thanh_toan_da_qua_han_tra_ve_qua_han(): void
    {
        // Arrange
        Carbon::setTestNow(Carbon::create(2026, 10, 15, 10, 0, 0));
        $hoaDon = (new HoaDon)->forceFill([
            'trang_thai' => 'Chua thanh toan',
            'han_thanh_toan' => '2026-10-14',
        ]);

        // Act
        $displayStatus = $hoaDon->trangThaiHienThi();

        // Assert
        $this->assertSame('Qua han', $displayStatus);
    }

    #[Test]
    public function qua_han_han_thanh_toan_hom_nay_khong_bi_tinh_qua_han(): void
    {
        // Arrange (kiem thu bien ngay tai moc 00:00 hom nay)
        Carbon::setTestNow(Carbon::create(2026, 10, 15, 23, 59, 0));
        $hoaDon = (new HoaDon)->forceFill([
            'trang_thai' => 'Chua thanh toan',
            'han_thanh_toan' => '2026-10-15',
        ]);

        // Act
        $isOverdue = $hoaDon->quaHan();

        // Assert
        $this->assertFalse($isOverdue);
    }

    #[Test]
    public function trang_thai_hien_thi_hoa_don_bi_tu_choi_du_qua_han_giu_nguyen_trang_thai_tu_choi(): void
    {
        // Arrange
        Carbon::setTestNow(Carbon::create(2026, 10, 15));
        $hoaDon = (new HoaDon)->forceFill([
            'trang_thai' => 'Tu choi',
            'han_thanh_toan' => '2026-10-01',
        ]);

        // Act
        $displayStatus = $hoaDon->trangThaiHienThi();

        // Assert
        $this->assertSame('Tu choi', $displayStatus);
    }

    #[Test]
    public function so_tien_phai_nop_tong_tien_co_gia_tri_duong_uu_tien_lay_tong_tien(): void
    {
        // Arrange
        $hoaDon = (new HoaDon)->forceFill([
            'tien_dien' => 100000,
            'tien_nuoc' => 50000,
            'tien_phong' => 400000,
            'tong_tien' => 600000,
        ]);

        // Act
        $amount = $hoaDon->soTienPhaiNop();

        // Assert
        $this->assertSame(600000.0, $amount);
    }

    #[Test]
    public function so_tien_phai_nop_tong_tien_bang_khong_tu_dong_cong_ba_khoan_phi(): void
    {
        // Arrange
        $hoaDon = (new HoaDon)->forceFill([
            'tien_dien' => 120000,
            'tien_nuoc' => 45000,
            'tien_phong' => 500000,
            'tong_tien' => 0,
        ]);

        // Act
        $amount = $hoaDon->soTienPhaiNop();

        // Assert
        $this->assertSame(665000.0, $amount);
    }
}

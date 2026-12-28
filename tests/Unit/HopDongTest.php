<?php

namespace Tests\Unit;

use App\Models\HopDong;
use Carbon\Carbon;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class HopDongTest extends TestCase
{
    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    #[Test]
    public function dang_hieu_luc_trang_thai_dang_hieu_luc_tra_ve_true(): void
    {
        // Arrange
        $active = (new HopDong)->forceFill(['trang_thai' => 'Đang hiệu lực']);

        // Act
        $result = $active->dangHieuLuc();

        // Assert
        $this->assertTrue($result);
    }

    #[Test]
    public function dang_hieu_luc_trang_thai_cho_ky_tra_ve_false(): void
    {
        // Arrange
        $waiting = (new HopDong)->forceFill(['trang_thai' => 'Cho ky']);

        // Act
        $result = $waiting->dangHieuLuc();

        // Assert
        $this->assertFalse($result);
    }

    /**
     * @return array<string, array{string, int}>
     */
    public static function remainingDaysProvider(): array
    {
        return [
            'con han 10 ngay' => ['2026-10-25', 10],
            'dung ngay ket thuc (bien 0)' => ['2026-10-15', 0],
            'qua han 5 ngay (am)' => ['2026-10-10', -5],
        ];
    }

    #[Test]
    #[DataProvider('remainingDaysProvider')]
    public function so_ngay_con_lai_cac_moc_thoi_gian_tra_ve_so_ngay_dung(string $endDate, int $expectedDays): void
    {
        // Arrange
        Carbon::setTestNow(Carbon::create(2026, 10, 15, 14, 0, 0));
        $hopDong = (new HopDong)->forceFill(['ngay_ket_thuc' => $endDate]);

        // Act
        $daysLeft = $hopDong->soNgayConLai();

        // Assert
        $this->assertSame($expectedDays, $daysLeft);
    }

    /**
     * @return array<string, array{string, string, int}>
     */
    public static function progressProvider(): array
    {
        return [
            'chua bat dau (bien 0%)' => ['2026-10-20', '2026-11-20', 0],
            'nua ky han (50%)' => ['2026-10-01', '2026-10-31', 50],
            'da het han (bien 100%)' => ['2026-09-01', '2026-10-01', 100],
        ];
    }

    #[Test]
    #[DataProvider('progressProvider')]
    public function tien_do_phan_tram_cac_giai_doan_hop_dong_tra_ve_phan_tram_dung(
        string $startDate,
        string $endDate,
        int $expectedPercent,
    ): void {
        // Arrange
        Carbon::setTestNow(Carbon::create(2026, 10, 16));
        $hopDong = (new HopDong)->forceFill([
            'ngay_bat_dau' => $startDate,
            'ngay_ket_thuc' => $endDate,
        ]);

        // Act
        $progress = $hopDong->tienDoPhanTram();

        // Assert
        $this->assertSame($expectedPercent, $progress);
    }
}

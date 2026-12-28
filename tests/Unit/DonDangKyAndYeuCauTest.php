<?php

namespace Tests\Unit;

use App\Models\DonDangKy;
use App\Models\YeuCauRoiKtx;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class DonDangKyAndYeuCauTest extends TestCase
{
    /**
     * @return array<string, array{string, bool, bool}>
     */
    public static function applicationStatusProvider(): array
    {
        return [
            'cho duyet' => ['Cho duyet', true, true],
            'cho duyet co dau' => ['Chờ duyệt', true, true],
            'da duyet' => ['Da duyet', false, true],
            'tu choi' => ['Tu choi', false, false],
            'da huy' => ['Da huy', false, false],
        ];
    }

    #[Test]
    #[DataProvider('applicationStatusProvider')]
    public function don_dang_ky_cac_trang_thai_duyet_xac_dinh_dung_cho_duyet_va_con_hieu_luc(
        string $status,
        bool $expectedPending,
        bool $expectedValid,
    ): void {
        // Arrange
        $don = (new DonDangKy)->forceFill(['trang_thai_duyet' => $status]);

        // Act & Assert
        $this->assertSame($expectedPending, $don->choDuyet());
        $this->assertSame($expectedValid, $don->conHieuLuc());
    }

    #[Test]
    public function yeu_cau_roi_ktx_cho_xu_ly_va_da_xu_ly_tra_ve_dung_gia_tri(): void
    {
        // Arrange
        $pending = (new YeuCauRoiKtx)->forceFill(['trang_thai' => 'Chờ xử lý']);
        $completed = (new YeuCauRoiKtx)->forceFill(['trang_thai' => 'Da roi']);

        // Act & Assert
        $this->assertTrue($pending->choXuLy());
        $this->assertFalse($completed->choXuLy());
    }
}

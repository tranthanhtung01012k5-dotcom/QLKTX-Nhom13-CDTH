<?php

namespace Tests\Unit;

use App\Models\DienNuoc;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class DienNuocTest extends TestCase
{
    /**
     * @return array<string, array{int, int, int}>
     */
    public static function usageProvider(): array
    {
        return [
            'tieu thu duong binh thuong' => [100, 145, 45],
            'chi so moi bang chi so cu (bien 0)' => [250, 250, 0],
            'chi so moi nho hon chi so cu (chan am ve 0)' => [300, 280, 0],
            'ca hai chi so bang 0' => [0, 0, 0],
        ];
    }

    #[Test]
    #[DataProvider('usageProvider')]
    public function so_dien_tieu_thu_cac_chi_so_bien_tinh_dung_va_khong_am(int $cu, int $moi, int $expected): void
    {
        // Arrange
        $dienNuoc = (new DienNuoc)->forceFill([
            'chi_so_dien_cu' => $cu,
            'chi_so_dien_moi' => $moi,
        ]);

        // Act
        $result = $dienNuoc->soDienTieuThu();

        // Assert
        $this->assertSame($expected, $result);
    }

    #[Test]
    #[DataProvider('usageProvider')]
    public function so_nuoc_tieu_thu_cac_chi_so_bien_tinh_dung_va_khong_am(int $cu, int $moi, int $expected): void
    {
        // Arrange
        $dienNuoc = (new DienNuoc)->forceFill([
            'chi_so_nuoc_cu' => $cu,
            'chi_so_nuoc_moi' => $moi,
        ]);

        // Act
        $result = $dienNuoc->soNuocTieuThu();

        // Assert
        $this->assertSame($expected, $result);
    }
}

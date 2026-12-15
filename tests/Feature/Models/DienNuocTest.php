<?php

namespace Tests\Feature\Models;

use App\Models\DienNuoc;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class DienNuocTest extends TestCase
{
    #[DataProvider('provideMeterReadings')]
    public function test_so_dien_tieu_thu_computes_non_negative_consumption(?int $old, ?int $new, int $expected): void
    {
        $reading = new DienNuoc([
            'chi_so_dien_cu' => $old,
            'chi_so_dien_moi' => $new,
        ]);

        $usage = $reading->soDienTieuThu();

        $this->assertSame($expected, $usage);
    }

    #[DataProvider('provideMeterReadings')]
    public function test_so_nuoc_tieu_thu_computes_non_negative_consumption(?int $old, ?int $new, int $expected): void
    {
        $reading = new DienNuoc([
            'chi_so_nuoc_cu' => $old,
            'chi_so_nuoc_moi' => $new,
        ]);

        $usage = $reading->soNuocTieuThu();

        $this->assertSame($expected, $usage);
    }

    /**
     * @return array<string, array{?int, ?int, int}>
     */
    public static function provideMeterReadings(): array
    {
        return [
            'normal consumption' => [120, 165, 45],
            'zero consumption when unchanged' => [100, 100, 0],
            'clamps negative difference to zero' => [200, 150, 0],
            'null readings default to zero' => [null, null, 0],
            'null previous reading treats old as zero' => [null, 18, 18],
        ];
    }
}

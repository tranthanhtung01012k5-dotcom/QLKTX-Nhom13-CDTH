<?php

namespace Tests\Feature\Models;

use App\Models\HopDong;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class HopDongTest extends TestCase
{
    #[DataProvider('provideContractStatuses')]
    public function test_dang_hieu_luc_matches_only_active_contract_status(?string $status, bool $expected): void
    {
        $contract = new HopDong(['trang_thai' => $status]);

        $this->assertSame($expected, $contract->dangHieuLuc());
    }

    /**
     * @return array<string, array{?string, bool}>
     */
    public static function provideContractStatuses(): array
    {
        return [
            'active unaccented' => ['Dang hieu luc', true],
            'active accented' => ['Đang hiệu lực', true],
            'waiting signature' => ['Cho ky', false],
            'signed' => ['Da ky', false],
            'expired' => ['Het han', false],
            'liquidated' => ['Da thanh ly', false],
            'cancelled' => ['Da huy', false],
            'null' => [null, false],
        ];
    }

    public function test_so_ngay_con_lai_returns_signed_days_relative_to_end_date(): void
    {
        $this->travelTo('2026-12-15 15:30:00');

        $futureEnd = new HopDong(['ngay_ket_thuc' => '2026-12-20']);
        $todayEnd = new HopDong(['ngay_ket_thuc' => '2026-12-15']);
        $pastEnd = new HopDong(['ngay_ket_thuc' => '2026-12-10']);

        $this->assertSame(5, $futureEnd->soNgayConLai());
        $this->assertSame(0, $todayEnd->soNgayConLai());
        $this->assertSame(-5, $pastEnd->soNgayConLai());
    }

    public function test_tien_do_phan_tram_clamps_progress_between_zero_and_hundred(): void
    {
        $contract = new HopDong([
            'ngay_bat_dau' => '2026-12-01',
            'ngay_ket_thuc' => '2026-12-11',
        ]);

        $this->travelTo('2026-11-28 08:00:00');
        $this->assertSame(0, $contract->tienDoPhanTram());

        $this->travelTo('2026-12-06 08:00:00');
        $this->assertSame(50, $contract->tienDoPhanTram());

        $this->travelTo('2026-12-15 08:00:00');
        $this->assertSame(100, $contract->tienDoPhanTram());
    }

    public function test_tien_do_phan_tram_handles_zero_day_contract_without_division_by_zero(): void
    {
        $sameDayContract = new HopDong([
            'ngay_bat_dau' => '2026-12-15',
            'ngay_ket_thuc' => '2026-12-15',
        ]);

        $this->travelTo('2026-12-15 10:00:00');
        $this->assertSame(0, $sameDayContract->tienDoPhanTram());

        $this->travelTo('2026-12-16 10:00:00');
        $this->assertSame(100, $sameDayContract->tienDoPhanTram());
    }
}

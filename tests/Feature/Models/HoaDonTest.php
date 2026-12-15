<?php

namespace Tests\Feature\Models;

use App\Models\HoaDon;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class HoaDonTest extends TestCase
{
    #[DataProvider('providePayableStatuses')]
    public function test_can_thanh_toan_returns_expected_boolean(?string $status, bool $expected): void
    {
        $invoice = new HoaDon(['trang_thai' => $status]);

        $this->assertSame($expected, $invoice->canThanhToan());
    }

    /**
     * @return array<string, array{?string, bool}>
     */
    public static function providePayableStatuses(): array
    {
        return [
            'unpaid unaccented' => ['Chua thanh toan', true],
            'unpaid accented' => ['Chưa thanh toán', true],
            'overdue' => ['Qua han', true],
            'rejected' => ['Tu choi', true],
            'awaiting confirmation cannot pay' => ['Cho xac nhan', false],
            'paid cannot pay' => ['Da thanh toan', false],
            'null cannot pay' => [null, false],
        ];
    }

    public function test_da_thanh_toan_and_cho_xac_nhan_identify_status_accurately(): void
    {
        $paid = new HoaDon(['trang_thai' => 'Đã thanh toán']);
        $pending = new HoaDon(['trang_thai' => 'Cho xac nhan']);
        $unpaid = new HoaDon(['trang_thai' => 'Chua thanh toan']);

        $this->assertTrue($paid->daThanhToan());
        $this->assertFalse($paid->choXacNhan());
        $this->assertTrue($pending->choXacNhan());
        $this->assertFalse($pending->daThanhToan());
        $this->assertFalse($unpaid->daThanhToan());
        $this->assertFalse($unpaid->choXacNhan());
    }

    #[DataProvider('provideInvoiceAmounts')]
    public function test_so_tien_phai_nop_uses_total_or_sums_components(
        ?float $total,
        ?float $electric,
        ?float $water,
        ?float $room,
        float $expected,
    ): void {
        $invoice = new HoaDon([
            'tong_tien' => $total,
            'tien_dien' => $electric,
            'tien_nuoc' => $water,
            'tien_phong' => $room,
        ]);

        $amount = $invoice->soTienPhaiNop();

        $this->assertSame($expected, $amount);
    }

    /**
     * @return array<string, array{?float, ?float, ?float, ?float, float}>
     */
    public static function provideInvoiceAmounts(): array
    {
        return [
            'uses positive tong_tien directly' => [950000.0, 100000.0, 50000.0, 700000.0, 950000.0],
            'sums components when tong_tien is zero' => [0.0, 120000.0, 45000.0, 500000.0, 665000.0],
            'sums components when tong_tien is null' => [null, 80000.0, 20000.0, 400000.0, 500000.0],
            'handles all null amounts as zero' => [null, null, null, null, 0.0],
        ];
    }

    public function test_qua_han_detects_explicit_and_past_due_unpaid_invoices(): void
    {
        $this->travelTo('2026-12-15 10:00:00');

        $explicitOverdue = new HoaDon(['trang_thai' => 'Qua han']);
        $pastDueUnpaid = new HoaDon([
            'trang_thai' => 'Chua thanh toan',
            'han_thanh_toan' => '2026-12-14',
        ]);
        $dueTodayUnpaid = new HoaDon([
            'trang_thai' => 'Chua thanh toan',
            'han_thanh_toan' => '2026-12-15',
        ]);
        $pastDuePaid = new HoaDon([
            'trang_thai' => 'Da thanh toan',
            'han_thanh_toan' => '2026-12-14',
        ]);
        $pastDuePendingConfirmation = new HoaDon([
            'trang_thai' => 'Cho xac nhan',
            'han_thanh_toan' => '2026-12-14',
        ]);

        $this->assertTrue($explicitOverdue->quaHan());
        $this->assertTrue($pastDueUnpaid->quaHan());
        $this->assertFalse($dueTodayUnpaid->quaHan());
        $this->assertFalse($pastDuePaid->quaHan());
        $this->assertFalse($pastDuePendingConfirmation->quaHan());
    }

    public function test_trang_thai_hien_thi_promotes_past_due_unpaid_but_preserves_rejected(): void
    {
        $this->travelTo('2026-12-15 10:00:00');

        $pastDueUnpaid = new HoaDon([
            'trang_thai' => 'Chua thanh toan',
            'han_thanh_toan' => '2026-12-14',
        ]);
        $pastDueRejected = new HoaDon([
            'trang_thai' => 'Tu choi',
            'han_thanh_toan' => '2026-12-14',
        ]);

        $this->assertSame('Qua han', $pastDueUnpaid->trangThaiHienThi());
        $this->assertSame('Tu choi', $pastDueRejected->trangThaiHienThi());
    }
}

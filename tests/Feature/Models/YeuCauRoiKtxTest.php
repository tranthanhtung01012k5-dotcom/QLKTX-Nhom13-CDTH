<?php

namespace Tests\Feature\Models;

use App\Models\YeuCauRoiKtx;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class YeuCauRoiKtxTest extends TestCase
{
    #[DataProvider('provideLeaveRequestStatuses')]
    public function test_cho_xu_ly_matches_pending_leave_request(?string $status, bool $expected): void
    {
        $leaveRequest = new YeuCauRoiKtx(['trang_thai' => $status]);

        $this->assertSame($expected, $leaveRequest->choXuLy());
    }

    /**
     * @return array<string, array{?string, bool}>
     */
    public static function provideLeaveRequestStatuses(): array
    {
        return [
            'pending unaccented' => ['Cho xu ly', true],
            'pending accented' => ['Chờ xử lý', true],
            'completed' => ['Da roi', false],
            'rejected' => ['Tu choi', false],
            'cancelled' => ['Da huy', false],
            'null' => [null, false],
        ];
    }
}

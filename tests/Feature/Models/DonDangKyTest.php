<?php

namespace Tests\Feature\Models;

use App\Models\DonDangKy;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class DonDangKyTest extends TestCase
{
    #[DataProvider('provideApplicationStates')]
    public function test_application_status_predicates_return_expected_booleans(
        ?string $status,
        bool $expectedPending,
        bool $expectedValid,
    ): void {
        $application = new DonDangKy(['trang_thai_duyet' => $status]);

        $this->assertSame($expectedPending, $application->choDuyet());
        $this->assertSame($expectedValid, $application->conHieuLuc());
    }

    /**
     * @return array<string, array{?string, bool, bool}>
     */
    public static function provideApplicationStates(): array
    {
        return [
            'pending unaccented' => ['Cho duyet', true, true],
            'pending accented' => ['Chờ duyệt', true, true],
            'approved' => ['Da duyet', false, true],
            'rejected unaccented' => ['Tu choi', false, false],
            'rejected accented' => ['Từ chối', false, false],
            'cancelled' => ['Da huy', false, false],
            'null' => [null, false, true],
        ];
    }
}

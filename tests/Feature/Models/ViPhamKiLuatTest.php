<?php

namespace Tests\Feature\Models;

use App\Models\ViPhamKiLuat;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ViPhamKiLuatTest extends TestCase
{
    #[DataProvider('provideViolationStatuses')]
    public function test_status_helpers_resolve_code_label_and_css(
        ?string $rawStatus,
        string $expectedCode,
        string $expectedLabel,
        string $expectedCss,
    ): void {
        $violation = new ViPhamKiLuat(['trang_thai' => $rawStatus]);

        $this->assertSame($expectedCode, $violation->trangThaiCode());
        $this->assertSame($expectedLabel, $violation->trangThaiLabel());
        $this->assertSame($expectedCss, $violation->trangThaiCss());
    }

    /**
     * @return array<string, array{?string, string, string, string}>
     */
    public static function provideViolationStatuses(): array
    {
        return [
            'recorded' => ['Da ghi nhan', 'Da ghi nhan', 'Mới ghi nhận', 'wa'],
            'in progress with spaces' => ['  Dang xu ly  ', 'Dang xu ly', 'Đang xử lý', 'wa'],
            'processed' => ['Da xu ly', 'Da xu ly', 'Đã xử lý', 'ok'],
            'cancelled' => ['Da huy', 'Da huy', 'Đã hủy', 'er'],
            'unknown falls back to recorded' => ['Khong hop le', 'Da ghi nhan', 'Mới ghi nhận', 'wa'],
            'null falls back to recorded' => [null, 'Da ghi nhan', 'Mới ghi nhận', 'wa'],
        ];
    }

    #[DataProvider('providePenaltyTypes')]
    public function test_hinh_thuc_co_phat_tien_detects_monetary_penalties(?string $penaltyType, bool $expected): void
    {
        $result = ViPhamKiLuat::hinhThucCoPhatTien($penaltyType);

        $this->assertSame($expected, $result);
    }

    /**
     * @return array<string, array{?string, bool}>
     */
    public static function providePenaltyTypes(): array
    {
        return [
            'direct fine' => ['Phạt tiền', true],
            'fine with confiscation' => ['Phạt tiền và thu giữ thiết bị', true],
            'unaccented lowercase with spaces' => ['  phat tien  ', true],
            'reminder' => ['Nhắc nhở', false],
            'warning' => ['Cảnh cáo', false],
            'expulsion' => ['Buộc rời KTX', false],
            'empty string' => ['', false],
            'null' => [null, false],
        ];
    }
}

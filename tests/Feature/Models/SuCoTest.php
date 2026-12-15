<?php

namespace Tests\Feature\Models;

use App\Models\SuCo;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SuCoTest extends TestCase
{
    #[DataProvider('providePriorityLevels')]
    public function test_muc_do_label_maps_unaccented_keys_and_handles_empty(?string $priority, string $expected): void
    {
        $incident = new SuCo(['muc_do_uu_tien' => $priority]);

        $this->assertSame($expected, $incident->mucDoLabel());
    }

    /**
     * @return array<string, array{?string, string}>
     */
    public static function providePriorityLevels(): array
    {
        return [
            'low unaccented' => ['Thap', 'Thấp'],
            'medium unaccented' => ['Trung binh', 'Trung bình'],
            'high' => ['Cao', 'Cao'],
            'urgent unaccented' => ['Khan cap', 'Khẩn cấp'],
            'already accented' => ['Khẩn cấp', 'Khẩn cấp'],
            'empty string' => ['   ', '—'],
            'null' => [null, '—'],
        ];
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    #[DataProvider('provideOpenIncidentStatuses')]
    public function test_status_accessors_resolve_open_incident_states(
        array $attributes,
        string $expectedCode,
        string $expectedLabel,
        string $expectedCss,
    ): void {
        $incident = new SuCo($attributes);

        $this->assertSame($expectedCode, $incident->trangThaiCode());
        $this->assertSame($expectedLabel, $incident->trangThaiLabel());
        $this->assertSame($expectedCss, $incident->trangThaiCss());
    }

    /**
     * @return array<string, array{array<string, mixed>, string, string, string}>
     */
    public static function provideOpenIncidentStatuses(): array
    {
        return [
            'explicit Chua xu ly' => [['trang_thai' => 'Chua xu ly'], 'Chua xu ly', 'Chưa xử lý', 'er'],
            'explicit Da tiep nhan' => [['trang_thai' => 'Da tiep nhan'], 'Da tiep nhan', 'Đã tiếp nhận', 'wa'],
            'explicit Dang xu ly' => [['trang_thai' => 'Dang xu ly'], 'Dang xu ly', 'Đang xử lý', 'wa'],
            'explicit Da hoan thanh' => [['trang_thai' => 'Da hoan thanh'], 'Da hoan thanh', 'Đã xử lý', 'ok'],
            'inferred waiting when no status or handler' => [[], 'Chua xu ly', 'Chưa xử lý', 'er'],
            'inferred in progress when manager assigned' => [['quan_ly_id' => 3], 'Dang xu ly', 'Đang xử lý', 'wa'],
            'inferred in progress when processing note exists' => [['ghi_chu_xu_ly' => 'Đang kiểm tra'], 'Dang xu ly', 'Đang xử lý', 'wa'],
        ];
    }

    public function test_trang_thai_key_and_cho_phep_sua_reflect_lifecycle_state(): void
    {
        $waiting = new SuCo([]);
        $assigned = new SuCo(['quan_ly_id' => 2]);
        $withNote = new SuCo(['ghi_chu_xu_ly' => 'Đã kiểm tra']);
        $completed = new SuCo(['ngay_hoan_thanh' => '2026-12-15 09:00:00']);

        $this->assertSame('cho', $waiting->trangThaiKey());
        $this->assertTrue($waiting->choPhepSua());

        $this->assertSame('dang_xu_ly', $assigned->trangThaiKey());
        $this->assertFalse($assigned->choPhepSua());

        $this->assertSame('dang_xu_ly', $withNote->trangThaiKey());
        $this->assertFalse($withNote->choPhepSua());

        $this->assertSame('hoan_thanh', $completed->trangThaiKey());
        $this->assertFalse($completed->choPhepSua());
        $this->assertSame('Da hoan thanh', $completed->trangThaiCode());
    }
}

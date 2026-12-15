<?php

namespace Tests\Feature\Models;

use App\Models\ThongBao;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ThongBaoTest extends TestCase
{
    #[DataProvider('provideNoticeStatuses')]
    public function test_notice_status_helpers_identify_draft_and_published(
        ?string $status,
        string $expectedCode,
        string $expectedLabel,
        string $expectedCss,
        bool $expectedDraft,
    ): void {
        $notice = new ThongBao(['trang_thai' => $status]);

        $this->assertSame($expectedCode, $notice->trangThaiCode());
        $this->assertSame($expectedLabel, $notice->trangThaiLabel());
        $this->assertSame($expectedCss, $notice->trangThaiCss());
        $this->assertSame($expectedDraft, $notice->laNhap());
    }

    /**
     * @return array<string, array{?string, string, string, string, bool}>
     */
    public static function provideNoticeStatuses(): array
    {
        return [
            'hidden draft' => ['An', 'An', 'Nháp', 'wa', true],
            'draft word unaccented' => ['Nhap', 'An', 'Nháp', 'wa', true],
            'draft word accented' => ['Nháp', 'An', 'Nháp', 'wa', true],
            'published' => ['Hien thi', 'Hien thi', 'Đã gửi', 'ok', false],
            'legacy published' => ['Dang hien thi', 'Hien thi', 'Đã gửi', 'ok', false],
            'null defaults to published' => [null, 'Hien thi', 'Đã gửi', 'ok', false],
        ];
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    #[DataProvider('provideNoticeAudiences')]
    public function test_audience_helpers_normalize_target_groups(
        array $attributes,
        string $expectedCode,
        string $expectedLabel,
    ): void {
        $notice = new ThongBao($attributes);

        $this->assertSame($expectedCode, $notice->doiTuongCode());
        $this->assertSame($expectedLabel, $notice->doiTuongLabel());
    }

    /**
     * @return array<string, array{array<string, mixed>, string, string}>
     */
    public static function provideNoticeAudiences(): array
    {
        return [
            'empty without student targets all students' => [['doi_tuong_nhan' => ''], 'Sinh vien', 'Toàn bộ sinh viên'],
            'empty with student_id targets specific student' => [['doi_tuong_nhan' => '', 'sinh_vien_id' => 12], 'Sinh vien chi dinh', 'Sinh viên chỉ định'],
            'all legacy alias' => [['doi_tuong_nhan' => 'Tat ca'], 'Sinh vien', 'Toàn bộ sinh viên'],
            'building accented' => [['doi_tuong_nhan' => 'Theo tòa nhà'], 'Theo toa nha', 'Theo tòa nhà'],
            'room accented' => [['doi_tuong_nhan' => 'Theo phòng'], 'Theo phong', 'Theo phòng'],
            'individual alias' => [['doi_tuong_nhan' => 'Cá nhân'], 'Sinh vien chi dinh', 'Sinh viên chỉ định'],
            'management accented' => [['doi_tuong_nhan' => 'Ban quản lý'], 'Ban quan ly', 'Ban quản lý'],
            'unknown custom audience keeps raw value' => [['doi_tuong_nhan' => 'Khach'], 'Khach', 'Khach'],
        ];
    }

    public function test_la_moi_checks_seven_day_window_and_created_at_fallback(): void
    {
        $this->travelTo('2026-12-15 10:00:00');

        $recent = new ThongBao(['ngay_tao' => '2026-12-10 10:00:00']);
        $exactBoundary = new ThongBao(['ngay_tao' => '2026-12-08 10:00:00']);
        $expired = new ThongBao(['ngay_tao' => '2026-12-08 09:59:59']);
        $fallbackCreatedAt = (new ThongBao)->forceFill([
            'ngay_tao' => null,
            'created_at' => '2026-12-14 08:00:00',
        ]);
        $withoutDates = new ThongBao([]);

        $this->assertTrue($recent->laMoi());
        $this->assertTrue($exactBoundary->laMoi());
        $this->assertFalse($expired->laMoi());
        $this->assertTrue($fallbackCreatedAt->laMoi());
        $this->assertFalse($withoutDates->laMoi());
    }
}

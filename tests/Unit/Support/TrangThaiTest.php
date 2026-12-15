<?php

namespace Tests\Unit\Support;

use App\Support\TrangThai;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class TrangThaiTest extends TestCase
{
    #[DataProvider('provideKeyNormalizationCases')]
    public function test_key_normalizes_accents_case_and_whitespace(?string $input, string $expected): void
    {
        $result = TrangThai::key($input);

        $this->assertSame($expected, $result);
    }

    /**
     * @return array<string, array{?string, string}>
     */
    public static function provideKeyNormalizationCases(): array
    {
        return [
            'accented status' => ['Đã thanh toán', 'da thanh toan'],
            'uppercase and extra spaces' => ['  CHỜ   XÁC   NHẬN  ', 'cho xac nhan'],
            'already normalized' => ['dang hieu luc', 'dang hieu luc'],
            'empty string' => ['', ''],
            'null' => [null, ''],
        ];
    }

    public function test_is_matches_normalized_value_against_candidate_keys(): void
    {
        $this->assertTrue(TrangThai::is('Đang hiệu lực', 'cho ky', 'dang hieu luc'));
        $this->assertTrue(TrangThai::is('  Chờ   ký ', 'cho ky'));
        $this->assertFalse(TrangThai::is('Da huy', 'cho ky', 'dang hieu luc'));
        $this->assertFalse(TrangThai::is(null, 'cho ky'));
    }

    #[DataProvider('provideLabelCases')]
    public function test_label_resolves_mapped_labels_and_fallbacks(string $group, ?string $value, string $expected): void
    {
        $result = TrangThai::label($group, $value);

        $this->assertSame($expected, $result);
    }

    /**
     * @return array<string, array{string, ?string, string}>
     */
    public static function provideLabelCases(): array
    {
        return [
            'hopdong active' => ['hopdong', 'Dang hieu luc', 'Đang hiệu lực'],
            'dondk pending accented' => ['dondk', 'Chờ duyệt', 'Chờ duyệt'],
            'roi completed' => ['roi', 'Hoan thanh', 'Hoàn thành'],
            'hoadon rejected' => ['hoadon', 'Tu choi', 'Bị từ chối – nộp lại'],
            'kyluat processed' => ['kyluat', 'Da xu ly', 'Đã xử lý'],
            'suco in progress' => ['suco', 'dang_xu_ly', 'Đang xử lý'],
            'phong available' => ['phong', 'Trong', 'Còn chỗ'],
            'null returns em dash' => ['hoadon', null, '—'],
            'empty returns em dash' => ['hoadon', '', '—'],
            'unknown status falls back to raw string' => ['hoadon', 'Trang thai la', 'Trang thai la'],
            'unknown group falls back to raw string' => ['unknown', 'Custom', 'Custom'],
        ];
    }

    #[DataProvider('provideCssCases')]
    public function test_css_returns_badge_class_or_neutral_fallback(string $group, ?string $value, string $expected): void
    {
        $result = TrangThai::css($group, $value);

        $this->assertSame($expected, $result);
    }

    /**
     * @return array<string, array{string, ?string, string}>
     */
    public static function provideCssCases(): array
    {
        return [
            'green badge' => ['hoadon', 'Da thanh toan', 'g'],
            'amber badge' => ['hopdong', 'Cho ky', 'a'],
            'red badge' => ['phong', 'Day', 'r'],
            'neutral badge' => ['hoadon', 'Cho xac nhan', 'k'],
            'unknown status defaults to k' => ['hoadon', 'Khong xac dinh', 'k'],
            'null defaults to k' => ['hoadon', null, 'k'],
        ];
    }

    public function test_pill_renders_badge_html_for_known_status(): void
    {
        $html = TrangThai::pill('hopdong', 'Dang hieu luc');

        $this->assertSame('<span class="pl g">Đang hiệu lực</span>', $html);
    }

    public function test_pill_escapes_untrusted_raw_status_text(): void
    {
        $html = TrangThai::pill('hoadon', '<script>alert(1)</script>');

        $this->assertSame('<span class="pl k">&lt;script&gt;alert(1)&lt;/script&gt;</span>', $html);
    }
}

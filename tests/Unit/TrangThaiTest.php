<?php

namespace Tests\Unit;

use App\Support\TrangThai;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class TrangThaiTest extends TestCase
{
    /**
     * @return array<string, array{?string, string}>
     */
    public static function keyNormalizationProvider(): array
    {
        return [
            'khong dau chu thuong' => ['cho duyet', 'cho duyet'],
            'co dau hoa thuong lan lon' => ['  Đã   Thanh   Toán ', 'da thanh toan'],
            'chuoi null' => [null, ''],
            'chuoi rong' => ['', ''],
        ];
    }

    #[Test]
    #[DataProvider('keyNormalizationProvider')]
    public function key_chuoi_trang_thai_da_dang_chuan_hoa_ve_khong_dau_chu_thuong(?string $raw, string $expected): void
    {
        // Arrange — du lieu dau vao duoc cung cap boi DataProvider

        // Act
        $result = TrangThai::key($raw);

        // Assert
        $this->assertSame($expected, $result);
    }

    #[Test]
    public function is_so_khop_khong_phan_biet_dau_va_hoa_thuong_tra_ve_dung_ket_qua(): void
    {
        // Arrange
        $status = 'Đã Thanh Toán';

        // Act
        $matchesPaid = TrangThai::is($status, 'cho xac nhan', 'da thanh toan');
        $matchesUnpaid = TrangThai::is($status, 'chua thanh toan', 'qua han');

        // Assert
        $this->assertTrue($matchesPaid);
        $this->assertFalse($matchesUnpaid);
    }

    /**
     * @return array<string, array{string, ?string, string, string}>
     */
    public static function labelAndCssProvider(): array
    {
        return [
            'hop dong cho ky' => ['hopdong', 'Cho ky', 'Chờ ký', 'a'],
            'hop dong dang hieu luc co dau' => ['hopdong', 'Đang hiệu lực', 'Đang hiệu lực', 'g'],
            'don dang ky tu choi' => ['dondk', 'Tu choi', 'Từ chối', 'r'],
            'hoa don cho xac nhan' => ['hoadon', 'Cho xac nhan', 'Chờ xác nhận', 'k'],
            'hoa don bi tu choi' => ['hoadon', 'Tu choi', 'Bị từ chối – nộp lại', 'r'],
            'su co dang xu ly' => ['suco', 'dang_xu_ly', 'Đang xử lý', 'k'],
            'phong bao tri' => ['phong', 'Bao tri', 'Đang bảo trì', 'a'],
            'ky luat da xu ly' => ['kyluat', 'Da xu ly', 'Đã xử lý', 'g'],
            'yeu cau roi ktx hoan thanh' => ['roi', 'Hoan thanh', 'Hoàn thành', 'g'],
            'gia tri la giu nguyen nhan' => ['hoadon', 'Trang thai la', 'Trang thai la', 'k'],
            'gia tri rong tra ve gach ngang' => ['hoadon', '', '—', 'k'],
            'gia tri null tra ve gach ngang' => ['hoadon', null, '—', 'k'],
        ];
    }

    #[Test]
    #[DataProvider('labelAndCssProvider')]
    public function label_va_css_cac_nhom_trang_thai_tra_ve_nhan_va_class_dung(
        string $group,
        ?string $value,
        string $expectedLabel,
        string $expectedCss,
    ): void {
        // Arrange — du lieu dau vao duoc cung cap boi DataProvider

        // Act
        $label = TrangThai::label($group, $value);
        $css = TrangThai::css($group, $value);

        // Assert
        $this->assertSame($expectedLabel, $label);
        $this->assertSame($expectedCss, $css);
    }

    #[Test]
    public function pill_gia_tri_chua_ky_tu_html_nguy_hiem_duoc_escape_an_toan(): void
    {
        // Arrange
        $xssInput = '<script>alert(1)</script>';

        // Act
        $html = TrangThai::pill('hoadon', $xssInput);

        // Assert
        $this->assertStringNotContainsString('<script>', $html);
        $this->assertStringContainsString('&lt;script&gt;alert(1)&lt;/script&gt;', $html);
        $this->assertStringStartsWith('<span class="pl k">', $html);
    }
}

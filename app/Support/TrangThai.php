<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Chuẩn hóa & hiển thị trạng thái.
 *
 * Trong DB các trạng thái được lưu dạng không dấu ("Cho duyet", "Da thanh toan"...).
 * Lớp này so khớp không phân biệt dấu/hoa thường nên dù nhóm đổi sang có dấu
 * ("Đã thanh toán") thì giao diện vẫn hiển thị đúng.
 *
 * Màu badge (class .pl trong layout): g = xanh lá, a = vàng, r = đỏ, k = xanh dương/trung tính.
 */
class TrangThai
{
    private const MAP = [
        'hopdong' => [
            'cho ky' => ['Chờ ký', 'a'],
            'dang hieu luc' => ['Đang hiệu lực', 'g'],
            'het han' => ['Hết hạn', 'k'],
            'da thanh ly' => ['Đã thanh lý', 'k'],
            'da huy' => ['Đã hủy', 'r'],
        ],
        'dondk' => [
            'cho duyet' => ['Chờ duyệt', 'a'],
            'da duyet' => ['Đã duyệt', 'g'],
            'tu choi' => ['Từ chối', 'r'],
            'da huy' => ['Đã hủy', 'k'],
        ],
        'roi' => [
            'cho xu ly' => ['Chờ xử lý', 'a'],
            'da duyet' => ['Đã duyệt', 'g'],
            'da xac nhan' => ['Đã xác nhận', 'g'],
            'hoan thanh' => ['Hoàn thành', 'g'],
            'tu choi' => ['Từ chối', 'r'],
            'da huy' => ['Đã hủy', 'k'],
        ],
        'hoadon' => [
            'chua thanh toan' => ['Chưa thanh toán', 'a'],
            'qua han' => ['Quá hạn', 'r'],
            'cho xac nhan' => ['Chờ xác nhận', 'k'],
            'da thanh toan' => ['Đã thanh toán', 'g'],
            'tu choi' => ['Bị từ chối – nộp lại', 'r'],
        ],
        'kyluat' => [
            'da ghi nhan' => ['Đã ghi nhận', 'a'],
            'dang xu ly' => ['Đang xử lý', 'a'],
            'da xu ly' => ['Đã xử lý', 'g'],
            'da huy' => ['Đã hủy', 'k'],
        ],
        'suco' => [
            'cho' => ['Chờ tiếp nhận', 'a'],
            'dang_xu_ly' => ['Đang xử lý', 'k'],
            'hoan_thanh' => ['Đã hoàn thành', 'g'],
        ],
        'phong' => [
            'trong' => ['Còn chỗ', 'g'],
            'day' => ['Đã đầy', 'r'],
            'bao tri' => ['Đang bảo trì', 'a'],
        ],
    ];

    public static function key(?string $value): string
    {
        return (string) Str::of((string) $value)->ascii()->lower()->squish();
    }

    /** So khớp một trạng thái với danh sách khóa (đã chuẩn hóa). */
    public static function is(?string $value, string ...$keys): bool
    {
        return in_array(self::key($value), $keys, true);
    }

    public static function label(string $group, ?string $value): string
    {
        $key = self::key($value);

        return self::MAP[$group][$key][0] ?? (($value === null || $value === '') ? '—' : (string) $value);
    }

    public static function css(string $group, ?string $value): string
    {
        return self::MAP[$group][self::key($value)][1] ?? 'k';
    }

    /** HTML badge đã được escape. */
    public static function pill(string $group, ?string $value): string
    {
        return '<span class="pl '.self::css($group, $value).'">'
            .e(self::label($group, $value)).'</span>';
    }
}

<?php

namespace App\Models;

use Database\Factories\ViPhamKiLuatFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class ViPhamKiLuat extends Model
{
    /** @use HasFactory<ViPhamKiLuatFactory> */
    use HasFactory;

    protected $table = 'ky_luat';

    public const LOAI_VI_PHAM = [
        'Ồn ào sau giờ quy định',
        'Về muộn',
        'Về KTX sau giờ giới nghiêm',
        'Hút thuốc lá trong phòng ở',
        'Sử dụng bếp điện trong phòng',
        'Gây mất trật tự sau 23h00',
        'Khác',
    ];

    public const HINH_THUC = [
        'Nhắc nhở',
        'Nhắc nhở bằng văn bản',
        'Cảnh cáo',
        'Khiển trách trước toàn phòng',
        'Phạt tiền',
        'Phạt tiền và thu giữ thiết bị',
        'Buộc rời KTX',
    ];

    public const TRANG_THAI = [
        'Da ghi nhan' => 'Mới ghi nhận',
        'Dang xu ly' => 'Đang xử lý',
        'Da xu ly' => 'Đã xử lý',
        'Da huy' => 'Đã hủy',
    ];

    public const TRANG_THAI_CSS = [
        'Da ghi nhan' => 'wa',
        'Dang xu ly' => 'wa',
        'Da xu ly' => 'ok',
        'Da huy' => 'er',
    ];

    protected $fillable = [
        'ma_vi_pham',
        'ten_vi_pham',
        'ngay_vi_pham',
        'hinh_thuc_xu_ly',
        'muc_phat',
        'minh_chung',
        'trang_thai',
        'sinh_vien_id',
        'quan_ly_id',
        'ly_do_huy',
    ];

    protected function casts(): array
    {
        return [
            'ngay_vi_pham' => 'date',
            'muc_phat' => 'decimal:2',
        ];
    }

    public function sinhVien(): BelongsTo
    {
        return $this->belongsTo(SinhVien::class, 'sinh_vien_id');
    }

    public function quanLy(): BelongsTo
    {
        return $this->belongsTo(QuanLy::class, 'quan_ly_id');
    }

    public function thanhToans(): HasMany
    {
        return $this->hasMany(ThanhToanKyLuat::class, 'ky_luat_id');
    }

    public function trangThaiCode(): string
    {
        $rawStatus = trim((string) ($this->trang_thai ?? ''));

        return array_key_exists($rawStatus, self::TRANG_THAI) ? $rawStatus : 'Da ghi nhan';
    }

    public function trangThaiLabel(): string
    {
        return self::TRANG_THAI[$this->trangThaiCode()];
    }

    public function trangThaiCss(): string
    {
        return self::TRANG_THAI_CSS[$this->trangThaiCode()];
    }

    public static function hinhThucCoPhatTien(?string $hinhThuc): bool
    {
        $normalized = Str::lower(Str::ascii(trim((string) $hinhThuc)));

        return str_contains($normalized, 'phat tien');
    }
}

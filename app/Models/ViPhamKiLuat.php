<?php

namespace App\Models;

use Database\Factories\ViPhamKiLuatFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Bảng ky_luat (vi phạm & xử lý kỷ luật). */
class ViPhamKiLuat extends Model
{
    /** @use HasFactory<ViPhamKiLuatFactory> */
    use HasFactory;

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
        'Dang xu ly'  => 'Đang xử lý',
        'Da xu ly'    => 'Đã xử lý',
        'Da huy'      => 'Đã hủy',
    ];

    public const TRANG_THAI_CSS = [
        'Da ghi nhan' => 'wa',
        'Dang xu ly'  => 'wa',
        'Da xu ly'    => 'ok',
        'Da huy'      => 'er',
    ];

    protected $table = 'ky_luat';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'ngay_vi_pham' => 'date',
            'muc_phat' => 'float',
            'muc_phat'     => 'float',
        ];
    }

    public function sinhVien(): BelongsTo
    {
        return $this->belongsTo(SinhVien::class, 'sinh_vien_id', 'id');
    }

    public function quanLy(): BelongsTo
    {
        return $this->belongsTo(QuanLy::class, 'quan_ly_id', 'id');
    }

    public function trangThaiCode(): string
    {
        $raw = (string) ($this->trang_thai ?? '');

        return isset(self::TRANG_THAI[$raw]) ? $raw : 'Da ghi nhan';
    }

    public function trangThaiLabel(): string
    {
        $code = $this->trangThaiCode();

        return self::TRANG_THAI[$code] ?? $code;
    }

    public function trangThaiCss(): string
    {
        $code = $this->trangThaiCode();

        return self::TRANG_THAI_CSS[$code] ?? 'wa';
    }
}

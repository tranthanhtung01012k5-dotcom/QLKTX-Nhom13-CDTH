<?php

namespace App\Models;

use Database\Factories\SuCoFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Bảng su_co không có cột trạng thái, nên trạng thái được suy ra từ dữ liệu:
 *  - ngay_hoan_thanh có giá trị                    => hoan_thanh
 *  - đã có quản lý nhận (quan_ly_id) / ghi chú xử lý => dang_xu_ly
 *  - còn lại                                        => cho
 */
class SuCo extends Model
{
    /** @use HasFactory<SuCoFactory> */
    /** @use HasFactory<\Database\Factories\SuCoFactory> */
    use HasFactory;

    public const LOAI = [
        'Điện',
        'Nước',
        'Nội thất / thiết bị',
        'Internet / mạng',
        'Vệ sinh',
        'An ninh / trật tự',
        'Khác',
    ];

    public const MUC_DO = ['Thấp', 'Trung bình', 'Cao', 'Khẩn cấp'];

    public const TRANG_THAI = [
        'Chua xu ly'    => 'Chưa xử lý',
        'Da tiep nhan'  => 'Đã tiếp nhận',
        'Dang xu ly'    => 'Đang xử lý',
        'Da hoan thanh' => 'Đã xử lý',
    ];

    public const TRANG_THAI_CSS = [
        'Chua xu ly'    => 'er',
        'Da tiep nhan'  => 'wa',
        'Dang xu ly'    => 'wa',
        'Da hoan thanh' => 'ok',
    ];

    public const MUC_DO_NHAN = [
        'Thap'       => 'Thấp',
        'Trung binh' => 'Trung bình',
        'Cao'        => 'Cao',
        'Khan cap'   => 'Khẩn cấp',
    ];

    protected $table = 'su_co';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'ngay_bao_cao' => 'datetime',
            'ngay_bao_cao'    => 'datetime',
            'ngay_hoan_thanh' => 'datetime',
        ];
    }

    public function phong(): BelongsTo
    {
        return $this->belongsTo(Phong::class, 'phong_id', 'id');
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

        if (isset(self::TRANG_THAI[$raw])) {
            return $raw;
        }

        return match ($this->trangThaiKey()) {
            'hoan_thanh' => 'Da hoan thanh',
            'dang_xu_ly' => 'Dang xu ly',
            default      => 'Chua xu ly',
        };
    }

    public function trangThaiLabel(): string
    {
        $code = $this->trangThaiCode();

        return self::TRANG_THAI[$code] ?? $code;
    }

    public function trangThaiCss(): string
    {
        $code = $this->trangThaiCode();

        return self::TRANG_THAI_CSS[$code] ?? 'er';
    }

    public function mucDoLabel(): string
    {
        $raw = trim((string) ($this->muc_do_uu_tien ?? ''));

        if ($raw === '') {
            return '—';
        }

        return self::MUC_DO_NHAN[$raw] ?? $raw;
    }

    public function trangThaiKey(): string
    {
        if ($this->ngay_hoan_thanh !== null) {
            return 'hoan_thanh';
        }

        if ($this->quan_ly_id !== null || filled($this->ghi_chu_xu_ly)) {
            return 'dang_xu_ly';
        }

        return 'cho';
    }

    /** Sinh viên chỉ được sửa/xóa khi Ban quản lý chưa tiếp nhận. */
    public function choPhepSua(): bool
    {
        return $this->trangThaiKey() === 'cho';
    }

    public function scopeTrangThai(Builder $query, string $key): Builder
    {
        return match ($key) {
            'hoan_thanh' => $query->whereNotNull('ngay_hoan_thanh'),
            'dang_xu_ly' => $query->whereNull('ngay_hoan_thanh')
                ->where(fn ($q) => $q->whereNotNull('quan_ly_id')
                    ->orWhere(fn ($q2) => $q2->whereNotNull('ghi_chu_xu_ly')->where('ghi_chu_xu_ly', '<>', ''))),
            'cho' => $query->whereNull('ngay_hoan_thanh')
                ->whereNull('quan_ly_id')
                ->where(fn ($q) => $q->whereNull('ghi_chu_xu_ly')->orWhere('ghi_chu_xu_ly', '')),
                ->where(fn($q) => $q->whereNotNull('quan_ly_id')
                    ->orWhere(fn($q2) => $q2->whereNotNull('ghi_chu_xu_ly')->where('ghi_chu_xu_ly', '<>', ''))),
            'cho' => $query->whereNull('ngay_hoan_thanh')
                ->whereNull('quan_ly_id')
                ->where(fn($q) => $q->whereNull('ghi_chu_xu_ly')->orWhere('ghi_chu_xu_ly', '')),
            default => $query,
        };
    }
}

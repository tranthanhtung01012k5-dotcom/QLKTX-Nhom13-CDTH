<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Database\Factories\SuCoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SuCo extends Model
{
    /** @use HasFactory<SuCoFactory> */
    use HasFactory;

    protected $table = 'su_co';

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
        'Chua xu ly' => 'Chưa xử lý',
        'Da tiep nhan' => 'Đã tiếp nhận',
        'Dang xu ly' => 'Đang xử lý',
        'Da hoan thanh' => 'Đã xử lý',
    ];

    public const TRANG_THAI_CSS = [
        'Chua xu ly' => 'er',
        'Da tiep nhan' => 'wa',
        'Dang xu ly' => 'wa',
        'Da hoan thanh' => 'ok',
    ];

    public const MUC_DO_NHAN = [
        'Thap' => 'Thấp',
        'Trung binh' => 'Trung bình',
        'Cao' => 'Cao',
        'Khan cap' => 'Khẩn cấp',
    ];

    protected $fillable = [
        'ma_su_co',
        'loai_su_co',
        'vi_tri',
        'mo_ta',
        'muc_do_uu_tien',
        'anh_minh_hoa',
        'ghi_chu_xu_ly',
        'ngay_bao_cao',
        'ngay_hoan_thanh',
        'trang_thai',
        'phong_id',
        'sinh_vien_id',
        'quan_ly_id',
    ];

    protected function casts(): array
    {
        return [
            'ngay_bao_cao' => 'datetime',
            'ngay_hoan_thanh' => 'datetime',
        ];
    }

    public function phong(): BelongsTo
    {
        return $this->belongsTo(Phong::class, 'phong_id');
    }

    public function sinhVien(): BelongsTo
    {
        return $this->belongsTo(SinhVien::class, 'sinh_vien_id');
    }

    public function hinhAnhs(): HasMany
    {
        return $this->hasMany(HinhAnhSuCo::class, 'su_co_id');
    }

    public function quanLy(): BelongsTo
    {
        return $this->belongsTo(QuanLy::class, 'quan_ly_id');
    }

    public function trangThaiCode(): string
    {
        $rawStatus = trim((string) ($this->trang_thai ?? ''));

        if (array_key_exists($rawStatus, self::TRANG_THAI)) {
            return $rawStatus;
        }

        return match ($this->trangThaiKey()) {
            'hoan_thanh' => 'Da hoan thanh',
            'dang_xu_ly' => 'Dang xu ly',
            default => 'Chua xu ly',
        };
    }

    public function trangThaiLabel(): string
    {
        return self::TRANG_THAI[$this->trangThaiCode()];
    }

    public function trangThaiCss(): string
    {
        return self::TRANG_THAI_CSS[$this->trangThaiCode()];
    }

    public function mucDoLabel(): string
    {
        $rawPriority = trim((string) ($this->muc_do_uu_tien ?? ''));

        return $rawPriority === '' ? '—' : (self::MUC_DO_NHAN[$rawPriority] ?? $rawPriority);
    }

    public function trangThaiKey(): string
    {
        $rawStatus = trim((string) ($this->trang_thai ?? ''));

        if (array_key_exists($rawStatus, self::TRANG_THAI)) {
            return match ($rawStatus) {
                'Da hoan thanh' => 'hoan_thanh',
                'Chua xu ly' => 'cho',
                default => 'dang_xu_ly',
            };
        }

        if ($this->ngay_hoan_thanh !== null) {
            return 'hoan_thanh';
        }

        if ($this->quan_ly_id !== null || filled($this->ghi_chu_xu_ly)) {
            return 'dang_xu_ly';
        }

        return 'cho';
    }

    public function choPhepSua(): bool
    {
        return $this->trangThaiKey() === 'cho';
    }

    public function scopeTrangThai(Builder $query, string $key): Builder
    {
        return match ($key) {
            'hoan_thanh' => $query->where('trang_thai', 'Da hoan thanh'),
            'dang_xu_ly' => $query->whereIn('trang_thai', ['Da tiep nhan', 'Dang xu ly']),
            'cho' => $query->where('trang_thai', 'Chua xu ly'),
            default => $query,
        };
    }
}

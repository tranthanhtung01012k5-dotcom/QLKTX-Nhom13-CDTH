<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Database\Factories\ThongBaoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ThongBao extends Model
{
    /** @use HasFactory<ThongBaoFactory> */
    use HasFactory;

    protected $table = 'thong_bao';

    public const DOI_TUONG = [
        'Sinh vien' => 'Toàn bộ sinh viên',
        'Theo toa nha' => 'Theo tòa nhà',
        'Ban quan ly' => 'Ban quản lý',
    ];

    public const TRANG_THAI = [
        'Hien thi' => 'Đã gửi',
        'An' => 'Nháp',
    ];

    public const TRANG_THAI_CSS = [
        'Hien thi' => 'ok',
        'An' => 'wa',
    ];

    protected $fillable = [
        'ma_thong_bao',
        'tieu_de',
        'noi_dung',
        'sinh_vien_id',
        'toa_nha_id',
        'doi_tuong_nhan',
        'ngay_tao',
        'trang_thai',
        'quan_ly_id',
    ];

    protected function casts(): array
    {
        return [
            'ngay_tao' => 'datetime',
        ];
    }

    public function quanLy(): BelongsTo
    {
        return $this->belongsTo(QuanLy::class, 'quan_ly_id');
    }

    public function toaNha(): BelongsTo
    {
        return $this->belongsTo(ToaNha::class, 'toa_nha_id');
    }

    public function scopeVisibleToStudents(Builder $query, ?int $sinhVienId = null, ?int $toaNhaId = null): Builder
    {
        return $query
            ->whereIn('thong_bao.trang_thai', ['Hien thi', 'Hiển thị', 'Da gui', 'Đã gửi'])
            ->where(function (Builder $query) use ($sinhVienId, $toaNhaId): void {
                $query->where(function (Builder $query): void {
                    $query->whereNull('thong_bao.sinh_vien_id')
                        ->whereNull('thong_bao.toa_nha_id')
                        ->where(function (Builder $query): void {
                            $query->whereNull('thong_bao.doi_tuong_nhan')
                                ->orWhere('thong_bao.doi_tuong_nhan', '')
                                ->orWhereRaw('LOWER(thong_bao.doi_tuong_nhan) IN (?, ?, ?, ?)', [
                                    'sinh vien',
                                    'sinh viên',
                                    'tat ca',
                                    'tất cả',
                                ]);
                        });
                });

                if ($sinhVienId !== null) {
                    $query->orWhere('thong_bao.sinh_vien_id', $sinhVienId);
                }

                if ($toaNhaId !== null) {
                    $query->orWhere(function (Builder $buildingQuery) use ($toaNhaId): void {
                        $buildingQuery->whereNull('thong_bao.sinh_vien_id')
                            ->where('thong_bao.toa_nha_id', $toaNhaId)
                            ->whereIn('thong_bao.doi_tuong_nhan', ['Theo toa nha', 'Theo tòa nhà']);
                    });
                }
            });
    }

    public function scopeChoSinhVien(Builder $query, ?int $sinhVienId = null, ?int $toaNhaId = null): Builder
    {
        return $this->scopeVisibleToStudents($query, $sinhVienId, $toaNhaId);
    }
    public function laMoi(): bool
    {
        $createdAt = $this->ngay_tao ?? $this->created_at;

        return $createdAt !== null && $createdAt->gte(now()->subDays(7));
    }

    public function trangThaiCode(): string
    {
        return in_array(trim((string) $this->trang_thai), ['An', 'Nhap', 'Nháp'], true) ? 'An' : 'Hien thi';
    }

    public function trangThaiLabel(): string
    {
        return self::TRANG_THAI[$this->trangThaiCode()];
    }

    public function trangThaiCss(): string
    {
        return self::TRANG_THAI_CSS[$this->trangThaiCode()];
    }

    public function laNhap(): bool
    {
        return $this->trangThaiCode() === 'An';
    }

    public function doiTuongCode(): string
    {
        $rawAudience = trim((string) ($this->doi_tuong_nhan ?? ''));

        if ($rawAudience === '' || in_array($rawAudience, ['Sinh vien', 'Sinh viên', 'Tat ca', 'Tất cả', 'Toan bo', 'Toàn bộ', 'Moi nguoi'], true)) {
            return 'Sinh vien';
        }

        if (in_array($rawAudience, ['Theo toa nha', 'Theo tòa nhà'], true)) {
            return 'Theo toa nha';
        }

        if (in_array($rawAudience, ['Ban quan ly', 'Ban quản lý'], true)) {
            return 'Ban quan ly';
        }

        return $rawAudience;
    }

    public function doiTuongLabel(): string
    {
        return self::DOI_TUONG[$this->doiTuongCode()] ?? $this->doiTuongCode();
    }
}

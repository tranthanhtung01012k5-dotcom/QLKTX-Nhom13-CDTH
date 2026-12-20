<?php

namespace App\Models;

use Database\Factories\ThongBaoFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ThongBao extends Model
{
    /** @use HasFactory<ThongBaoFactory> */
    use HasFactory;

    public const DOI_TUONG = [
        'Sinh vien' => 'Toàn bộ sinh viên',
        'Theo toa nha' => 'Theo tòa nhà',
        'Theo phong' => 'Theo phòng',
        'Sinh vien chi dinh' => 'Sinh viên chỉ định',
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

    protected $table = 'thong_bao';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['ngay_tao' => 'datetime'];
    }

    public function quanLy(): BelongsTo
    {
        return $this->belongsTo(QuanLy::class, 'quan_ly_id', 'id');
    }

    public function toaNha(): BelongsTo
    {
        return $this->belongsTo(ToaNha::class, 'toa_nha_id');
    }

    public function sinhVien(): BelongsTo
    {
        return $this->belongsTo(SinhVien::class, 'sinh_vien_id');
    }

    public function phong(): BelongsTo
    {
        return $this->belongsTo(Phong::class, 'phong_id');
    }

    /**
     * Thông báo sinh viên được xem: đang hiển thị và gửi tới sinh viên / tất cả.
     * (MySQL collation utf8mb4_unicode_ci không phân biệt dấu nên "Sinh viên" = "Sinh vien".)
     */
    public function scopeChoSinhVien(Builder $query, ?int $sinhVienId = null): Builder
    {
        $query->whereIn('thong_bao.trang_thai', ['Hien thi', 'Hiển thị', 'Dang hien thi', 'Đang hiển thị', 'Da gui', 'Đã gửi']);

        if ($sinhVienId === null) {
            return $query->whereNull('thong_bao.sinh_vien_id')
                ->whereNull('thong_bao.toa_nha_id')
                ->whereNull('thong_bao.phong_id')
                ->where(function (Builder $audience): void {
                    $audience->whereNull('thong_bao.doi_tuong_nhan')
                        ->orWhere('thong_bao.doi_tuong_nhan', '')
                        ->orWhereIn('thong_bao.doi_tuong_nhan', ['Sinh vien', 'Sinh viên', 'Tat ca', 'Tất cả', 'Toan bo', 'Moi nguoi']);
                });
        }

        $student = SinhVien::query()->with('phong.tang')->find($sinhVienId);
        $roomId = $student?->phong_id;
        $buildingId = $student?->phong?->tang?->toa_nha_id;

        return $query->where(function (Builder $recipient) use ($sinhVienId, $roomId, $buildingId): void {
            $recipient->where(function (Builder $broadcast): void {
                $broadcast->whereNull('thong_bao.sinh_vien_id')
                    ->whereNull('thong_bao.toa_nha_id')
                    ->whereNull('thong_bao.phong_id')
                    ->where(function (Builder $audience): void {
                        $audience->whereNull('thong_bao.doi_tuong_nhan')
                            ->orWhere('thong_bao.doi_tuong_nhan', '')
                            ->orWhereIn('thong_bao.doi_tuong_nhan', ['Sinh vien', 'Sinh viên', 'Tat ca', 'Tất cả', 'Toan bo', 'Moi nguoi']);
                    });
            })->orWhere('thong_bao.sinh_vien_id', $sinhVienId);

            if ($buildingId !== null) {
                $recipient->orWhere(function (Builder $building) use ($buildingId): void {
                    $building->where('thong_bao.toa_nha_id', $buildingId)
                        ->whereIn('thong_bao.doi_tuong_nhan', ['Theo toa nha', 'Theo tòa nhà']);
                });
            }

            if ($roomId !== null) {
                $recipient->orWhere(function (Builder $room) use ($roomId): void {
                    $room->where('thong_bao.phong_id', $roomId)
                        ->whereIn('thong_bao.doi_tuong_nhan', ['Theo phong', 'Theo phòng']);
                });
            }
        });
    }

    public function laMoi(): bool
    {
        $moc = $this->ngay_tao ?? $this->created_at;

        return $moc !== null && $moc->gte(now()->subDays(7));
    }

    public function trangThaiCode(): string
    {
        $raw = trim((string) ($this->trang_thai ?? ''));

        if (in_array($raw, ['An', 'Nhap', 'Nháp'], true)) {
            return 'An';
        }

        return 'Hien thi';
    }

    public function trangThaiLabel(): string
    {
        $code = $this->trangThaiCode();

        return self::TRANG_THAI[$code] ?? $code;
    }

    public function trangThaiCss(): string
    {
        $code = $this->trangThaiCode();

        return self::TRANG_THAI_CSS[$code] ?? 'ok';
    }

    public function laNhap(): bool
    {
        return $this->trangThaiCode() === 'An';
    }

    public function doiTuongCode(): string
    {
        $raw = trim((string) ($this->doi_tuong_nhan ?? ''));

        if ($raw === '') {
            return $this->sinh_vien_id !== null ? 'Sinh vien chi dinh' : 'Sinh vien';
        }

        if (in_array($raw, ['Sinh vien', 'Sinh viên', 'Tat ca', 'Tất cả', 'Toan bo', 'Toan bo sinh vien', 'Toàn bộ sinh viên', 'Moi nguoi'], true)) {
            return 'Sinh vien';
        }

        if (in_array($raw, ['Theo toa nha', 'Theo tòa nhà'], true)) {
            return 'Theo toa nha';
        }

        if (in_array($raw, ['Theo phong', 'Theo phòng'], true)) {
            return 'Theo phong';
        }

        if (in_array($raw, ['Sinh vien chi dinh', 'Sinh viên chỉ định', 'Ca nhan', 'Cá nhân'], true)) {
            return 'Sinh vien chi dinh';
        }

        if (in_array($raw, ['Ban quan ly', 'Ban quản lý'], true)) {
            return 'Ban quan ly';
        }

        return $raw;
    }

    public function doiTuongLabel(): string
    {
        $code = $this->doiTuongCode();

        return self::DOI_TUONG[$code] ?? $code;
    }
}

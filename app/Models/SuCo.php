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

    protected $table = 'su_co';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'ngay_bao_cao' => 'datetime',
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
            default => $query,
        };
    }
}

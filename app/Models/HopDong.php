<?php

namespace App\Models;

use App\Support\TrangThai;
use Database\Factories\HopDongFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HopDong extends Model
{
    /** @use HasFactory<HopDongFactory> */
    use HasFactory;

    protected $table = 'hop_dong';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'ngay_ky' => 'date',
            'ngay_bat_dau' => 'date',
            'ngay_ket_thuc' => 'date',
            'ngay_thanh_ly' => 'date',
            'tien_coc' => 'float',
            'gia_phong' => 'float',
        ];
    }

    public function phong(): BelongsTo
    {
        return $this->belongsTo(Phong::class, 'phong_id', 'id');
    }

    public function quanLy(): BelongsTo
    {
        return $this->belongsTo(QuanLy::class, 'quan_ly_id', 'id');
    }

    public function dangHieuLuc(): bool
    {
        return TrangThai::is($this->trang_thai, 'dang hieu luc');
    }

    /** Số ngày còn lại của hợp đồng (âm nếu đã quá hạn). */
    public function soNgayConLai(): int
    {
        return (int) now()->startOfDay()->diffInDays($this->ngay_ket_thuc->copy()->startOfDay(), false);
    }

    /** Tiến độ thời gian của hợp đồng (0-100). */
    public function tienDoPhanTram(): int
    {
        $tong = max(1, $this->ngay_bat_dau->diffInDays($this->ngay_ket_thuc));
        $qua = $this->ngay_bat_dau->diffInDays(now()->startOfDay(), false);

        return (int) max(0, min(100, round($qua / $tong * 100)));
    }
}

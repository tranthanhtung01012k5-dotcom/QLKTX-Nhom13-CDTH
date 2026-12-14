<?php

namespace App\Models;

use App\Support\TrangThai;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DonDangKy extends Model
{
    protected $table = 'don_dang_ky';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'ngay_nop' => 'datetime',
        ];
    }

    public function sinhVien(): BelongsTo
    {
        return $this->belongsTo(SinhVien::class, 'sinh_vien_id', 'id');
    }

    public function dotDangKy(): BelongsTo
    {
        return $this->belongsTo(DotDangKy::class, 'dot_dang_ky_id', 'id');
    }

    public function loaiPhong(): BelongsTo
    {
        return $this->belongsTo(LoaiPhong::class, 'loai_phong_id', 'id');
    }

    public function toaNhaUuTien(): BelongsTo
    {
        return $this->belongsTo(ToaNha::class, 'toa_nha_uu_tien_id');
    }

    public function phong(): BelongsTo
    {
        return $this->belongsTo(Phong::class, 'phong_id', 'id');
    }

    public function quanLy(): BelongsTo
    {
        return $this->belongsTo(QuanLy::class, 'quan_ly_id', 'id');
    }

    public function choDuyet(): bool
    {
        return TrangThai::is($this->trang_thai_duyet, 'cho duyet');
    }

    /** Đơn còn hiệu lực (chưa bị từ chối / hủy). */
    public function conHieuLuc(): bool
    {
        return ! TrangThai::is($this->trang_thai_duyet, 'tu choi', 'da huy');
    }
}

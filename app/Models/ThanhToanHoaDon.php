<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ThanhToanHoaDon extends Model
{
    protected $table = 'thanh_toan_hoa_don';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['so_tien' => 'decimal:2', 'ngay_nop' => 'datetime', 'ngay_xac_nhan' => 'datetime'];
    }

    public function hoaDon(): BelongsTo
    {
        return $this->belongsTo(HoaDon::class, 'hoa_don_id');
    }

    public function sinhVien(): BelongsTo
    {
        return $this->belongsTo(SinhVien::class, 'sinh_vien_id');
    }

    public function quanLy(): BelongsTo
    {
        return $this->belongsTo(QuanLy::class, 'quan_ly_id');
    }
}

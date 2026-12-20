<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ThanhToanKyLuat extends Model
{
    protected $table = 'thanh_toan_ky_luat';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'so_tien' => 'decimal:2',
            'ngay_nop' => 'datetime',
            'ngay_xac_nhan' => 'datetime',
        ];
    }

    public function kyLuat(): BelongsTo
    {
        return $this->belongsTo(ViPhamKiLuat::class, 'ky_luat_id');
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

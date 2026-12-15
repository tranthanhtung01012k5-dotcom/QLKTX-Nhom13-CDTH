<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class YeuCauChuyenPhong extends Model
{
    protected $table = 'yeu_cau_chuyen_phong';

    protected $guarded = ['id'];

    public function sinhVien(): BelongsTo
    {
        return $this->belongsTo(SinhVien::class, 'sinh_vien_id');
    }

    public function phongCu(): BelongsTo
    {
        return $this->belongsTo(Phong::class, 'phong_cu_id');
    }

    public function phongMoi(): BelongsTo
    {
        return $this->belongsTo(Phong::class, 'phong_moi_id');
    }

    public function quanLy(): BelongsTo
    {
        return $this->belongsTo(QuanLy::class, 'quan_ly_id');
    }
}

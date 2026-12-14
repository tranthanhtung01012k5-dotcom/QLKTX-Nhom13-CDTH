<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class YeuCauGiaHan extends Model
{
    protected $table = 'yeu_cau_gia_han';

    protected $fillable = [
        'ma_yeu_cau',
        'hop_dong_id',
        'sinh_vien_id',
        'ngay_ket_thuc_de_xuat',
        'ly_do',
        'trang_thai',
        'ly_do_tu_choi',
    ];

    protected function casts(): array
    {
        return [
            'ngay_ket_thuc_de_xuat' => 'date',
        ];
    }

    public function hopDong(): BelongsTo
    {
        return $this->belongsTo(HopDong::class, 'hop_dong_id');
    }

    public function sinhVien(): BelongsTo
    {
        return $this->belongsTo(SinhVien::class, 'sinh_vien_id');
    }
}

<?php

namespace App\Models;

use Database\Factories\ViPhamKiLuatFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Bảng ky_luat (vi phạm & xử lý kỷ luật). */
class ViPhamKiLuat extends Model
{
    /** @use HasFactory<ViPhamKiLuatFactory> */
    use HasFactory;

    protected $table = 'ky_luat';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'ngay_vi_pham' => 'date',
            'muc_phat' => 'float',
        ];
    }

    public function sinhVien(): BelongsTo
    {
        return $this->belongsTo(SinhVien::class, 'sinh_vien_id', 'id');
    }

    public function quanLy(): BelongsTo
    {
        return $this->belongsTo(QuanLy::class, 'quan_ly_id', 'id');
    }
}

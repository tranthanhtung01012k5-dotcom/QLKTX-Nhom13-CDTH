<?php

namespace App\Models;

use Database\Factories\DienNuocFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DienNuoc extends Model
{
    /** @use HasFactory<DienNuocFactory> */
    use HasFactory;

    protected $table = 'chi_so_dien_nuoc';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['ngay_ghi' => 'datetime'];
    }

    public function phong(): BelongsTo
    {
        return $this->belongsTo(Phong::class, 'phong_id', 'id');
    }

    public function soDienTieuThu(): int
    {
        return max(0, (int) $this->chi_so_dien_moi - (int) $this->chi_so_dien_cu);
    }

    public function soNuocTieuThu(): int
    {
        return max(0, (int) $this->chi_so_nuoc_moi - (int) $this->chi_so_nuoc_cu);
    }
}

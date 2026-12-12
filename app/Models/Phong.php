<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Phong extends Model
{
    protected $table = 'phong';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'gia_phong' => 'float',
            'suc_chua' => 'integer',
            'so_nguoi_hien_tai' => 'integer',
        ];
    }

    public function tang(): BelongsTo
    {
        return $this->belongsTo(Tang::class, 'tang_id', 'id');
    }

    public function loaiPhong(): BelongsTo
    {
        return $this->belongsTo(LoaiPhong::class, 'loai_phong_id', 'id');
    }

    public function truongPhong(): BelongsTo
    {
        return $this->belongsTo(SinhVien::class, 'truong_phong_id', 'id');
    }

    public function sinhViens(): HasMany
    {
        return $this->hasMany(SinhVien::class, 'phong_id', 'id');
    }
}

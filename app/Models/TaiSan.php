<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TaiSan extends Model
{
    protected $table = 'tai_san';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['ngay_mua' => 'date'];
    }

    public function phong(): BelongsTo
    {
        return $this->belongsTo(Phong::class, 'phong_id');
    }
}

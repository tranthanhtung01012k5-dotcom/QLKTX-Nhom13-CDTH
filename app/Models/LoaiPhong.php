<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LoaiPhong extends Model
{
    protected $table = 'loai_phong';

    protected $guarded = ['id'];

    public function phongs(): HasMany
    {
        return $this->hasMany(Phong::class, 'loai_phong_id', 'id');
    }
}

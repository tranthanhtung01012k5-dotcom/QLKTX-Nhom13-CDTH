<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GiaTien extends Model
{
    protected $table = 'gia_tien';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['don_gia' => 'float'];
    }
}

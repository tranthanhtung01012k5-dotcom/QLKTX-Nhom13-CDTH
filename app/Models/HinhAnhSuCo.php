<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HinhAnhSuCo extends Model
{
    protected $table = 'hinh_anh_su_co';

    protected $fillable = [
        'su_co_id',
        'duong_dan',
    ];

    public function suCo(): BelongsTo
    {
        return $this->belongsTo(SuCo::class, 'su_co_id');
    }
}

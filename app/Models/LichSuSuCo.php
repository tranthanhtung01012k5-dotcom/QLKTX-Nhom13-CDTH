<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LichSuSuCo extends Model
{
    protected $table = 'lich_su_su_co';

    protected $guarded = ['id'];

    public function suCo(): BelongsTo
    {
        return $this->belongsTo(SuCo::class, 'su_co_id');
    }

    public function quanLy(): BelongsTo
    {
        return $this->belongsTo(QuanLy::class, 'quan_ly_id');
    }
}

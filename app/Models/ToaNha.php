<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ToaNha extends Model
{
    protected $table = 'toa_nha';

    protected $fillable = ['ma_toa', 'ten_toa', 'so_tang', 'trang_thai'];
}

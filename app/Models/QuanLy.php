<?php

namespace App\Models;

use Database\Factories\QuanLyFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuanLy extends Model
{
    /** @use HasFactory<QuanLyFactory> */
    use HasFactory;

    protected $table = 'quan_ly';

    protected $fillable = [
        'ho_ten',
        'email',
        'so_dien_thoai',
    ];
}

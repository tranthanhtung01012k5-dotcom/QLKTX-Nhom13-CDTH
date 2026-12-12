<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Tang extends Model
{
    protected $table = 'tang';

    public const TRANG_THAI = [
        'Dang hoat dong' => 'Đang hoạt động',
        'Ngung hoat dong' => 'Ngừng hoạt động',
        'Dang sua chua' => 'Đang sửa chữa',
    ];

    protected $fillable = ['ma_tang', 'ten_tang', 'toa_nha_id', 'trang_thai'];

    public function toaNha(): BelongsTo
    {
        return $this->belongsTo(ToaNha::class, 'toa_nha_id', 'id');
    }
}

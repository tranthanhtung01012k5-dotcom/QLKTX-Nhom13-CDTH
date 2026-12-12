<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DotDangKy extends Model
{
    protected $table = 'dot_dang_ky';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'ngay_bat_dau' => 'date',
            'ngay_ket_thuc' => 'date',
            'chi_tieu' => 'integer',
        ];
    }

    /** Các đợt đang mở: trạng thái "Mo" và nằm trong khoảng ngày cho phép. */
    public function scopeDangMo(Builder $query): Builder
    {
        $today = now()->toDateString();

        return $query->whereIn('trang_thai', ['Mo', 'Dang mo'])
            ->where(fn ($q) => $q->whereNull('ngay_bat_dau')->orWhere('ngay_bat_dau', '<=', $today))
            ->where(fn ($q) => $q->whereNull('ngay_ket_thuc')->orWhere('ngay_ket_thuc', '>=', $today));
    }

    public function donDangKys(): HasMany
    {
        return $this->hasMany(DonDangKy::class, 'dot_dang_ky_id', 'id');
    }
}

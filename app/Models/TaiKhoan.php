<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class TaiKhoan extends Authenticatable
{
    use Notifiable;
    use SoftDeletes;

    public const SUPER_MANAGER_CODE = 'TK_QL01';

    // Bảng lưu tài khoản trong database
    protected $table = 'tai_khoan';

    // Nếu khóa chính không phải 'id', đổi lại cho đúng (vd: protected $primaryKey = 'ma_tk';)
    // Nếu bảng không có created_at / updated_at, bật dòng dưới:
    // public $timestamps = false;

    protected $fillable = [
        'ten_dang_nhap',
        'mat_khau',
    ];

    protected $hidden = [
        'mat_khau',
        'remember_token',
    ];

    public function quanLy(): BelongsTo
    {
        return $this->belongsTo(QuanLy::class, 'nguoi_dung_id', 'id');
    }

    public function sinhVien(): BelongsTo
    {
        return $this->belongsTo(SinhVien::class, 'nguoi_dung_id', 'id');
    }

    public function isSuperManager(): bool
    {
        return mb_strtoupper(trim((string) $this->ma_tai_khoan)) === self::SUPER_MANAGER_CODE;
    }

    public function isManager(): bool
    {
        return (int) $this->vai_tro === 1;
    }

    public function isStudent(): bool
    {
        return (int) $this->vai_tro === 2;
    }

    public function isActive(): bool
    {
        return (int) $this->trang_thai === 1;
    }

    public function getAuthPassword(): string
    {
        return (string) $this->mat_khau;
    }

    protected function casts(): array
    {
        return [
            'mat_khau' => 'hashed',
            'deleted_at' => 'datetime',
        ];
    }
}

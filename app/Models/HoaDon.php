<?php

namespace App\Models;

use App\Support\TrangThai;
use Database\Factories\HoaDonFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HoaDon extends Model
{
    /** @use HasFactory<HoaDonFactory> */
    use HasFactory;

    /** Các trạng thái mà sinh viên còn phải (hoặc được phép) nộp tiền. */
    public const TRANG_THAI_CAN_THANH_TOAN = ['Chua thanh toan', 'Qua han', 'Tu choi'];

    protected $table = 'hoa_don';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'tien_dien' => 'float',
            'tien_nuoc' => 'float',
            'tien_phong' => 'float',
            'tong_tien' => 'float',
            'so_tien' => 'float',
            'ngay_phat_hanh' => 'date',
            'han_thanh_toan' => 'date',
            'ngay_thanh_toan' => 'datetime',
        ];
    }

    public function sinhVien(): BelongsTo
    {
        return $this->belongsTo(SinhVien::class, 'sinh_vien_id', 'id');
    }

    public function phong(): BelongsTo
    {
        return $this->belongsTo(Phong::class, 'phong_id', 'id');
    }

    public function thanhToans(): HasMany
    {
        return $this->hasMany(ThanhToanHoaDon::class, 'hoa_don_id')->latest();
    }

    public function canThanhToan(): bool
    {
        return TrangThai::is($this->trang_thai, 'chua thanh toan', 'qua han', 'tu choi');
    }

    public function daThanhToan(): bool
    {
        return TrangThai::is($this->trang_thai, 'da thanh toan');
    }

    public function choXacNhan(): bool
    {
        return TrangThai::is($this->trang_thai, 'cho xac nhan');
    }

    /** Chưa thanh toán và đã quá hạn nộp. */
    public function quaHan(): bool
    {
        if (TrangThai::is($this->trang_thai, 'qua han')) {
            return true;
        }

        return $this->canThanhToan()
            && $this->han_thanh_toan !== null
            && $this->han_thanh_toan->lt(now()->startOfDay());
    }

    /** Trạng thái dùng để hiển thị (tự chuyển "Quá hạn" khi quá hạn nộp). */
    public function trangThaiHienThi(): string
    {
        if ($this->quaHan() && ! TrangThai::is($this->trang_thai, 'tu choi')) {
            return 'Qua han';
        }

        return (string) $this->trang_thai;
    }

    /** Tổng tiền cần nộp (tự cộng lại nếu cột tong_tien chưa được điền). */
    public function soTienPhaiNop(): float
    {
        $tong = (float) $this->tong_tien;

        return $tong > 0 ? $tong : (float) $this->tien_dien + (float) $this->tien_nuoc + (float) $this->tien_phong;
    }
}

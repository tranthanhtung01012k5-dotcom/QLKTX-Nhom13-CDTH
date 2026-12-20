<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class SinhVien extends Model
{
    use SoftDeletes;

    protected $table = 'sinh_vien';

    protected $fillable = [
        'ma_sinh_vien',
        'lop',
        'ngay_sinh',
        'khoa_hoc',
        'so_cccd',
        'ho_va_ten',
        'so_dien_thoai',
        'dia_chi',
        'email',
        'ma_phong',
        'phong_id',
    ];

    protected function casts(): array
    {
        return [
            'ngay_sinh' => 'date',
            'ngay_vao_phong' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    /**
     * Resolve a student by exact student code or exact name.
     *
     * @return array{id: int|null, ambiguous: bool}
     */
    public static function resolveForLookup(string $keyword, ?int $selectedId = null): array
    {
        $trimmedKeyword = trim($keyword);
        if ($trimmedKeyword === '') {
            return ['id' => null, 'ambiguous' => false];
        }

        $normalizedKeyword = Str::lower($trimmedKeyword);

        if ($selectedId !== null && $selectedId > 0) {
            $selectedStudent = static::query()
                ->select(['id', 'ma_sinh_vien', 'ho_va_ten'])
                ->find($selectedId);

            if ($selectedStudent && (
                Str::lower((string) $selectedStudent->ma_sinh_vien) === $normalizedKeyword
                || Str::lower((string) $selectedStudent->ho_va_ten) === $normalizedKeyword
            )) {
                return ['id' => (int) $selectedStudent->id, 'ambiguous' => false];
            }
        }

        $studentIdByCode = static::query()
            ->whereRaw('LOWER(ma_sinh_vien) = ?', [$normalizedKeyword])
            ->value('id');

        if ($studentIdByCode !== null) {
            return ['id' => (int) $studentIdByCode, 'ambiguous' => false];
        }

        $studentIdsByName = static::query()
            ->whereRaw('LOWER(ho_va_ten) = ?', [$normalizedKeyword])
            ->limit(2)
            ->pluck('id');

        if ($studentIdsByName->count() === 1) {
            return ['id' => (int) $studentIdsByName->first(), 'ambiguous' => false];
        }

        return [
            'id' => null,
            'ambiguous' => $studentIdsByName->count() > 1,
        ];
    }

    public function phong(): BelongsTo
    {
        return $this->belongsTo(Phong::class, 'phong_id', 'id');
    }

    /** Tài khoản đăng nhập của sinh viên (vai_tro = 2, nguoi_dung_id = sinh_vien.id). */
    public function taiKhoan(): HasOne
    {
        return $this->hasOne(TaiKhoan::class, 'nguoi_dung_id', 'id')->where('vai_tro', 2);
    }

    public function hopDongs(): HasMany
    {
        return $this->hasMany(HopDong::class, 'sinh_vien_id', 'id');
    }

    public function donDangKys(): HasMany
    {
        return $this->hasMany(DonDangKy::class, 'sinh_vien_id', 'id');
    }

    public function yeuCauRois(): HasMany
    {
        return $this->hasMany(YeuCauRoiKtx::class, 'sinh_vien_id', 'id');
    }

    public function hoaDons(): HasMany
    {
        return $this->hasMany(HoaDon::class, 'sinh_vien_id', 'id');
    }

    public function suCos(): HasMany
    {
        return $this->hasMany(SuCo::class, 'sinh_vien_id', 'id');
    }

    public function kyLuats(): HasMany
    {
        return $this->hasMany(ViPhamKiLuat::class, 'sinh_vien_id', 'id');
    }

    public function yeuCauGiaHans(): HasMany
    {
        return $this->hasMany(YeuCauGiaHan::class, 'sinh_vien_id');
    }

    public function yeuCauChuyenPhongs(): HasMany
    {
        return $this->hasMany(YeuCauChuyenPhong::class, 'sinh_vien_id');
    }

    public function thanhToanKyLuats(): HasMany
    {
        return $this->hasMany(ThanhToanKyLuat::class, 'sinh_vien_id');
    }

    public function thanhToanHoaDons(): HasMany
    {
        return $this->hasMany(ThanhToanHoaDon::class, 'sinh_vien_id');
    }
}

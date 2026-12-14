<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class SinhVien extends Model
{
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

    /**
     * Tìm ID sinh viên theo mã số hoặc họ tên chính xác (ưu tiên ID đã chọn từ danh sách gợi ý).
     *
     * @return array{id: int|null, ambiguous: bool}
     */
    public static function resolveForLookup(string $keyword, ?int $selectedId = null): array
    {
        $trimmed = trim($keyword);
        if ($trimmed === '') {
            return ['id' => null, 'ambiguous' => false];
        }

        $lower = Str::lower($trimmed);

        if ($selectedId !== null && $selectedId > 0) {
            $selected = static::query()->select(['id', 'ma_sinh_vien', 'ho_va_ten'])->find($selectedId);
            if ($selected && (
                Str::lower((string) $selected->ma_sinh_vien) === $lower
                || Str::lower((string) $selected->ho_va_ten) === $lower
            )) {
                return ['id' => (int) $selected->id, 'ambiguous' => false];
            }
        }

        $byCode = static::query()
            ->whereRaw('LOWER(ma_sinh_vien) = ?', [$lower])
            ->value('id');

        if ($byCode !== null) {
            return ['id' => (int) $byCode, 'ambiguous' => false];
        }

        $byExactName = static::query()
            ->whereRaw('LOWER(ho_va_ten) = ?', [$lower])
            ->limit(2)
            ->pluck('id');

        if ($byExactName->count() === 1) {
            return ['id' => (int) $byExactName->first(), 'ambiguous' => false];
        }

        return [
            'id' => null,
            'ambiguous' => $byExactName->count() > 1,
        ];
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Phong extends Model
{
    protected $table = 'phong';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'gia_phong' => 'float',
            'suc_chua' => 'integer',
            'so_nguoi_hien_tai' => 'integer',
        ];
    }

    public function tang(): BelongsTo
    {
        return $this->belongsTo(Tang::class, 'tang_id', 'id');
    }

    public function loaiPhong(): BelongsTo
    {
        return $this->belongsTo(LoaiPhong::class, 'loai_phong_id', 'id');
    }

    public function truongPhong(): BelongsTo
    {
        return $this->belongsTo(SinhVien::class, 'truong_phong_id', 'id');
    }

    public function assignResident(SinhVien $student): void
    {
        $alreadyInRoom = (int) $student->phong_id === (int) $this->id;
        $occupantsBeforeAssignment = $this->sinhViens()->count();
        $student->forceFill([
            'phong_id' => $this->id,
            'ma_phong' => $this->ma_phong,
            'ngay_vao_phong' => $alreadyInRoom ? ($student->ngay_vao_phong ?? now()) : now(),
        ])->save();

        $leaderIsResident = $this->truong_phong_id !== null
            && $this->sinhViens()->whereKey($this->truong_phong_id)->exists();

        if (! $leaderIsResident) {
            $nextLeaderId = $this->sinhViens()
                ->orderBy('ngay_vao_phong')
                ->orderBy('id')
                ->value('id');

            $this->forceFill(['truong_phong_id' => $occupantsBeforeAssignment === 0 ? $student->id : $nextLeaderId])->save();
        }

        $this->syncOccupancy();
    }

    public function releaseResident(SinhVien $student): void
    {
        if ((int) $student->phong_id !== (int) $this->id) {
            return;
        }

        $isLeader = (int) $this->truong_phong_id === (int) $student->id;
        $nextLeaderId = $isLeader
            ? $this->sinhViens()
                ->whereKeyNot($student->id)
                ->orderBy('ngay_vao_phong')
                ->orderBy('id')
                ->value('id')
            : $this->truong_phong_id;

        $student->forceFill([
            'phong_id' => null,
            'ma_phong' => null,
            'ngay_vao_phong' => null,
        ])->save();

        $this->forceFill(['truong_phong_id' => $nextLeaderId])->save();
        $this->syncOccupancy();
    }

    public function syncOccupancy(): void
    {
        $occupants = $this->sinhViens()->count();
        $capacity = max(1, (int) $this->suc_chua);
        $unavailableStatuses = ['Bao tri', 'Khoa', 'Dong cua', 'Ngung hoat dong'];
        $status = in_array($this->trang_thai, $unavailableStatuses, true)
            ? $this->trang_thai
            : ($occupants === 0 ? 'Trong' : ($occupants >= $capacity ? 'Day' : 'Dang o'));
        $leaderId = $occupants > 0 ? $this->truong_phong_id : null;

        if ($occupants > 0 && ($leaderId === null || ! $this->sinhViens()->whereKey($leaderId)->exists())) {
            $leaderId = $this->sinhViens()->orderBy('ngay_vao_phong')->orderBy('id')->value('id');
        }

        $this->forceFill([
            'so_nguoi_hien_tai' => $occupants,
            'trang_thai' => $status,
            'truong_phong_id' => $leaderId,
        ])->save();
    }

    public function sinhViens(): HasMany
    {
        return $this->hasMany(SinhVien::class, 'phong_id', 'id');
    }
}

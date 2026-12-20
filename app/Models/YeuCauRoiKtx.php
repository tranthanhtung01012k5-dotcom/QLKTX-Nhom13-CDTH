<?php

namespace App\Models;

use App\Support\TrangThai;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class YeuCauRoiKtx extends Model
{
    protected $table = 'yeu_cau_roi_ktx';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'ngay_gui_yeu_cau_roi' => 'date',
        ];
    }

    public function sinhVien(): BelongsTo
    {
        return $this->belongsTo(SinhVien::class, 'sinh_vien_id', 'id')->withTrashed();
    }

    public function nguoiXacNhan(): BelongsTo
    {
        return $this->belongsTo(QuanLy::class, 'nguoi_xac_nhan_id', 'id');
    }

    public function choXuLy(): bool
    {
        return TrangThai::is($this->trang_thai, 'cho xu ly');
    }
}

<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

trait CreatesKtxSchema
{
    protected function createKtxSchema(): void
    {
        $tables = [
            'thong_bao_da_doc',
            'thong_bao',
            'thanh_toan_ky_luat',
            'ky_luat',
            'lich_su_su_co',
            'hinh_anh_su_co',
            'su_co',
            'thanh_toan_hoa_don',
            'hoa_don',
            'gia_tien',
            'chi_so_dien_nuoc',
            'yeu_cau_gia_han',
            'yeu_cau_chuyen_phong',
            'yeu_cau_roi_ktx',
            'hop_dong',
            'don_dang_ky',
            'dot_dang_ky',
            'tai_san',
            'tai_khoan_quyen',
            'notifications',
            'tai_khoan',
            'sinh_vien',
            'quan_ly',
            'phong',
            'loai_phong',
            'tang',
            'toa_nha',
        ];

        foreach ($tables as $table) {
            Schema::dropIfExists($table);
        }

        Schema::create('toa_nha', function (Blueprint $table): void {
            $table->id();
            $table->string('ma_toa', 50)->unique();
            $table->string('ten_toa', 100);
            $table->integer('so_tang')->default(1);
            $table->string('trang_thai', 50)->default('Dang hoat dong');
            $table->timestamps();
        });

        Schema::create('tang', function (Blueprint $table): void {
            $table->id();
            $table->string('ma_tang', 50)->unique();
            $table->string('ten_tang', 100);
            $table->string('trang_thai', 50)->default('Dang hoat dong');
            $table->unsignedBigInteger('toa_nha_id')->nullable();
            $table->timestamps();
        });

        Schema::create('loai_phong', function (Blueprint $table): void {
            $table->id();
            $table->string('ma_loai_phong', 50)->unique();
            $table->string('ten_loai_phong', 100);
            $table->timestamps();
        });

        Schema::create('phong', function (Blueprint $table): void {
            $table->id();
            $table->string('ma_phong', 50)->unique();
            $table->string('ten_phong', 100);
            $table->string('loai_phong', 50)->nullable();
            $table->text('mo_ta')->nullable();
            $table->integer('suc_chua')->default(4);
            $table->integer('so_nguoi_hien_tai')->default(0);
            $table->decimal('gia_phong', 12, 2)->default(0);
            $table->string('trang_thai', 50)->default('Trong');
            $table->unsignedBigInteger('truong_phong_id')->nullable();
            $table->unsignedBigInteger('tang_id')->nullable();
            $table->unsignedBigInteger('loai_phong_id')->nullable();
            $table->timestamps();
        });

        Schema::create('quan_ly', function (Blueprint $table): void {
            $table->id();
            $table->string('ma_quan_ly', 50)->unique();
            $table->string('phong_ban', 100)->nullable();
            $table->string('chuc_vu', 100)->nullable();
            $table->string('so_cccd', 20)->nullable()->unique();
            $table->string('so_dien_thoai', 20)->nullable();
            $table->string('ho_ten', 120);
            $table->string('vai_tro', 50)->nullable();
            $table->string('email', 120)->nullable();
            $table->timestamps();
        });

        Schema::create('sinh_vien', function (Blueprint $table): void {
            $table->id();
            $table->string('ma_sinh_vien', 50)->unique();
            $table->string('lop', 50)->nullable();
            $table->date('ngay_sinh')->nullable();
            $table->string('khoa_hoc', 50)->nullable();
            $table->string('so_cccd', 20)->nullable()->unique();
            $table->string('ho_va_ten', 120);
            $table->string('so_dien_thoai', 20)->nullable();
            $table->string('dia_chi', 255)->nullable();
            $table->string('email', 120)->nullable();
            $table->string('ma_phong', 50)->nullable();
            $table->unsignedBigInteger('phong_id')->nullable();
            $table->dateTime('ngay_vao_phong')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('tai_khoan', function (Blueprint $table): void {
            $table->id();
            $table->string('ma_tai_khoan', 50)->nullable()->unique();
            $table->string('ten_dang_nhap', 100)->unique();
            $table->string('mat_khau', 255);
            $table->unsignedBigInteger('nguoi_dung_id')->nullable();
            $table->unsignedTinyInteger('vai_tro')->default(2);
            $table->unsignedTinyInteger('trang_thai')->default(1);
            $table->rememberToken();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('tai_khoan_quyen', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('tai_khoan_id');
            $table->string('ma_quyen', 100);
            $table->boolean('duoc_phep')->default(true);
            $table->timestamps();
            $table->unique(['tai_khoan_id', 'ma_quyen']);
        });

        Schema::create('notifications', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->string('type');
            $table->morphs('notifiable');
            $table->text('data');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });

        Schema::create('tai_san', function (Blueprint $table): void {
            $table->id();
            $table->string('ma_tai_san', 50)->unique();
            $table->string('ten_tai_san', 150);
            $table->string('loai_tai_san', 100);
            $table->string('trang_thai', 50)->default('Dang su dung');
            $table->date('ngay_mua')->nullable();
            $table->text('ghi_chu')->nullable();
            $table->unsignedBigInteger('phong_id')->nullable();
            $table->timestamps();
        });

        Schema::create('dot_dang_ky', function (Blueprint $table): void {
            $table->id();
            $table->string('ma_dot', 50)->unique();
            $table->string('ten_dot', 150);
            $table->date('ngay_bat_dau')->nullable();
            $table->date('ngay_ket_thuc')->nullable();
            $table->integer('chi_tieu')->default(0);
            $table->string('trang_thai', 50)->default('Mo');
            $table->timestamps();
        });

        Schema::create('don_dang_ky', function (Blueprint $table): void {
            $table->id();
            $table->string('ma_don', 50)->unique();
            $table->dateTime('ngay_nop')->nullable();
            $table->unsignedBigInteger('loai_phong_id')->nullable();
            $table->string('trang_thai_duyet', 50)->default('Cho duyet');
            $table->text('ly_do_tu_choi')->nullable();
            $table->text('ghi_chu')->nullable();
            $table->unsignedBigInteger('toa_nha_uu_tien_id')->nullable();
            $table->unsignedBigInteger('sinh_vien_id')->nullable();
            $table->unsignedBigInteger('dot_dang_ky_id')->nullable();
            $table->unsignedBigInteger('phong_id')->nullable();
            $table->unsignedBigInteger('quan_ly_id')->nullable();
            $table->timestamps();
        });

        Schema::create('hop_dong', function (Blueprint $table): void {
            $table->id();
            $table->string('ma_hop_dong', 50)->unique();
            $table->date('ngay_ky')->nullable();
            $table->date('ngay_bat_dau');
            $table->date('ngay_ket_thuc');
            $table->date('ngay_thanh_ly')->nullable();
            $table->decimal('tien_coc', 12, 2)->default(0);
            $table->decimal('gia_phong', 12, 2)->default(0);
            $table->string('trang_thai', 50)->default('Cho ky');
            $table->string('file_hop_dong', 255)->nullable();
            $table->text('ghi_chu')->nullable();
            $table->unsignedBigInteger('sinh_vien_id')->nullable();
            $table->unsignedBigInteger('phong_id')->nullable();
            $table->unsignedBigInteger('quan_ly_id')->nullable();
            $table->unsignedBigInteger('don_dang_ky_id')->nullable()->unique();
            $table->timestamps();
        });

        Schema::create('yeu_cau_roi_ktx', function (Blueprint $table): void {
            $table->id();
            $table->string('ma_yeu_cau', 50)->unique();
            $table->date('ngay_gui_yeu_cau_roi')->nullable();
            $table->text('ly_do')->nullable();
            $table->text('ly_do_tu_choi')->nullable();
            $table->string('trang_thai', 50)->default('Cho xu ly');
            $table->unsignedBigInteger('nguoi_tao_id')->nullable();
            $table->unsignedBigInteger('nguoi_xac_nhan_id')->nullable();
            $table->unsignedBigInteger('sinh_vien_id')->nullable();
            $table->timestamps();
        });

        Schema::create('yeu_cau_chuyen_phong', function (Blueprint $table): void {
            $table->id();
            $table->string('ma_yeu_cau', 50)->unique();
            $table->unsignedBigInteger('sinh_vien_id');
            $table->unsignedBigInteger('phong_cu_id')->nullable();
            $table->unsignedBigInteger('phong_moi_id');
            $table->text('ly_do');
            $table->string('trang_thai', 50)->default('Cho xu ly');
            $table->text('ly_do_tu_choi')->nullable();
            $table->unsignedBigInteger('quan_ly_id')->nullable();
            $table->timestamps();
        });

        Schema::create('yeu_cau_gia_han', function (Blueprint $table): void {
            $table->id();
            $table->string('ma_yeu_cau', 50)->unique();
            $table->unsignedBigInteger('hop_dong_id');
            $table->unsignedBigInteger('sinh_vien_id');
            $table->date('ngay_ket_thuc_de_xuat');
            $table->text('ly_do');
            $table->string('trang_thai', 50)->default('Cho xu ly');
            $table->text('ly_do_tu_choi')->nullable();
            $table->unsignedBigInteger('quan_ly_id')->nullable();
            $table->timestamps();
        });

        Schema::create('chi_so_dien_nuoc', function (Blueprint $table): void {
            $table->id();
            $table->string('ma_chi_so', 50)->unique();
            $table->dateTime('ngay_ghi')->nullable();
            $table->integer('chi_so_dien_cu')->default(0);
            $table->integer('chi_so_dien_moi')->default(0);
            $table->integer('chi_so_nuoc_cu')->default(0);
            $table->integer('chi_so_nuoc_moi')->default(0);
            $table->string('ma_phong', 50)->nullable();
            $table->string('nguoi_cap_nhat', 100)->nullable();
            $table->unsignedBigInteger('phong_id')->nullable();
            $table->timestamps();
        });

        Schema::create('gia_tien', function (Blueprint $table): void {
            $table->id();
            $table->string('ma_loai_tien', 50)->unique();
            $table->string('ten_loai_tien', 100);
            $table->decimal('don_gia', 12, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('hoa_don', function (Blueprint $table): void {
            $table->id();
            $table->string('ma_hoa_don', 50)->unique();
            $table->string('loai_hoa_don', 50)->nullable();
            $table->string('ky_thanh_toan', 50)->nullable();
            $table->decimal('tien_dien', 12, 2)->default(0);
            $table->decimal('tien_nuoc', 12, 2)->default(0);
            $table->decimal('tien_phong', 12, 2)->default(0);
            $table->decimal('tong_tien', 12, 2)->default(0);
            $table->date('ngay_phat_hanh')->nullable();
            $table->date('han_thanh_toan')->nullable();
            $table->string('trang_thai', 50)->default('Chua thanh toan');
            $table->text('ghi_chu_xac_nhan')->nullable();
            $table->string('ma_giao_dich', 100)->nullable();
            $table->decimal('so_tien', 12, 2)->nullable();
            $table->string('phuong_thuc', 50)->nullable();
            $table->dateTime('ngay_thanh_toan')->nullable();
            $table->string('anh_chung_tu', 255)->nullable();
            $table->unsignedBigInteger('sinh_vien_id')->nullable();
            $table->unsignedBigInteger('phong_id')->nullable();
            $table->timestamps();
        });

        Schema::create('thanh_toan_hoa_don', function (Blueprint $table): void {
            $table->id();
            $table->string('ma_thanh_toan', 50)->unique();
            $table->unsignedBigInteger('hoa_don_id');
            $table->unsignedBigInteger('sinh_vien_id');
            $table->decimal('so_tien', 12, 2);
            $table->string('phuong_thuc', 50);
            $table->string('ma_giao_dich', 100)->nullable();
            $table->string('chung_tu', 255)->nullable();
            $table->string('trang_thai', 50)->default('Cho xac nhan');
            $table->unsignedBigInteger('quan_ly_id')->nullable();
            $table->text('ghi_chu_xac_nhan')->nullable();
            $table->timestamp('ngay_nop')->nullable();
            $table->timestamp('ngay_xac_nhan')->nullable();
            $table->timestamps();
        });

        Schema::create('su_co', function (Blueprint $table): void {
            $table->id();
            $table->string('ma_su_co', 50)->unique();
            $table->string('loai_su_co', 100);
            $table->string('vi_tri', 150)->nullable();
            $table->text('mo_ta')->nullable();
            $table->string('muc_do_uu_tien', 50)->nullable();
            $table->string('anh_minh_hoa', 255)->nullable();
            $table->text('ghi_chu_xu_ly')->nullable();
            $table->dateTime('ngay_bao_cao')->nullable();
            $table->dateTime('ngay_hoan_thanh')->nullable();
            $table->string('trang_thai', 50)->default('Chua xu ly');
            $table->unsignedBigInteger('phong_id')->nullable();
            $table->unsignedBigInteger('sinh_vien_id')->nullable();
            $table->unsignedBigInteger('quan_ly_id')->nullable();
            $table->timestamps();
        });

        Schema::create('hinh_anh_su_co', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('su_co_id');
            $table->string('duong_dan', 255);
            $table->timestamps();
        });

        Schema::create('lich_su_su_co', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('su_co_id');
            $table->unsignedBigInteger('quan_ly_id')->nullable();
            $table->string('trang_thai_cu', 50)->nullable();
            $table->string('trang_thai_moi', 50)->nullable();
            $table->text('ghi_chu')->nullable();
            $table->timestamps();
        });

        Schema::create('ky_luat', function (Blueprint $table): void {
            $table->id();
            $table->string('ma_vi_pham', 50)->unique();
            $table->string('ten_vi_pham', 150);
            $table->date('ngay_vi_pham')->nullable();
            $table->string('hinh_thuc_xu_ly', 150)->nullable();
            $table->decimal('muc_phat', 12, 2)->default(0);
            $table->string('minh_chung', 255)->nullable();
            $table->string('trang_thai', 50)->default('Da ghi nhan');
            $table->text('ly_do_huy')->nullable();
            $table->unsignedBigInteger('sinh_vien_id')->nullable();
            $table->unsignedBigInteger('quan_ly_id')->nullable();
            $table->timestamps();
        });

        Schema::create('thanh_toan_ky_luat', function (Blueprint $table): void {
            $table->id();
            $table->string('ma_thanh_toan', 50)->unique();
            $table->unsignedBigInteger('ky_luat_id');
            $table->unsignedBigInteger('sinh_vien_id');
            $table->decimal('so_tien', 12, 2);
            $table->string('phuong_thuc', 50);
            $table->string('ma_giao_dich', 100)->nullable();
            $table->string('chung_tu', 255)->nullable();
            $table->string('trang_thai', 50)->default('Cho xac nhan');
            $table->unsignedBigInteger('quan_ly_id')->nullable();
            $table->text('ghi_chu_xac_nhan')->nullable();
            $table->timestamp('ngay_nop')->nullable();
            $table->timestamp('ngay_xac_nhan')->nullable();
            $table->timestamps();
        });

        Schema::create('thong_bao', function (Blueprint $table): void {
            $table->id();
            $table->string('ma_thong_bao', 50)->unique();
            $table->string('tieu_de', 200);
            $table->text('noi_dung');
            $table->string('doi_tuong_nhan', 100)->nullable();
            $table->unsignedBigInteger('toa_nha_id')->nullable();
            $table->unsignedBigInteger('phong_id')->nullable();
            $table->unsignedBigInteger('sinh_vien_id')->nullable();
            $table->dateTime('ngay_tao')->nullable();
            $table->string('trang_thai', 50)->default('Hien thi');
            $table->unsignedBigInteger('quan_ly_id')->nullable();
            $table->timestamps();
        });

        Schema::create('thong_bao_da_doc', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('thong_bao_id');
            $table->unsignedBigInteger('sinh_vien_id');
            $table->timestamp('da_doc_luc')->nullable();
            $table->timestamps();
        });
    }
}

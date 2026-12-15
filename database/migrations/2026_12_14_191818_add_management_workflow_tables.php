<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('thong_bao') && ! Schema::hasColumn('thong_bao', 'phong_id')) {
            Schema::table('thong_bao', function (Blueprint $table): void {
                $table->integer('phong_id')->nullable()->after('toa_nha_id');
                $table->foreign('phong_id', 'thong_bao_phong_id_foreign')->references('id')->on('phong')->nullOnDelete();
            });
        }

        if (Schema::hasTable('ky_luat') && ! Schema::hasColumn('ky_luat', 'ly_do_huy')) {
            Schema::table('ky_luat', function (Blueprint $table): void {
                $table->text('ly_do_huy')->nullable();
            });
        }

        if (! Schema::hasTable('tai_san')) {
            Schema::create('tai_san', function (Blueprint $table): void {
                $table->increments('id');
                $table->string('ma_tai_san', 50)->unique();
                $table->string('ten_tai_san', 150);
                $table->string('loai_tai_san', 100);
                $table->string('trang_thai', 50)->default('Dang su dung');
                $table->date('ngay_mua')->nullable();
                $table->text('ghi_chu')->nullable();
                $table->integer('phong_id')->nullable();
                $table->foreign('phong_id')->references('id')->on('phong')->nullOnDelete();
                $table->timestamps();
                $table->index(['phong_id', 'trang_thai']);
            });
        }

        if (! Schema::hasTable('tai_khoan_quyen')) {
            Schema::create('tai_khoan_quyen', function (Blueprint $table): void {
                $table->increments('id');
                $table->integer('tai_khoan_id');
                $table->string('ma_quyen', 100);
                $table->boolean('duoc_phep')->default(true);
                $table->timestamps();
                $table->foreign('tai_khoan_id')->references('id')->on('tai_khoan')->cascadeOnDelete();
                $table->unique(['tai_khoan_id', 'ma_quyen']);
            });
        }

        if (! Schema::hasTable('lich_su_su_co')) {
            Schema::create('lich_su_su_co', function (Blueprint $table): void {
                $table->increments('id');
                $table->integer('su_co_id');
                $table->integer('quan_ly_id')->nullable();
                $table->foreign('su_co_id')->references('id')->on('su_co')->cascadeOnDelete();
                $table->foreign('quan_ly_id')->references('id')->on('quan_ly')->nullOnDelete();
                $table->string('trang_thai_cu', 50)->nullable();
                $table->string('trang_thai_moi', 50)->nullable();
                $table->text('ghi_chu')->nullable();
                $table->timestamps();
                $table->index(['su_co_id', 'created_at']);
            });
        }

        if (! Schema::hasTable('thanh_toan_ky_luat')) {
            Schema::create('thanh_toan_ky_luat', function (Blueprint $table): void {
                $table->increments('id');
                $table->string('ma_thanh_toan', 50)->unique();
                $table->integer('ky_luat_id');
                $table->integer('sinh_vien_id');
                $table->foreign('ky_luat_id')->references('id')->on('ky_luat')->cascadeOnDelete();
                $table->foreign('sinh_vien_id')->references('id')->on('sinh_vien')->cascadeOnDelete();
                $table->decimal('so_tien', 12, 2);
                $table->string('phuong_thuc', 50);
                $table->string('ma_giao_dich', 100)->nullable();
                $table->string('chung_tu', 255)->nullable();
                $table->string('trang_thai', 50)->default('Cho xac nhan');
                $table->integer('quan_ly_id')->nullable();
                $table->foreign('quan_ly_id')->references('id')->on('quan_ly')->nullOnDelete();
                $table->text('ghi_chu_xac_nhan')->nullable();
                $table->timestamp('ngay_nop')->nullable();
                $table->timestamp('ngay_xac_nhan')->nullable();
                $table->timestamps();
                $table->index(['sinh_vien_id', 'trang_thai']);
                $table->index(['ky_luat_id', 'trang_thai']);
            });
        }

        if (! Schema::hasTable('thanh_toan_hoa_don')) {
            Schema::create('thanh_toan_hoa_don', function (Blueprint $table): void {
                $table->increments('id');
                $table->string('ma_thanh_toan', 50)->unique();
                $table->integer('hoa_don_id');
                $table->integer('sinh_vien_id');
                $table->decimal('so_tien', 12, 2);
                $table->string('phuong_thuc', 50);
                $table->string('ma_giao_dich', 100)->nullable();
                $table->string('chung_tu', 255)->nullable();
                $table->string('trang_thai', 50)->default('Cho xac nhan');
                $table->integer('quan_ly_id')->nullable();
                $table->text('ghi_chu_xac_nhan')->nullable();
                $table->timestamp('ngay_nop')->nullable();
                $table->timestamp('ngay_xac_nhan')->nullable();
                $table->timestamps();
                $table->foreign('hoa_don_id')->references('id')->on('hoa_don')->cascadeOnDelete();
                $table->foreign('sinh_vien_id')->references('id')->on('sinh_vien')->cascadeOnDelete();
                $table->foreign('quan_ly_id')->references('id')->on('quan_ly')->nullOnDelete();
                $table->index(['hoa_don_id', 'created_at']);
                $table->index(['sinh_vien_id', 'trang_thai']);
            });
        }

        if (! Schema::hasTable('yeu_cau_chuyen_phong')) {
            Schema::create('yeu_cau_chuyen_phong', function (Blueprint $table): void {
                $table->increments('id');
                $table->string('ma_yeu_cau', 50)->unique();
                $table->integer('sinh_vien_id');
                $table->integer('phong_cu_id')->nullable();
                $table->integer('phong_moi_id');
                $table->foreign('sinh_vien_id')->references('id')->on('sinh_vien')->cascadeOnDelete();
                $table->foreign('phong_cu_id')->references('id')->on('phong')->nullOnDelete();
                $table->foreign('phong_moi_id')->references('id')->on('phong')->restrictOnDelete();
                $table->text('ly_do');
                $table->string('trang_thai', 50)->default('Cho xu ly');
                $table->text('ly_do_tu_choi')->nullable();
                $table->integer('quan_ly_id')->nullable();
                $table->foreign('quan_ly_id')->references('id')->on('quan_ly')->nullOnDelete();
                $table->timestamps();
                $table->index(['sinh_vien_id', 'trang_thai']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('yeu_cau_chuyen_phong');
        Schema::dropIfExists('tai_khoan_quyen');
        Schema::dropIfExists('thanh_toan_ky_luat');
        Schema::dropIfExists('thanh_toan_hoa_don');
        Schema::dropIfExists('lich_su_su_co');
        Schema::dropIfExists('tai_san');

        if (Schema::hasTable('thong_bao') && Schema::hasColumn('thong_bao', 'phong_id')) {
            Schema::table('thong_bao', function (Blueprint $table): void {
                $table->dropForeign('thong_bao_phong_id_foreign');
                $table->dropColumn('phong_id');
            });
        }

        if (Schema::hasTable('ky_luat') && Schema::hasColumn('ky_luat', 'ly_do_huy')) {
            Schema::table('ky_luat', function (Blueprint $table): void {
                $table->dropColumn('ly_do_huy');
            });
        }
    }
};

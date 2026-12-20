<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('su_co') || ! Schema::hasTable('don_dang_ky') || ! Schema::hasTable('toa_nha')) {
            throw new RuntimeException('Import QLKTX_mysql.sql before running student portal migrations.');
        }

        if (! Schema::hasColumn('su_co', 'trang_thai')) {
            Schema::table('su_co', function (Blueprint $table): void {
                $table->string('trang_thai', 50)->default('Chua xu ly');
            });
        }

        if (! Schema::hasColumn('don_dang_ky', 'ghi_chu')) {
            Schema::table('don_dang_ky', function (Blueprint $table): void {
                $table->text('ghi_chu')->nullable();
            });
        }

        if (! Schema::hasColumn('don_dang_ky', 'toa_nha_uu_tien_id')) {
            Schema::table('don_dang_ky', function (Blueprint $table): void {
                $table->integer('toa_nha_uu_tien_id')->nullable();
                $table->foreign('toa_nha_uu_tien_id')
                    ->references('id')
                    ->on('toa_nha')
                    ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('don_dang_ky', 'toa_nha_uu_tien_id')) {
            Schema::table('don_dang_ky', function (Blueprint $table): void {
                $table->dropForeign(['toa_nha_uu_tien_id']);
                $table->dropColumn('toa_nha_uu_tien_id');
            });
        }

        if (Schema::hasColumn('don_dang_ky', 'ghi_chu')) {
            Schema::table('don_dang_ky', function (Blueprint $table): void {
                $table->dropColumn('ghi_chu');
            });
        }

    }
};

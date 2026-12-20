<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('thong_bao') || ! Schema::hasTable('sinh_vien')) {
            throw new RuntimeException('Import QLKTX_mysql.sql before adding individual student notices.');
        }

        if (! Schema::hasColumn('thong_bao', 'sinh_vien_id')) {
            Schema::table('thong_bao', function (Blueprint $table): void {
                $table->integer('sinh_vien_id')->nullable()->after('doi_tuong_nhan');
                $table->foreign('sinh_vien_id', 'thong_bao_sinh_vien_id_foreign')
                    ->references('id')
                    ->on('sinh_vien')
                    ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('thong_bao', 'sinh_vien_id')) {
            Schema::table('thong_bao', function (Blueprint $table): void {
                $table->dropForeign('thong_bao_sinh_vien_id_foreign');
                $table->dropColumn('sinh_vien_id');
            });
        }
    }
};

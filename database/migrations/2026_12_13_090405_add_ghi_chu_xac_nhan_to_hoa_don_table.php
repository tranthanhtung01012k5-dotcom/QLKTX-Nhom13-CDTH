<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('hoa_don')) {
            throw new RuntimeException('Import QLKTX_mysql.sql before running invoice review migrations.');
        }

        if (! Schema::hasColumn('hoa_don', 'ghi_chu_xac_nhan')) {
            Schema::table('hoa_don', function (Blueprint $table): void {
                $table->text('ghi_chu_xac_nhan')->nullable()->after('trang_thai');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('hoa_don', 'ghi_chu_xac_nhan')) {
            Schema::table('hoa_don', function (Blueprint $table): void {
                $table->dropColumn('ghi_chu_xac_nhan');
            });
        }
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('sinh_vien')) {
            return;
        }

        Schema::table('sinh_vien', function (Blueprint $table): void {
            if (! Schema::hasColumn('sinh_vien', 'ngay_vao_phong')) {
                $table->dateTime('ngay_vao_phong')->nullable();
            }

            if (! Schema::hasColumn('sinh_vien', 'deleted_at')) {
                $table->softDeletes();
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('sinh_vien')) {
            return;
        }

        Schema::table('sinh_vien', function (Blueprint $table): void {
            if (Schema::hasColumn('sinh_vien', 'ngay_vao_phong')) {
                $table->dropColumn('ngay_vao_phong');
            }

            if (Schema::hasColumn('sinh_vien', 'deleted_at')) {
                $table->dropSoftDeletes();
            }
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('yeu_cau_roi_ktx') || Schema::hasColumn('yeu_cau_roi_ktx', 'ly_do_tu_choi')) {
            return;
        }

        Schema::table('yeu_cau_roi_ktx', function (Blueprint $table): void {
            $table->text('ly_do_tu_choi')->nullable();
        });
    }

    public function down(): void
    {
        if (Schema::hasTable('yeu_cau_roi_ktx') && Schema::hasColumn('yeu_cau_roi_ktx', 'ly_do_tu_choi')) {
            Schema::table('yeu_cau_roi_ktx', function (Blueprint $table): void {
                $table->dropColumn('ly_do_tu_choi');
            });
        }
    }
};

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
        if (! Schema::hasTable('thong_bao') || ! Schema::hasTable('toa_nha') || Schema::hasColumn('thong_bao', 'toa_nha_id')) {
            return;
        }

        Schema::table('thong_bao', function (Blueprint $table): void {
            $table->integer('toa_nha_id')->nullable();
            $table->foreign('toa_nha_id', 'thong_bao_toa_nha_id_foreign')
                ->references('id')
                ->on('toa_nha')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('thong_bao') || ! Schema::hasColumn('thong_bao', 'toa_nha_id')) {
            return;
        }

        Schema::table('thong_bao', function (Blueprint $table): void {
            $table->dropForeign('thong_bao_toa_nha_id_foreign');
            $table->dropColumn('toa_nha_id');
        });
    }
};

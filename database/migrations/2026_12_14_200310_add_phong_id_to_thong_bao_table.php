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
        if (! Schema::hasTable('thong_bao') || ! Schema::hasTable('phong') || Schema::hasColumn('thong_bao', 'phong_id')) {
            return;
        }

        Schema::table('thong_bao', function (Blueprint $table): void {
            $table->integer('phong_id')->nullable();
            $table->foreign('phong_id', 'thong_bao_phong_id_foreign')
                ->references('id')
                ->on('phong')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('thong_bao') || ! Schema::hasColumn('thong_bao', 'phong_id')) {
            return;
        }

        Schema::table('thong_bao', function (Blueprint $table): void {
            $table->dropForeign('thong_bao_phong_id_foreign');
            $table->dropColumn('phong_id');
        });
    }
};

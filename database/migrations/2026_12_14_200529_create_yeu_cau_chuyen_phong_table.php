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
        if (Schema::hasTable('yeu_cau_chuyen_phong')) {
            return;
        }

        foreach (['sinh_vien', 'phong', 'quan_ly'] as $requiredTable) {
            if (! Schema::hasTable($requiredTable)) {
                throw new RuntimeException("Import the base schema before creating yeu_cau_chuyen_phong: missing {$requiredTable}.");
            }
        }

        Schema::create('yeu_cau_chuyen_phong', function (Blueprint $table): void {
            $table->increments('id');
            $table->string('ma_yeu_cau', 50)->unique();
            $table->integer('sinh_vien_id');
            $table->integer('phong_cu_id')->nullable();
            $table->integer('phong_moi_id');
            $table->text('ly_do');
            $table->string('trang_thai', 50)->default('Cho xu ly');
            $table->text('ly_do_tu_choi')->nullable();
            $table->integer('quan_ly_id')->nullable();
            $table->timestamps();

            $table->foreign('sinh_vien_id')->references('id')->on('sinh_vien')->cascadeOnDelete();
            $table->foreign('phong_cu_id')->references('id')->on('phong')->nullOnDelete();
            $table->foreign('phong_moi_id')->references('id')->on('phong')->restrictOnDelete();
            $table->foreign('quan_ly_id')->references('id')->on('quan_ly')->nullOnDelete();
            $table->index(['sinh_vien_id', 'trang_thai']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('yeu_cau_chuyen_phong');
    }
};

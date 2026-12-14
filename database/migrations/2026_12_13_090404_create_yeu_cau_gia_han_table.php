<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('hop_dong') || ! Schema::hasTable('sinh_vien')) {
            throw new RuntimeException('Import QLKTX_mysql.sql before running student portal migrations.');
        }

        Schema::create('yeu_cau_gia_han', function (Blueprint $table): void {
            $table->id();
            $table->string('ma_yeu_cau', 50)->unique();
            $table->integer('hop_dong_id');
            $table->integer('sinh_vien_id');
            $table->date('ngay_ket_thuc_de_xuat');
            $table->text('ly_do');
            $table->string('trang_thai', 50)->default('Cho xu ly');
            $table->text('ly_do_tu_choi')->nullable();
            $table->integer('quan_ly_id')->nullable();
            $table->timestamps();
            $table->index(['sinh_vien_id', 'trang_thai']);
            $table->foreign('hop_dong_id')->references('id')->on('hop_dong')->cascadeOnDelete();
            $table->foreign('sinh_vien_id')->references('id')->on('sinh_vien')->cascadeOnDelete();
            $table->foreign('quan_ly_id')->references('id')->on('quan_ly')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('yeu_cau_gia_han');
    }
};

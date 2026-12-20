<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('thong_bao') || ! Schema::hasTable('sinh_vien')) {
            throw new RuntimeException('Import QLKTX_mysql.sql before running student portal migrations.');
        }

        Schema::create('thong_bao_da_doc', function (Blueprint $table): void {
            $table->id();
            $table->integer('thong_bao_id');
            $table->integer('sinh_vien_id');
            $table->dateTime('doc_luc');
            $table->timestamps();
            $table->unique(['thong_bao_id', 'sinh_vien_id']);
            $table->foreign('thong_bao_id')->references('id')->on('thong_bao')->cascadeOnDelete();
            $table->foreign('sinh_vien_id')->references('id')->on('sinh_vien')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('thong_bao_da_doc');
    }
};

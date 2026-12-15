<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('su_co')) {
            throw new RuntimeException('Import QLKTX_mysql.sql before running student portal migrations.');
        }

        Schema::create('hinh_anh_su_co', function (Blueprint $table): void {
            $table->id();
            $table->integer('su_co_id');
            $table->string('duong_dan', 255);
            $table->timestamps();
            $table->foreign('su_co_id')->references('id')->on('su_co')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hinh_anh_su_co');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('phong') && ! Schema::hasColumn('phong', 'mo_ta')) {
            Schema::table('phong', function (Blueprint $table): void {
                $table->text('mo_ta')->nullable()->after('loai_phong');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('phong') && Schema::hasColumn('phong', 'mo_ta')) {
            Schema::table('phong', function (Blueprint $table): void {
                $table->dropColumn('mo_ta');
            });
        }
    }
};

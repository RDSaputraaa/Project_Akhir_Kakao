<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cocoa_locations', function (Blueprint $table) {
            $table->unsignedSmallInteger('tahun')->default(2026)->after('program');
            $table->index('tahun');
        });
    }

    public function down(): void
    {
        Schema::table('cocoa_locations', function (Blueprint $table) {
            $table->dropIndex(['tahun']);
            $table->dropColumn('tahun');
        });
    }
};

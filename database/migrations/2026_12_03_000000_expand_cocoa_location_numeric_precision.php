<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cocoa_locations', function (Blueprint $table) {
            $table->decimal('luas_lahan_ha', 13, 3)->change();
            $table->decimal('hok', 13, 3)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('cocoa_locations', function (Blueprint $table) {
            $table->decimal('luas_lahan_ha', 12, 2)->change();
            $table->unsignedInteger('hok')->nullable()->change();
        });
    }
};

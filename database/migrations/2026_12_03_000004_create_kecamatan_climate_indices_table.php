<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kecamatan_climate_indices', function (Blueprint $table) {
            $table->id();
            $table->string('kode_kabupaten', 20)->index();
            $table->string('kode_kecamatan', 20)->index();
            $table->string('kabupaten');
            $table->string('kecamatan');
            $table->string('periode', 20)->index();
            $table->decimal('ndvi', 8, 4)->nullable();
            $table->decimal('chirps', 10, 2)->nullable();
            $table->string('sumber_data')->nullable();
            $table->timestamps();

            $table->unique(['kode_kecamatan', 'periode']);
            $table->index(['kabupaten', 'periode']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kecamatan_climate_indices');
    }
};

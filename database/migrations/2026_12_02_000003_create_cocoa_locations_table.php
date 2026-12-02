<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cocoa_locations', function (Blueprint $table) {
            $table->id();
            $table->string('program', 20);
            $table->string('kabupaten');
            $table->string('kecamatan');
            $table->string('desa');
            $table->string('nama_poktan');
            $table->decimal('luas_lahan_ha', 12, 2);
            $table->unsignedInteger('jumlah_benih_batang')->nullable();
            $table->string('varietas_benih')->nullable();
            $table->unsignedInteger('hok')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('koordinat_sumber')->nullable();
            $table->text('catatan_koordinat')->nullable();
            $table->boolean('perlu_verifikasi')->default(false);
            $table->string('sumber_dokumen')->nullable();
            $table->string('source_key')->nullable()->unique();
            $table->timestamps();

            $table->index(['kabupaten', 'program']);
            $table->index(['kecamatan', 'desa']);
        });

        Schema::create('cocoa_location_imports', function (Blueprint $table) {
            $table->string('source')->primary();
            $table->timestamp('imported_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cocoa_location_imports');
        Schema::dropIfExists('cocoa_locations');
    }
};

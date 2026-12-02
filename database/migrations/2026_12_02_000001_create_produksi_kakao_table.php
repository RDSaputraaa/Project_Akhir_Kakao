<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produksi_kakao', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kecamatan_id')->constrained('kecamatan')->cascadeOnDelete();
            $table->unsignedSmallInteger('tahun');
            $table->decimal('luas_tanam_ha', 14, 2)->nullable();
            $table->decimal('luas_panen_ha', 14, 2)->nullable();
            $table->decimal('produksi_ton', 14, 2)->nullable();
            $table->string('sumber_data')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->unique(['kecamatan_id', 'tahun']);
            $table->index('tahun');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produksi_kakao');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const SOURCE = 'lokasi-perluasan-kakao-lampung-tengah.geojson';

    private const VERIFIED_LOCATIONS = [
        1, 2, 4, 7, 8, 9, 11, 12, 13, 15, 16, 17, 18, 19, 20, 21, 23, 24, 25, 26,
        29, 30, 31, 32, 35, 37, 38, 40, 42, 44, 45, 49, 50, 54, 57, 58, 60, 62, 63,
    ];

    public function up(): void
    {
        DB::table('cocoa_locations')
            ->whereIn('source_key', array_map(
                static fn (int $number): string => self::SOURCE.':'.$number,
                self::VERIFIED_LOCATIONS
            ))
            ->update([
                'catatan_koordinat' => null,
                'perlu_verifikasi' => false,
            ]);
    }

    public function down(): void
    {
        DB::table('cocoa_locations')
            ->whereIn('source_key', array_map(
                static fn (int $number): string => self::SOURCE.':'.$number,
                self::VERIFIED_LOCATIONS
            ))
            ->update([
                'catatan_koordinat' => 'Koordinat bersumber dari dokumen dan belum diverifikasi di lapangan.',
                'perlu_verifikasi' => true,
            ]);
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const REPRESENTATIVE_LOCATIONS = [
        'lokasi-peremajaan-kakao-lampung-selatan.geojson' => [12, 15, 17, 30, 39, 40, 48],
        'lokasi-peremajaan-kakao-lampung-barat.geojson' => [8, 14, 16],
        'lokasi-perluasan-kakao-lampung-barat.geojson' => [11, 12, 18, 20],
        'lokasi-perluasan-kakao-mesuji.geojson' => [31, 32, 33, 41],
        'lokasi-peremajaan-kakao-lampung-timur.geojson' => [
            1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21,
            22, 23, 24, 25, 26, 27, 28, 29, 30, 31, 32, 33, 34, 35, 36, 37, 38, 39, 40, 41, 42,
        ],
        'lokasi-perluasan-kakao-lampung-tengah.geojson' => [
            3, 5, 6, 10, 14, 22, 27, 28, 33, 34, 36, 39, 41, 43, 46, 47, 48, 51, 52, 53, 55, 56, 59, 61, 64,
        ],
    ];

    private const CORRECTIONS = [
        'lokasi-kakao.geojson:1' => [
            'longitude' => 104.5744936,
            'latitude' => -4.6006617,
            'original_longitude' => 104.41766,
            'original_latitude' => -4.584603,
            'source_coordinates' => '-4.584603, 104.41766',
            'verification_note' => 'Koordinat sumber tidak sesuai dengan batas Desa Baratyudha. '
                .'Titik peta adalah titik representatif di dalam desa, bukan lokasi kebun terukur. '
                .'Perlu verifikasi lapangan.',
            'needs_verification' => true,
        ],
        'lokasi-perluasan-kakao-mesuji.geojson:26' => [
            'longitude' => 105.3299,
            'latitude' => -3.9906,
            'original_longitude' => 105.415287,
            'original_latitude' => -3.970656,
            'verification_note' => null,
            'needs_verification' => false,
        ],
        'lokasi-perluasan-kakao-tulang-bawang-barat.geojson:46' => [
            'longitude' => 105.235625,
            'latitude' => -4.361739,
            'original_longitude' => 105.106934,
            'original_latitude' => -4.445396,
            'verification_note' => null,
            'needs_verification' => false,
        ],
        'lokasi-perluasan-kakao-lampung-tengah.geojson:21' => [
            'longitude' => 105.3116047,
            'latitude' => -4.9231503,
            'original_longitude' => 105.278441,
            'original_latitude' => -4.961983,
            'verification_note' => null,
            'needs_verification' => false,
        ],
    ];

    public function up(): void
    {
        foreach (self::REPRESENTATIVE_LOCATIONS as $source => $numbers) {
            foreach ($numbers as $number) {
                $query = DB::table('cocoa_locations')
                    ->where('source_key', "{$source}:{$number}");
                $location = $query->first(['desa']);

                if ($location === null) {
                    continue;
                }

                $query->update([
                    'catatan_koordinat' => $this->representativeNote($location->desa),
                    'perlu_verifikasi' => true,
                ]);
            }
        }

        foreach (self::CORRECTIONS as $sourceKey => $correction) {
            $updates = [
                'longitude' => $correction['longitude'],
                'latitude' => $correction['latitude'],
                'catatan_koordinat' => $correction['verification_note'],
                'perlu_verifikasi' => $correction['needs_verification'],
            ];
            if (isset($correction['source_coordinates'])) {
                $updates['koordinat_sumber'] = $correction['source_coordinates'];
            }

            DB::table('cocoa_locations')
                ->where('source_key', $sourceKey)
                ->update($updates);
        }
    }

    public function down(): void
    {
        foreach (self::CORRECTIONS as $sourceKey => $correction) {
            $updates = [
                'longitude' => $correction['original_longitude'],
                'latitude' => $correction['original_latitude'],
                'catatan_koordinat' => null,
                'perlu_verifikasi' => false,
            ];
            if (isset($correction['source_coordinates'])) {
                $updates['koordinat_sumber'] = null;
            }

            DB::table('cocoa_locations')
                ->where('source_key', $sourceKey)
                ->update($updates);
        }

        foreach (self::REPRESENTATIVE_LOCATIONS as $source => $numbers) {
            foreach ($numbers as $number) {
                DB::table('cocoa_locations')
                    ->where('source_key', "{$source}:{$number}")
                    ->update([
                        'catatan_koordinat' => 'Terverifikasi (disesuaikan ke poligon desa)',
                        'perlu_verifikasi' => false,
                    ]);
            }
        }
    }

    private function representativeNote(string $village): string
    {
        return "Koordinat sumber tidak sesuai dengan batas Desa {$village}. "
            .'Titik peta adalah titik representatif di dalam desa, bukan lokasi kebun terukur. '
            .'Perlu verifikasi lapangan.';
    }
};

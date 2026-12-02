<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const SOURCE = 'lokasi-perluasan-kakao-tulang-bawang-barat.geojson';

    private const LOCATIONS = [
        1 => ['Candra Kencana', 105.1345777, -4.600477, null, null, 'Koordinat berada di luar batas Kabupaten Tulang Bawang Barat; tidak dipetakan sampai dikonfirmasi.', true],
        2 => ['Penumangan Baru', 105.1476097, -4.5103278, null, null, 'Koordinat berada di luar batas Kabupaten Tulang Bawang Barat; tidak dipetakan sampai dikonfirmasi.', true],
        3 => ['Tunas Asri', 105.1560406, -4.6543265, 105.1784, -4.6395, null, false],
        4 => ['Gunung Katun Tanjungan', 104.9894984, -4.5116842, 105.029203, -4.513334, null, false],
        6 => ['Kagungan Ratu Agung', 105.0812763, -4.5728747, 105.015302, -4.496796, null, false],
        7 => ['Karta Raharja', 105.0444515, -4.6152053, null, null, 'Koordinat berada di luar batas Kabupaten Tulang Bawang Barat; tidak dipetakan sampai dikonfirmasi.', true],
        8 => ['Karta Raharja', 105.0444515, -4.6152053, 104.999928, -4.626037, null, false],
        9 => ['Karta Raharja', 105.0444515, -4.6152053, 105.04913, -4.58956, null, false],
        11 => ['Murni Jaya', 105.1130922, -4.6288729, null, null, 'Lintang pada dokumen bernilai positif dan berada di luar Kabupaten Tulang Bawang Barat; tidak dipetakan sampai dikonfirmasi.', true],
        12 => ['Mulya Sari', 105.1305799, -4.2322316, null, null, 'Lintang pada dokumen bernilai positif dan berada di luar Kabupaten Tulang Bawang Barat; tidak dipetakan sampai dikonfirmasi.', true],
        14 => ['Suka Jaya', 105.0713927, -4.2695715, null, null, 'Lintang pada dokumen bernilai positif dan berada di luar Kabupaten Tulang Bawang Barat; tidak dipetakan sampai dikonfirmasi.', true],
        17 => ['Marga Jaya', 105.0607956, -4.2971649, null, null, 'Lintang pada dokumen bernilai positif dan berada di luar Kabupaten Tulang Bawang Barat; tidak dipetakan sampai dikonfirmasi.', true],
        19 => ['Bangun Jaya', 105.0881158, -4.2364729, null, null, 'Lintang pada dokumen bernilai positif dan berada di luar Kabupaten Tulang Bawang Barat; tidak dipetakan sampai dikonfirmasi.', true],
        20 => ['Tunas Jaya', 105.0577603, -4.246117, null, null, 'Lintang pada dokumen bernilai positif dan berada di luar Kabupaten Tulang Bawang Barat; tidak dipetakan sampai dikonfirmasi.', true],
        21 => ['Dwikora Jaya', 105.0547565, -4.227872, null, null, 'Lintang pada dokumen bernilai positif dan berada di luar Kabupaten Tulang Bawang Barat; tidak dipetakan sampai dikonfirmasi.', true],
        22 => ['Sumber Rejeki', 105.0645052, -4.2848661, null, null, 'Lintang pada dokumen bernilai positif dan berada di luar Kabupaten Tulang Bawang Barat; tidak dipetakan sampai dikonfirmasi.', true],
        26 => ['Indraloka Mukti', 105.2096679, -4.2187911, 105.16815, -4.261232, null, false],
        29 => ['Totomulyo', 105.0522913, -4.3182875, 105.0588465, -4.334034, null, false],
        32 => ['Toto Mulyo', 105.0522913, -4.3182875, null, null, 'Koordinat berada di luar batas Kabupaten Tulang Bawang Barat; tidak dipetakan sampai dikonfirmasi.', true],
        33 => ['Setia Bumi', 105.0869466, -4.3320989, null, null, 'Koordinat berada di luar batas Kabupaten Tulang Bawang Barat; tidak dipetakan sampai dikonfirmasi.', true],
        35 => ['Kibang Budi Jaya', 105.1638834, -4.3357217, 105.116681, -4.331925, null, false],
        41 => ['Toto Katon', 105.0324168, -4.3632954, 105.019581, -4.375635, null, false],
        43 => ['Marga Jaya Indah', 105.1934936, -4.383321, 105.19791, -4.38065, null, false],
    ];

    public function up(): void
    {
        foreach (self::LOCATIONS as $number => [$village, $longitude, $latitude]) {
            DB::table('cocoa_locations')
                ->where('source_key', self::SOURCE.':'.$number)
                ->update([
                    'latitude' => $latitude,
                    'longitude' => $longitude,
                    'catatan_koordinat' => "Koordinat sumber tidak sesuai dengan batas Desa {$village}. Titik peta adalah titik representatif di dalam desa, bukan lokasi kebun yang terukur.",
                    'perlu_verifikasi' => true,
                ]);
        }
    }

    public function down(): void
    {
        foreach (self::LOCATIONS as $number => [, , , $originalLongitude, $originalLatitude, $originalNote, $originalNeedsVerification]) {
            DB::table('cocoa_locations')
                ->where('source_key', self::SOURCE.':'.$number)
                ->update([
                    'latitude' => $originalLatitude,
                    'longitude' => $originalLongitude,
                    'catatan_koordinat' => $originalNote,
                    'perlu_verifikasi' => $originalNeedsVerification,
                ]);
        }
    }
};

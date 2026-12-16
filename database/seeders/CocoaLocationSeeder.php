<?php

namespace Database\Seeders;

use App\Models\CocoaLocation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class CocoaLocationSeeder extends Seeder
{
    private const DATASETS = [
        'lokasi-kakao.geojson' => ['perluasan', 'Way Kanan', 2026],
        'lokasi-peremajaan-kakao-lampung-selatan.geojson' => ['peremajaan', 'Lampung Selatan', 2026],
        'lokasi-peremajaan-kakao-lampung-barat.geojson' => ['peremajaan', 'Lampung Barat', 2026],
        'lokasi-perluasan-kakao-lampung-barat.geojson' => ['perluasan', 'Lampung Barat', 2026],
        'lokasi-perluasan-kakao-mesuji.geojson' => ['perluasan', 'Mesuji', 2026],
        'lokasi-perluasan-kakao-tulang-bawang-barat.geojson' => ['perluasan', 'Tulang Bawang Barat', 2026],
        'lokasi-peremajaan-kakao-lampung-timur.geojson' => ['peremajaan', 'Lampung Timur', 2026],
        'lokasi-peremajaan-kakao-lampung-timur-2025.geojson' => ['peremajaan', 'Lampung Timur', 2025],
        'lokasi-perluasan-kakao-pesawaran-2025.geojson' => ['perluasan', 'Pesawaran', 2025],
        'lokasi-perluasan-kakao-lampung-tengah-2025.geojson' => ['perluasan', 'Lampung Tengah', 2025],
        'lokasi-peremajaan-kakao-lampung-tengah-2025.geojson' => ['peremajaan', 'Lampung Tengah', 2025],
        'lokasi-perluasan-kakao-lampung-tengah.geojson' => ['perluasan', 'Lampung Tengah', 2026],
        'lokasi-perluasan-kakao-lampung-selatan.geojson' => ['perluasan', 'Lampung Selatan', 2026],
        'lokasi-peremajaan-kakao-pesawaran.geojson' => ['peremajaan', 'Pesawaran', 2026],
        'lokasi-peremajaan-kakao-pringsewu.geojson' => ['peremajaan', 'Pringsewu', 2026],
        'lokasi-peremajaan-kakao-tanggamus.geojson' => ['peremajaan', 'Tanggamus', 2026],
    ];

    public function run(): void
    {
        foreach (self::DATASETS as $filename => [$program, $kabupaten, $tahun]) {
            if (DB::table('cocoa_location_imports')->where('source', $filename)->exists()) {
                continue;
            }

            $path = public_path("data/{$filename}");
            if (! is_file($path)) {
                throw new RuntimeException("Data lokasi kakao tidak ditemukan: {$path}");
            }

            $geojson = json_decode(file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);
            if (($geojson['type'] ?? null) !== 'FeatureCollection' || ! is_array($geojson['features'] ?? null)) {
                throw new RuntimeException("GeoJSON lokasi kakao tidak valid: {$filename}");
            }

            DB::transaction(function () use ($geojson, $filename, $program, $kabupaten, $tahun): void {
                foreach ($geojson['features'] as $feature) {
                    $properties = $feature['properties'] ?? [];
                    foreach (['nomor', 'nama_poktan', 'kecamatan', 'desa', 'luas_lahan_ha'] as $required) {
                        if (! array_key_exists($required, $properties)) {
                            throw new RuntimeException("Properti {$required} tidak ditemukan pada {$filename}.");
                        }
                    }

                    $coordinates = $feature['geometry']['coordinates'] ?? null;
                    $longitude = is_array($coordinates) ? ($coordinates[0] ?? null) : null;
                    $latitude = is_array($coordinates) ? ($coordinates[1] ?? null) : null;
                    $sourceKey = "{$filename}:{$properties['nomor']}";

                    CocoaLocation::create([
                        'program' => $program,
                        'tahun' => $properties['tahun'] ?? $tahun,
                        'kabupaten' => $kabupaten,
                        'kecamatan' => $properties['kecamatan'],
                        'desa' => $properties['desa'],
                        'nama_poktan' => $properties['nama_poktan'],
                        'luas_lahan_ha' => $properties['luas_lahan_ha'],
                        'jumlah_benih_batang' => $properties['jumlah_benih_batang'] ?? null,
                        'varietas_benih' => $properties['varietas_benih'] ?? null,
                        'hok' => $properties['hok'] ?? null,
                        'latitude' => $latitude ?? $properties['latitude'] ?? null,
                        'longitude' => $longitude ?? $properties['longitude'] ?? null,
                        'koordinat_sumber' => $properties['koordinat_sumber'] ?? null,
                        'catatan_koordinat' => $properties['catatan_koordinat'] ?? null,
                        'perlu_verifikasi' => $properties['perlu_verifikasi'] ?? false,
                        'sumber_dokumen' => $filename,
                        'source_key' => $sourceKey,
                    ]);
                }

                DB::table('cocoa_location_imports')->insert([
                    'source' => $filename,
                    'imported_at' => now(),
                ]);
            });
        }
    }
}

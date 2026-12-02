<?php

namespace Database\Seeders;

use App\Models\Kecamatan;
use Illuminate\Database\Seeder;
use RuntimeException;

class KecamatanSeeder extends Seeder
{
    public function run(): void
    {
        $path = public_path('data/kecamatan.geojson');

        if (! is_file($path)) {
            throw new RuntimeException("GeoJSON kecamatan tidak ditemukan: {$path}");
        }

        $geojson = json_decode(file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);

        if (($geojson['type'] ?? null) !== 'FeatureCollection' || ! is_array($geojson['features'] ?? null)) {
            throw new RuntimeException('GeoJSON kecamatan bukan FeatureCollection yang valid.');
        }

        $rows = [];

        foreach ($geojson['features'] as $feature) {
            $properties = $feature['properties'] ?? [];
            $code = $properties['kode_kecamatan'] ?? null;

            if (! is_string($code) || $code === '') {
                continue;
            }

            foreach (['nama', 'kabupaten', 'provinsi'] as $requiredProperty) {
                if (! is_string($properties[$requiredProperty] ?? null) || $properties[$requiredProperty] === '') {
                    throw new RuntimeException("Properti {$requiredProperty} tidak valid untuk kecamatan {$code}.");
                }
            }

            $rows[] = [
                'kode_kecamatan' => $code,
                'nama' => $properties['nama'],
                'kabupaten' => $properties['kabupaten'],
                'provinsi' => $properties['provinsi'],
            ];
        }

        if ($rows === []) {
            throw new RuntimeException('GeoJSON tidak berisi kecamatan dengan kode wilayah.');
        }

        Kecamatan::upsert(
            $rows,
            ['kode_kecamatan'],
            ['nama', 'kabupaten', 'provinsi'],
        );
    }
}

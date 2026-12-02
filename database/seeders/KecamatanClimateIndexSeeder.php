<?php

namespace Database\Seeders;

use App\Models\KecamatanClimateIndex;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class KecamatanClimateIndexSeeder extends Seeder
{
    private const IMPORT_KEY = 'ndvi_chirps_lampung_2026_v1';

    public function run(): void
    {
        if (DB::table('cocoa_location_imports')->where('source', self::IMPORT_KEY)->exists()) {
            return;
        }

        $now = now();
        $records = [];

        $this->collectFrom14Kab($records, $now);
        $this->collectFromWayKanan($records, $now);

        foreach (array_chunk($records, 500) as $chunk) {
            KecamatanClimateIndex::query()->upsert(
                $chunk,
                ['kode_kecamatan', 'periode'],
                ['kode_kabupaten', 'kabupaten', 'kecamatan', 'ndvi', 'chirps', 'sumber_data', 'updated_at']
            );
        }

        DB::table('cocoa_location_imports')->insert([
            'source' => self::IMPORT_KEY,
            'imported_at' => $now,
        ]);
    }

    private function collectFrom14Kab(array &$records, $now): void
    {
        $path = database_path('data/ndvi_chirps_14kab_2026.csv');
        if (! is_file($path)) {
            return;
        }

        $rows = $this->readCsvAssoc($path);
        $months = ['01', '02', '03', '04', '05', '06', '07', '08', '09', '10'];

        foreach ($rows as $row) {
            $kodeKab = trim((string) ($row['kode_kab'] ?? ''));
            $kodeKec = trim((string) ($row['kode_kec'] ?? ''));
            $kabupaten = trim((string) ($row['kabupaten'] ?? ''));
            $kecamatan = trim((string) ($row['kecamatan'] ?? ''));

            if ($kodeKec === '' || $kabupaten === '' || $kecamatan === '') {
                continue;
            }

            foreach ($months as $month) {
                $ndviRaw = $row["ndvi_2026_{$month}"] ?? '';
                $chirpsRaw = $row["chirps_2026_{$month}"] ?? '';

                if ($ndviRaw === '' && $chirpsRaw === '') {
                    continue;
                }

                $records[] = [
                    'kode_kabupaten' => $kodeKab,
                    'kode_kecamatan' => $kodeKec,
                    'kabupaten' => $kabupaten,
                    'kecamatan' => $kecamatan,
                    'periode' => "2026-{$month}",
                    'ndvi' => $ndviRaw !== '' ? round((float) $ndviRaw, 4) : null,
                    'chirps' => $chirpsRaw !== '' ? round((float) $chirpsRaw, 2) : null,
                    'sumber_data' => 'Google Earth Engine (Sentinel-2 SR & CHIRPS Daily)',
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }
    }

    private function collectFromWayKanan(array &$records, $now): void
    {
        $csvPath = database_path('data/ndvi_chirps_waykanan_2026.csv');
        $geoPath = public_path('data/kecamatan/18.08.geojson.gz');
        if (! is_file($csvPath) || ! is_file($geoPath)) {
            return;
        }

        $decoded = gzdecode((string) file_get_contents($geoPath));
        $geojson = json_decode((string) $decoded, true);
        $wkMap = [];
        foreach ($geojson['features'] ?? [] as $feature) {
            $props = $feature['properties'] ?? [];
            $name = Str::lower(trim((string) ($props['nama'] ?? '')));
            if ($name !== '') {
                $wkMap[$name] = $props;
            }
        }

        $rows = $this->readCsvAssoc($csvPath);
        $months = ['01', '02', '03', '04', '05', '06', '07', '08', '09', '10'];

        foreach ($rows as $row) {
            $unitRaw = trim((string) ($row['UNIT'] ?? ''));
            if ($unitRaw === '') {
                continue;
            }

            $baseName = Str::lower(trim(str_replace('(gab.)', '', $unitRaw)));
            $targets = [];
            if (isset($wkMap[$baseName])) {
                $targets[] = $wkMap[$baseName];
            }
            if (str_contains($unitRaw, '(gab.)') && isset($wkMap['umpu semenguk'])) {
                $targets[] = $wkMap['umpu semenguk'];
            }

            foreach ($targets as $target) {
                foreach ($months as $month) {
                    $ndviRaw = $row["ndvi_2026_{$month}"] ?? '';
                    $chirpsRaw = $row["chirps_2026_{$month}"] ?? '';

                    if ($ndviRaw === '' && $chirpsRaw === '') {
                        continue;
                    }

                    $records[] = [
                        'kode_kabupaten' => (string) $target['kode_kabupaten'],
                        'kode_kecamatan' => (string) $target['kode_kecamatan'],
                        'kabupaten' => (string) $target['kabupaten'],
                        'kecamatan' => (string) $target['nama'],
                        'periode' => "2026-{$month}",
                        'ndvi' => $ndviRaw !== '' ? round((float) $ndviRaw, 4) : null,
                        'chirps' => $chirpsRaw !== '' ? round((float) $chirpsRaw, 2) : null,
                        'sumber_data' => 'Google Earth Engine (Sentinel-2 SR & CHIRPS Daily)',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }
            }
        }
    }

    private function readCsvAssoc(string $path): array
    {
        $handle = fopen($path, 'rb');
        if ($handle === false) {
            return [];
        }

        $headers = fgetcsv($handle);
        if (! is_array($headers)) {
            fclose($handle);
            return [];
        }

        $rows = [];
        while (($data = fgetcsv($handle)) !== false) {
            if (count($data) === 1 && $data[0] === null) {
                continue;
            }
            $row = [];
            foreach ($headers as $i => $header) {
                $row[(string) $header] = $data[$i] ?? '';
            }
            $rows[] = $row;
        }

        fclose($handle);

        return $rows;
    }
}

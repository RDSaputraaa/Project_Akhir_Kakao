<?php

namespace Tests\Feature;

use Database\Seeders\CocoaLocationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AdministrativeGeoDataTest extends TestCase
{
    use RefreshDatabase;

    public function test_cocoa_cpcl_locations_have_valid_southern_coordinates_and_area_total(): void
    {
        $path = public_path('data/lokasi-kakao.geojson');
        $this->assertFileExists($path);

        $geojson = json_decode(file_get_contents($path), true, flags: JSON_THROW_ON_ERROR);
        $this->assertSame('FeatureCollection', $geojson['type']);
        $this->assertCount(18, $geojson['features']);

        $totalArea = 0;
        foreach ($geojson['features'] as $feature) {
            $this->assertSame('Point', $feature['geometry']['type']);
            [$longitude, $latitude] = $feature['geometry']['coordinates'];
            $this->assertGreaterThan(-5, $latitude);
            $this->assertLessThan(-4, $latitude);
            $this->assertGreaterThan(104, $longitude);
            $this->assertLessThan(105, $longitude);
            $this->assertSame($latitude, $feature['properties']['latitude']);
            $this->assertSame($longitude, $feature['properties']['longitude']);
            $totalArea += $feature['properties']['luas_lahan_ha'];
        }

        $this->assertEqualsWithDelta(250, $totalArea, 0.001);
    }

    public function test_lampung_selatan_cocoa_rejuvenation_locations_have_expected_count_area_and_safe_fields(): void
    {
        $path = public_path('data/lokasi-peremajaan-kakao-lampung-selatan.geojson');
        $this->assertFileExists($path);

        $geojson = json_decode(file_get_contents($path), true, flags: JSON_THROW_ON_ERROR);
        $this->assertSame('FeatureCollection', $geojson['type']);
        $this->assertCount(48, $geojson['features']);

        $totalArea = 0;
        $coordinates = [];
        $verificationCount = 0;
        foreach ($geojson['features'] as $feature) {
            $properties = $feature['properties'];
            $this->assertSame('Point', $feature['geometry']['type']);
            [$longitude, $latitude] = $feature['geometry']['coordinates'];
            $this->assertGreaterThan(-6, $latitude);
            $this->assertLessThan(-5, $latitude);
            $this->assertGreaterThan(105, $longitude);
            $this->assertLessThan(106, $longitude);
            $this->assertSame($latitude, $properties['latitude']);
            $this->assertSame($longitude, $properties['longitude']);
            $this->assertArrayNotHasKey('nik', $properties);
            $this->assertArrayNotHasKey('no_hp', $properties);
            $totalArea += $properties['luas_lahan_ha'];
            $coordinates[] = implode(',', $feature['geometry']['coordinates']);
            $verificationCount += (int) ($properties['perlu_verifikasi'] ?? false);
        }

        $this->assertEqualsWithDelta(500, $totalArea, 0.001);
        $this->assertCount(48, array_unique($coordinates));
        $this->assertSame(7, $verificationCount);
    }

    public function test_lampung_barat_cocoa_rejuvenation_locations_map_every_record(): void
    {
        $path = public_path('data/lokasi-peremajaan-kakao-lampung-barat.geojson');
        $this->assertFileExists($path);

        $geojson = json_decode(file_get_contents($path), true, flags: JSON_THROW_ON_ERROR);
        $this->assertSame('FeatureCollection', $geojson['type']);
        $this->assertCount(19, $geojson['features']);

        $totalArea = 0;
        $mappedCount = 0;
        $verificationCount = 0;
        foreach ($geojson['features'] as $feature) {
            $properties = $feature['properties'];
            $this->assertArrayNotHasKey('nik', $properties);
            $this->assertArrayNotHasKey('no_hp', $properties);
            $totalArea += $properties['luas_lahan_ha'];
            $verificationCount += (int) ($properties['perlu_verifikasi'] ?? false);

            if ($feature['geometry'] === null) {
                $this->assertTrue($properties['perlu_verifikasi']);
                $this->assertNull($properties['latitude']);
                $this->assertNull($properties['longitude']);
                continue;
            }

            $this->assertSame('Point', $feature['geometry']['type']);
            [$longitude, $latitude] = $feature['geometry']['coordinates'];
            $this->assertGreaterThan(-6, $latitude);
            $this->assertLessThan(-4, $latitude);
            $this->assertGreaterThan(103, $longitude);
            $this->assertLessThan(105, $longitude);
            $this->assertSame($latitude, $properties['latitude']);
            $this->assertSame($longitude, $properties['longitude']);
            $mappedCount++;
        }

        $this->assertEqualsWithDelta(500, $totalArea, 0.001);
        $this->assertSame(19, $mappedCount);
        $this->assertSame(3, $verificationCount);
    }

    public function test_lampung_timur_cocoa_rejuvenation_locations_have_expected_count_area_and_safe_fields(): void
    {
        $path = public_path('data/lokasi-peremajaan-kakao-lampung-timur.geojson');
        $this->assertFileExists($path);

        $geojson = json_decode(file_get_contents($path), true, flags: JSON_THROW_ON_ERROR);
        $this->assertSame('FeatureCollection', $geojson['type']);
        $this->assertCount(42, $geojson['features']);

        $totalArea = 0;
        foreach ($geojson['features'] as $feature) {
            $properties = $feature['properties'];
            $this->assertSame('Point', $feature['geometry']['type']);
            [$longitude, $latitude] = $feature['geometry']['coordinates'];
            $this->assertGreaterThan(-6, $latitude);
            $this->assertLessThan(-5, $latitude);
            $this->assertGreaterThan(105, $longitude);
            $this->assertLessThan(106, $longitude);
            $this->assertSame($latitude, $properties['latitude']);
            $this->assertSame($longitude, $properties['longitude']);
            $this->assertArrayNotHasKey('nik', $properties);
            $this->assertArrayNotHasKey('no_hp', $properties);
            $this->assertTrue($properties['perlu_verifikasi']);
            $totalArea += $properties['luas_lahan_ha'];
        }

        $this->assertEqualsWithDelta(500, $totalArea, 0.001);
    }

    public function test_lampung_barat_cocoa_expansion_locations_have_expected_count_area_and_safe_fields(): void
    {
        $path = public_path('data/lokasi-perluasan-kakao-lampung-barat.geojson');
        $this->assertFileExists($path);

        $geojson = json_decode(file_get_contents($path), true, flags: JSON_THROW_ON_ERROR);
        $this->assertSame('FeatureCollection', $geojson['type']);
        $this->assertCount(25, $geojson['features']);

        $totalArea = 0;
        $verificationCount = 0;
        foreach ($geojson['features'] as $feature) {
            $properties = $feature['properties'];
            $this->assertSame('Point', $feature['geometry']['type']);
            [$longitude, $latitude] = $feature['geometry']['coordinates'];
            $this->assertGreaterThan(-6, $latitude);
            $this->assertLessThan(-4, $latitude);
            $this->assertGreaterThan(103, $longitude);
            $this->assertLessThan(105, $longitude);
            $this->assertSame($latitude, $properties['latitude']);
            $this->assertSame($longitude, $properties['longitude']);
            $this->assertArrayNotHasKey('nik', $properties);
            $this->assertArrayNotHasKey('no_hp', $properties);
            $totalArea += $properties['luas_lahan_ha'];
            $verificationCount += (int) ($properties['perlu_verifikasi'] ?? false);
        }

        $this->assertEqualsWithDelta(1400, $totalArea, 0.001);
        $this->assertSame(4, $verificationCount);
    }

    public function test_mesuji_cocoa_expansion_locations_map_every_record_and_preserve_safe_fields(): void
    {
        $path = public_path('data/lokasi-perluasan-kakao-mesuji.geojson');
        $this->assertFileExists($path);

        $geojson = json_decode(file_get_contents($path), true, flags: JSON_THROW_ON_ERROR);
        $this->assertSame('FeatureCollection', $geojson['type']);
        $this->assertCount(53, $geojson['features']);

        $totalArea = 0;
        $totalSeeds = 0;
        $totalLabor = 0;
        $mappedCount = 0;
        $verificationCount = 0;
        foreach ($geojson['features'] as $feature) {
            $properties = $feature['properties'];
            $this->assertArrayNotHasKey('nik', $properties);
            $this->assertArrayNotHasKey('no_hp', $properties);
            $totalArea += $properties['luas_lahan_ha'];
            $totalSeeds += $properties['jumlah_benih_batang'];
            $totalLabor += $properties['hok'];
            $verificationCount += (int) ($properties['perlu_verifikasi'] ?? false);

            if ($feature['geometry'] === null) {
                $this->assertTrue($properties['perlu_verifikasi']);
                $this->assertNull($properties['latitude']);
                $this->assertNull($properties['longitude']);
                $this->assertNotEmpty($properties['koordinat_sumber']);
                continue;
            }

            $this->assertSame('Point', $feature['geometry']['type']);
            [$longitude, $latitude] = $feature['geometry']['coordinates'];
            $this->assertGreaterThan(-4.3, $latitude);
            $this->assertLessThan(-3.7, $latitude);
            $this->assertGreaterThan(104.9, $longitude);
            $this->assertLessThan(106, $longitude);
            $this->assertSame($latitude, $properties['latitude']);
            $this->assertSame($longitude, $properties['longitude']);
            $mappedCount++;
        }

        $this->assertEqualsWithDelta(1200, $totalArea, 0.001);
        $this->assertSame(1200000, $totalSeeds);
        $this->assertSame(15600, $totalLabor);
        $this->assertSame(53, $mappedCount);
        $this->assertSame(4, $verificationCount);
    }

    public function test_2026_cpcl_points_are_inside_their_named_village_boundaries(): void
    {
        $datasets = [
            'lokasi-kakao.geojson' => ['Way Kanan', '18.08'],
            'lokasi-peremajaan-kakao-lampung-selatan.geojson' => ['Lampung Selatan', '18.01'],
            'lokasi-peremajaan-kakao-lampung-barat.geojson' => ['Lampung Barat', '18.04'],
            'lokasi-perluasan-kakao-lampung-barat.geojson' => ['Lampung Barat', '18.04'],
            'lokasi-perluasan-kakao-mesuji.geojson' => ['Mesuji', '18.11'],
            'lokasi-perluasan-kakao-tulang-bawang-barat.geojson' => ['Tulang Bawang Barat', '18.12'],
            'lokasi-peremajaan-kakao-lampung-timur.geojson' => ['Lampung Timur', '18.07'],
            'lokasi-perluasan-kakao-lampung-tengah.geojson' => ['Lampung Tengah', '18.02'],
        ];
        $expectedVerificationCounts = [
            'lokasi-kakao.geojson' => 1,
            'lokasi-peremajaan-kakao-lampung-selatan.geojson' => 7,
            'lokasi-peremajaan-kakao-lampung-barat.geojson' => 3,
            'lokasi-perluasan-kakao-lampung-barat.geojson' => 4,
            'lokasi-perluasan-kakao-mesuji.geojson' => 4,
            'lokasi-perluasan-kakao-tulang-bawang-barat.geojson' => 23,
            'lokasi-peremajaan-kakao-lampung-timur.geojson' => 42,
            'lokasi-perluasan-kakao-lampung-tengah.geojson' => 25,
        ];
        $boundaries = [];
        $activeCountyCode = null;

        $villageAliases = [
            'waykanan|umpusemenguk|baratyudha' => 'Bratayudha',
            'mesuji|tanjungraya|berasamakmur' => 'Berasan Makmur',
            'tulangbawangbarat|pagardewa|cahyoulrandu' => 'Cahyou Randu',
            'lampungtengah|gunungsugih|puterabuyut' => 'Putra Buyut',
        ];
        $districtAliases = [
            'lampungselatan|ketibung' => 'Katibung',
        ];

        foreach ($datasets as $filename => [$county, $countyCode]) {
            if ($countyCode !== $activeCountyCode) {
                $boundaryPath = public_path("data/desa/{$countyCode}.geojson.gz");
                $this->assertFileExists($boundaryPath);
                $contents = gzdecode(file_get_contents($boundaryPath));
                $boundaryGeojson = json_decode($contents, true, flags: JSON_THROW_ON_ERROR);
                $boundaries = [];

                foreach ($boundaryGeojson['features'] as $boundary) {
                    $properties = $boundary['properties'];
                    $key = $this->administrativeKey(
                        $properties['kabupaten'],
                        $properties['kecamatan'],
                        $properties['nama']
                    );
                    $boundaries[$key][] = $boundary['geometry'];
                }

                unset($contents, $boundaryGeojson);
                $activeCountyCode = $countyCode;
            }

            $path = public_path("data/{$filename}");
            $this->assertFileExists($path);
            $geojson = json_decode(file_get_contents($path), true, flags: JSON_THROW_ON_ERROR);
            $verificationCount = 0;

            foreach ($geojson['features'] as $feature) {
                $properties = $feature['properties'];
                $verificationCount += (int) ($properties['perlu_verifikasi'] ?? false);
                $district = $districtAliases[
                    $this->administrativeKey($county, $properties['kecamatan'])
                ] ?? $properties['kecamatan'];
                $villageAliasKey = $this->administrativeKey(
                    $county,
                    $properties['kecamatan'],
                    $properties['desa']
                );
                $village = $villageAliases[$villageAliasKey] ?? $properties['desa'];
                $key = $this->administrativeKey($county, $district, $village);

                $this->assertSame('Point', $feature['geometry']['type']);
                [$longitude, $latitude] = $feature['geometry']['coordinates'];
                $this->assertSame($latitude, $properties['latitude']);
                $this->assertSame($longitude, $properties['longitude']);
                if (str_contains($properties['catatan_koordinat'] ?? '', 'Titik peta adalah titik representatif')) {
                    $this->assertTrue($properties['perlu_verifikasi']);
                    $this->assertNotEmpty($properties['koordinat_sumber']);
                }
                $this->assertArrayHasKey(
                    $key,
                    $boundaries,
                    "{$filename}:{$properties['nomor']} has no matching village boundary."
                );

                $insideVillage = false;
                foreach ($boundaries[$key] as $geometry) {
                    if ($this->pointInGeometry($geometry, $longitude, $latitude)) {
                        $insideVillage = true;
                        break;
                    }
                }

                $this->assertTrue(
                    $insideVillage,
                    "{$filename}:{$properties['nomor']} is outside Desa {$properties['desa']}."
                );
            }

            $this->assertSame($expectedVerificationCounts[$filename], $verificationCount);
        }
    }

    public function test_migration_repairs_existing_cpcl_records_and_preserves_source_coordinates(): void
    {
        $this->seed(CocoaLocationSeeder::class);

        $legacyCoordinates = [
            'lokasi-kakao.geojson:1' => [-4.584603, 104.41766],
            'lokasi-perluasan-kakao-mesuji.geojson:26' => [-3.970656, 105.415287],
            'lokasi-perluasan-kakao-tulang-bawang-barat.geojson:46' => [-4.445396, 105.106934],
            'lokasi-perluasan-kakao-lampung-tengah.geojson:21' => [-4.961983, 105.278441],
        ];

        foreach ($legacyCoordinates as $sourceKey => [$latitude, $longitude]) {
            DB::table('cocoa_locations')
                ->where('source_key', $sourceKey)
                ->update([
                    'latitude' => $latitude,
                    'longitude' => $longitude,
                    'catatan_koordinat' => null,
                    'perlu_verifikasi' => false,
                ]);
        }

        DB::table('cocoa_locations')
            ->where('source_key', 'lokasi-kakao.geojson:1')
            ->update(['koordinat_sumber' => null]);
        DB::table('cocoa_locations')
            ->where('source_key', 'lokasi-perluasan-kakao-mesuji.geojson:31')
            ->update([
                'catatan_koordinat' => 'Terverifikasi (disesuaikan ke poligon desa)',
                'perlu_verifikasi' => false,
            ]);

        $migration = require database_path('migrations/2026_12_07_000000_place_remaining_cpcl_points_in_villages.php');
        $migration->up();

        $wayKanan = DB::table('cocoa_locations')->where('source_key', 'lokasi-kakao.geojson:1')->first();
        $this->assertEqualsWithDelta(-4.6006617, $wayKanan->latitude, 0.0000001);
        $this->assertEqualsWithDelta(104.5744936, $wayKanan->longitude, 0.0000001);
        $this->assertSame('-4.584603, 104.41766', $wayKanan->koordinat_sumber);
        $this->assertTrue((bool) $wayKanan->perlu_verifikasi);

        foreach ([
            'lokasi-perluasan-kakao-mesuji.geojson:26' => [-3.9906, 105.3299],
            'lokasi-perluasan-kakao-tulang-bawang-barat.geojson:46' => [-4.361739, 105.235625],
            'lokasi-perluasan-kakao-lampung-tengah.geojson:21' => [-4.9231503, 105.3116047],
        ] as $sourceKey => [$latitude, $longitude]) {
            $location = DB::table('cocoa_locations')->where('source_key', $sourceKey)->first();
            $this->assertEqualsWithDelta($latitude, $location->latitude, 0.0000001);
            $this->assertEqualsWithDelta($longitude, $location->longitude, 0.0000001);
            $this->assertFalse((bool) $location->perlu_verifikasi);
        }

        $representative = DB::table('cocoa_locations')
            ->where('source_key', 'lokasi-perluasan-kakao-mesuji.geojson:31')
            ->first();
        $this->assertTrue((bool) $representative->perlu_verifikasi);
        $this->assertStringContainsString('titik representatif', strtolower($representative->catatan_koordinat));
    }

    public function test_digitized_qgis_cocoa_block_polygons_have_valid_geometry_and_metadata(): void
    {
        $path = public_path('data/digitasi-blok-kakao.geojson');
        $this->assertFileExists($path);

        $geojson = json_decode(file_get_contents($path), true, flags: JSON_THROW_ON_ERROR);
        $this->assertSame('FeatureCollection', $geojson['type']);
        $this->assertGreaterThanOrEqual(5, count($geojson['features']));

        foreach ($geojson['features'] as $feature) {
            $properties = $feature['properties'];
            $this->assertSame('Polygon', $feature['geometry']['type']);
            $this->assertNotEmpty($properties['kode_blok']);
            $this->assertNotEmpty($properties['nama_blok']);
            $this->assertNotEmpty($properties['kabupaten']);
            $this->assertNotEmpty($properties['metode_digitasi']);
            $this->assertGreaterThan(0, $properties['luas_digitasi_ha']);

            $ring = $feature['geometry']['coordinates'][0];
            $this->assertGreaterThanOrEqual(4, count($ring));
            $this->assertSame($ring[0], $ring[count($ring) - 1]);

            foreach ($ring as [$longitude, $latitude]) {
                $this->assertGreaterThan(-6.2, $latitude);
                $this->assertLessThan(-3.7, $latitude);
                $this->assertGreaterThan(103.5, $longitude);
                $this->assertLessThan(106.0, $longitude);
            }
        }
    }

    private function administrativeKey(string ...$names): string
    {
        return implode('|', array_map(
            static fn (string $name): string => strtolower((string) preg_replace('/[^a-z0-9]/i', '', $name)),
            $names
        ));
    }

    private function pointInGeometry(array $geometry, float $longitude, float $latitude): bool
    {
        if ($geometry['type'] === 'Polygon') {
            return $this->pointInPolygon($geometry['coordinates'], $longitude, $latitude);
        }

        if ($geometry['type'] === 'MultiPolygon') {
            foreach ($geometry['coordinates'] as $polygon) {
                if ($this->pointInPolygon($polygon, $longitude, $latitude)) {
                    return true;
                }
            }
        }

        return false;
    }

    private function pointInPolygon(array $rings, float $longitude, float $latitude): bool
    {
        if (! $this->pointInRing($rings[0], $longitude, $latitude)) {
            return false;
        }

        foreach (array_slice($rings, 1) as $hole) {
            if ($this->pointInRing($hole, $longitude, $latitude)) {
                return false;
            }
        }

        return true;
    }

    private function pointInRing(array $ring, float $longitude, float $latitude): bool
    {
        $inside = false;
        $previousIndex = count($ring) - 1;

        foreach ($ring as $currentIndex => [$x2, $y2]) {
            [$x1, $y1] = $ring[$previousIndex];

            $crossProduct = ($latitude - $y1) * ($x2 - $x1) - ($longitude - $x1) * ($y2 - $y1);
            if (abs($crossProduct) < 1e-10
                && $longitude >= min($x1, $x2) - 1e-10
                && $longitude <= max($x1, $x2) + 1e-10
                && $latitude >= min($y1, $y2) - 1e-10
                && $latitude <= max($y1, $y2) + 1e-10) {
                return true;
            }

            if (($y1 > $latitude) !== ($y2 > $latitude)
                && $longitude < ($x2 - $x1) * ($latitude - $y1) / ($y2 - $y1) + $x1) {
                $inside = ! $inside;
            }

            $previousIndex = $currentIndex;
        }

        return $inside;
    }
}

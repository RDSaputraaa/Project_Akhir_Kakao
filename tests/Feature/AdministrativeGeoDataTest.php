<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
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
        $this->assertCount(47, array_unique($coordinates));
        $this->assertSame(7, $verificationCount);
    }

    public function test_lampung_barat_cocoa_rejuvenation_locations_preserve_unmappable_source_record(): void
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
        $this->assertSame(18, $mappedCount);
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

    public function test_mesuji_cocoa_expansion_locations_preserve_unmappable_source_records_and_safe_fields(): void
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
            $this->assertLessThan(105.7, $longitude);
            $this->assertSame($latitude, $properties['latitude']);
            $this->assertSame($longitude, $properties['longitude']);
            $mappedCount++;
        }

        $this->assertEqualsWithDelta(1200, $totalArea, 0.001);
        $this->assertSame(1200000, $totalSeeds);
        $this->assertSame(15600, $totalLabor);
        $this->assertSame(49, $mappedCount);
        $this->assertSame(4, $verificationCount);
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
}

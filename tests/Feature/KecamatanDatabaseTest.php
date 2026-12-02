<?php

namespace Tests\Feature;

use App\Models\Kecamatan;
use Database\Seeders\KecamatanSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KecamatanDatabaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_imports_kecamatan_and_links_annual_cocoa_production(): void
    {
        $this->seed(KecamatanSeeder::class);

        $this->assertDatabaseCount('kecamatan', 229);

        $kecamatan = Kecamatan::where('kode_kecamatan', '18.01.04')->firstOrFail();
        $production = $kecamatan->produksiKakao()->create([
            'tahun' => 2025,
            'luas_tanam_ha' => 120.5,
            'luas_panen_ha' => 110,
            'produksi_ton' => 45.75,
            'sumber_data' => 'Dinas Pertanian',
        ]);

        $this->assertSame('Natar', $kecamatan->nama);
        $this->assertSame($kecamatan->id, $production->kecamatan->id);
        $this->assertDatabaseHas('produksi_kakao', [
            'kecamatan_id' => $kecamatan->id,
            'tahun' => 2025,
            'produksi_ton' => 45.75,
        ]);
    }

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
}

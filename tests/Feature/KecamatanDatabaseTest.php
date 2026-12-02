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
}

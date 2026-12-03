<?php

namespace Tests\Feature;

use App\Models\KecamatanClimateIndex;
use App\Models\User;
use Database\Seeders\KecamatanClimateIndexSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClimateIndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_climate_index_seeder_loads_ten_consecutive_periods_and_is_idempotent(): void
    {
        $this->seed(KecamatanClimateIndexSeeder::class);

        $this->assertDatabaseCount('kecamatan_climate_indices', 2290);

        $this->seed(KecamatanClimateIndexSeeder::class);
        $this->assertDatabaseCount('kecamatan_climate_indices', 2290);

        $response = $this->getJson(route('map.climate-indices'))
            ->assertOk()
            ->assertJsonCount(10, 'periodes')
            ->assertJsonPath('active_periode', '2026-10')
            ->assertJsonPath('latest_ndvi_periode', '2026-10')
            ->assertJsonPath('latest_chirps_periode', '2026-09');

        $this->assertNotEmpty($response->json('by_kecamatan'));
        $this->assertNotEmpty($response->json('by_kabupaten'));
    }

    public function test_climate_management_requires_admin_and_updates_map_data_dynamically(): void
    {
        $this->get(route('admin.climate.index'))
            ->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create())
            ->get(route('admin.climate.index'))
            ->assertForbidden();

        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin);

        $this->get(route('admin.climate.create'))
            ->assertOk()
            ->assertSee('Tambah Data Runtun Waktu');

        $this->post(route('admin.climate.store'), [
            'kode_kecamatan' => '18.01.04',
            'periode' => '2026-11',
            'ndvi' => 0.7825,
            'chirps' => 245.50,
            'sumber_data' => 'Input Presentasi WebGIS',
        ])->assertRedirect(route('admin.climate.index', ['periode' => '2026-11']));

        $record = KecamatanClimateIndex::query()
            ->where('kode_kecamatan', '18.01.04')
            ->where('periode', '2026-11')
            ->firstOrFail();

        $mapData = $this->getJson(route('map.climate-indices'))
            ->assertOk()
            ->assertJsonPath('active_periode', '2026-11')
            ->assertJsonPath('latest_ndvi_periode', '2026-11')
            ->assertJsonPath('latest_chirps_periode', '2026-11')
            ->json();

        $this->assertSame(0.7825, $mapData['by_kecamatan']['18.01.04']['ndvi']);
        $this->assertSame(245.5, $mapData['by_kecamatan']['18.01.04']['chirps']);
        $this->assertSame(0.7825, $mapData['by_kabupaten']['18.01']['ndvi']);

        $this->put(route('admin.climate.update', $record), [
            'kode_kecamatan' => '18.01.04',
            'periode' => '2026-11',
            'ndvi' => 0.8100,
            'chirps' => 260.00,
        ])->assertRedirect(route('admin.climate.index', ['periode' => '2026-11']));

        $this->assertDatabaseHas('kecamatan_climate_indices', [
            'id' => $record->id,
            'ndvi' => 0.8100,
        ]);

        $this->delete(route('admin.climate.destroy', $record))
            ->assertRedirect(route('admin.climate.index'));

        $this->assertDatabaseMissing('kecamatan_climate_indices', ['id' => $record->id]);
    }
}

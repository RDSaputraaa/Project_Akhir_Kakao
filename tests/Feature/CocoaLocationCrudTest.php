<?php

namespace Tests\Feature;

use App\Models\CocoaLocation;
use App\Models\User;
use Database\Seeders\CocoaLocationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CocoaLocationCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_map_data_is_public_and_management_requires_an_admin_login(): void
    {
        $this->getJson(route('map.cocoa-locations', [
            'kabupaten' => 'Mesuji',
            'program' => 'perluasan',
        ]))
            ->assertOk()
            ->assertJsonPath('type', 'FeatureCollection')
            ->assertJsonCount(0, 'features');

        $this->get(route('admin.locations.index'))
            ->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create())
            ->get(route('admin.locations.index'))
            ->assertForbidden();
    }

    public function test_unfiltered_map_data_includes_admin_locations_outside_the_preconfigured_layers(): void
    {
        $location = CocoaLocation::query()->create([
            'program' => 'perluasan',
            'kabupaten' => 'Bandar lampung',
            'kecamatan' => 'way halim',
            'desa' => 'way halim',
            'nama_poktan' => 'Kelompok Tambahan',
            'luas_lahan_ha' => 100,
            'latitude' => -5.905209,
            'longitude' => 105.718346,
        ]);

        $response = $this->getJson(route('map.cocoa-locations'))
            ->assertOk()
            ->assertJsonPath('type', 'FeatureCollection');

        $feature = collect($response->json('features'))
            ->firstWhere('properties.id', $location->id);

        $this->assertNotNull($feature);
        $this->assertSame('Bandar lampung', $feature['properties']['kabupaten']);
        $this->assertSame([105.718346, -5.905209], $feature['geometry']['coordinates']);
    }

    public function test_admin_location_form_exposes_area_highlighting_and_village_options(): void
    {
        $this->actingAs($this->createAdmin())
            ->get(route('admin.locations.create'))
            ->assertOk()
            ->assertSee('administrative-map-status')
            ->assertSee('desa-select')
            ->assertSee('Nama tidak ada di daftar (isi manual)')
            ->assertSee('Tahun anggaran *')
            ->assertSee('name="tahun"', false)
            ->assertSee('Pilih desa dari daftar untuk menyorot batasnya');
    }

    public function test_admin_can_create_location_with_budget_year(): void
    {
        $this->actingAs($this->createAdmin())
            ->post(route('admin.locations.store'), [
                'program' => 'perluasan',
                'tahun' => 2026,
                'kabupaten' => 'Kota Bandar Lampung',
                'kecamatan' => 'Way Halim',
                'desa' => 'Desa Contoh',
                'nama_poktan' => 'Kelompok Dengan Tahun Anggaran',
                'luas_lahan_ha' => 12.5,
            ])
            ->assertRedirect(route('admin.locations.index'));

        $this->assertDatabaseHas('cocoa_locations', [
            'nama_poktan' => 'Kelompok Dengan Tahun Anggaran',
            'tahun' => 2026,
        ]);
    }

    public function test_admin_can_create_edit_delete_and_publish_locations_to_the_map(): void
    {
        $this->seed(CocoaLocationSeeder::class);
        $this->assertDatabaseCount('cocoa_locations', 314);
        $this->getJson(route('map.cocoa-locations', [
            'kabupaten' => 'Mesuji',
            'program' => 'perluasan',
        ]))
            ->assertOk()
            ->assertJsonCount(53, 'features')
            ->assertJsonPath('features.0.properties.program', 'perluasan');

        $this->getJson(route('map.cocoa-locations', [
            'kabupaten' => 'Tulang Bawang Barat',
            'program' => 'perluasan',
        ]))
            ->assertOk()
            ->assertJsonCount(45, 'features')
            ->assertJsonPath('features.0.properties.perlu_verifikasi', true)
            ->assertJsonPath('features.0.geometry.type', 'Point')
            ->assertJsonPath('features.0.geometry.coordinates.0', 105.1345777)
            ->assertJsonPath('features.0.geometry.coordinates.1', -4.600477)
            ->assertJsonPath('features.0.properties.koordinat_sumber', '-4.3614838, 105.80528')
            ->assertJsonPath('features.2.geometry.coordinates.0', 105.1560406)
            ->assertJsonPath('features.2.properties.perlu_verifikasi', true);
        $this->getJson(route('map.cocoa-locations', [
            'kabupaten' => 'Lampung Timur',
            'program' => 'peremajaan',
        ]))
            ->assertOk()
            ->assertJsonCount(42, 'features')
            ->assertJsonPath('features.0.properties.nama_poktan', 'Mahligai Jaya I')
            ->assertJsonPath('features.0.properties.perlu_verifikasi', true)
            ->assertJsonPath('features.0.geometry.type', 'Point')
            ->assertJsonPath('features.0.geometry.coordinates.0', 105.789868)
            ->assertJsonPath('features.0.geometry.coordinates.1', -5.349081);
        $lampungTengah = $this->getJson(route('map.cocoa-locations', [
            'kabupaten' => 'Lampung Tengah',
            'program' => 'perluasan',
        ]))
            ->assertOk()
            ->assertJsonCount(64, 'features')
            ->assertJsonPath('features.0.properties.nama_poktan', 'Binangun I')
            ->assertJsonPath('features.0.properties.luas_lahan_ha', 4)
            ->assertJsonPath('features.0.properties.varietas_benih', 'MCC 02')
            ->assertJsonPath('features.0.properties.perlu_verifikasi', false)
            ->assertJsonPath('features.38.properties.koordinat_sumber', '-4.772769, 106.58475')
            ->assertJsonPath('features.38.properties.perlu_verifikasi', true);
        $this->assertSame(39, CocoaLocation::query()
            ->where('kabupaten', 'Lampung Tengah')
            ->where('program', 'perluasan')
            ->where('perlu_verifikasi', false)
            ->count());
        $this->assertSame(25, CocoaLocation::query()
            ->where('kabupaten', 'Lampung Tengah')
            ->where('program', 'perluasan')
            ->where('perlu_verifikasi', true)
            ->count());
        $this->assertSame(
            500.0,
            array_sum(array_column(array_column($lampungTengah->json('features'), 'properties'), 'luas_lahan_ha'))
        );
        $this->assertSame(45, CocoaLocation::query()
            ->where('kabupaten', 'Tulang Bawang Barat')
            ->whereNotNull('latitude')
            ->count());
        $this->assertSame(23, CocoaLocation::query()
            ->where('kabupaten', 'Tulang Bawang Barat')
            ->where('perlu_verifikasi', true)
            ->count());

        $this->actingAs($this->createAdmin());
        $this->get(route('admin.locations.index'))
            ->assertOk()
            ->assertSee('Data lokasi kakao');
        $this->get(route('admin.locations.create'))
            ->assertOk()
            ->assertSee('Tambah lokasi kakao')
            ->assertSee('coordinate-map')
            ->assertSee('Klik lokasi yang tepat pada peta')
            ->assertSee('administrative-map-status')
            ->assertSee('desa-select')
            ->assertSee('Pilih kabupaten/kota')
            ->assertSee('Way Halim');

        $data = [
            'program' => 'perluasan',
            'tahun' => 2026,
            'kabupaten' => 'Kota Bandar Lampung',
            'kecamatan' => 'Way Halim',
            'desa' => 'Desa Contoh',
            'nama_poktan' => 'Kelompok Contoh',
            'luas_lahan_ha' => 12.5,
            'jumlah_benih_batang' => 12500,
            'varietas_benih' => 'MCC 02',
            'hok' => 162,
            'latitude' => -4.1234,
            'longitude' => 105.2345,
        ];

        $this->post(route('admin.locations.store'), $data)
            ->assertRedirect(route('admin.locations.index'));

        $location = CocoaLocation::query()->where('nama_poktan', 'Kelompok Contoh')->firstOrFail();
        $this->assertDatabaseHas('cocoa_locations', [
            'id' => $location->id,
            'luas_lahan_ha' => 12.5,
        ]);
        $this->get(route('admin.locations.edit', $location))
            ->assertOk()
            ->assertSee('Ubah lokasi kakao');

        $this->getJson(route('map.cocoa-locations', [
            'kabupaten' => 'Kota Bandar Lampung',
            'program' => 'perluasan',
        ]))
            ->assertOk()
            ->assertJsonPath('features.0.properties.nama_poktan', 'Kelompok Contoh')
            ->assertJsonPath('features.0.geometry.coordinates.0', 105.2345);

        $this->put(route('admin.locations.update', $location), [...$data, 'nama_poktan' => 'Kelompok Diperbarui'])
            ->assertRedirect(route('admin.locations.index'));
        $this->assertDatabaseHas('cocoa_locations', [
            'id' => $location->id,
            'nama_poktan' => 'Kelompok Diperbarui',
        ]);

        $this->delete(route('admin.locations.destroy', $location))
            ->assertRedirect(route('admin.locations.index'));
        $this->assertDatabaseMissing('cocoa_locations', ['id' => $location->id]);
    }

    public function test_admin_cannot_save_only_one_coordinate(): void
    {
        $this->actingAs($this->createAdmin());

        $this->from(route('admin.locations.create'))
            ->post(route('admin.locations.store'), [
                'program' => 'perluasan',
                'kabupaten' => 'Kota Bandar Lampung',
                'kecamatan' => 'Way Halim',
                'desa' => 'Desa Contoh',
                'nama_poktan' => 'Kelompok Contoh',
                'luas_lahan_ha' => 10,
                'latitude' => -4.1,
            ])
            ->assertRedirect(route('admin.locations.create'))
            ->assertSessionHasErrors('longitude');

        $this->assertDatabaseCount('cocoa_locations', 0);
    }

    public function test_subdistrict_must_belong_to_the_selected_district(): void
    {
        $this->actingAs($this->createAdmin());

        $this->from(route('admin.locations.create'))
            ->post(route('admin.locations.store'), [
                'program' => 'perluasan',
                'kabupaten' => 'Kota Bandar Lampung',
                'kecamatan' => 'Natar',
                'desa' => 'Desa Contoh',
                'nama_poktan' => 'Kelompok Contoh',
                'luas_lahan_ha' => 10,
            ])
            ->assertRedirect(route('admin.locations.create'))
            ->assertSessionHasErrors('kecamatan');

        $this->assertDatabaseCount('cocoa_locations', 0);
    }

    public function test_legacy_location_import_is_idempotent_and_preserves_deletions(): void
    {
        $this->seed(CocoaLocationSeeder::class);

        $location = CocoaLocation::query()->firstOrFail();
        $location->delete();

        $this->seed(CocoaLocationSeeder::class);

        $this->assertDatabaseCount('cocoa_locations', 313);
    }

    public function test_only_admin_accounts_can_log_in_to_the_management_area(): void
    {
        $admin = $this->createAdmin();

        $this->post(route('login.store'), [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect(route('admin.locations.index'));
        $this->assertAuthenticatedAs($admin);
        $this->get(route('map'))
            ->assertOk()
            ->assertSee('+ Tambah titik')
            ->assertSee('Kelola lokasi')
            ->assertSee('Runtun waktu')
            ->assertSee('Digitasi Blok Kebun (QGIS)')
            ->assertSee('Kakao · Tulang Bawang Barat')
            ->assertSee('Kakao · Lampung Timur')
            ->assertSee('Kakao · Lampung Tengah')
            ->assertSee('lampung-tengah-expansion-sites-toggle');

        $this->post(route('logout'))->assertRedirect(route('map'));
        $this->assertGuest();

        $regularUser = User::factory()->create();
        $this->post(route('login.store'), [
            'email' => $regularUser->email,
            'password' => 'password',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    private function createAdmin(): User
    {
        $admin = User::factory()->create();
        $admin->is_admin = true;
        $admin->save();

        return $admin;
    }
}

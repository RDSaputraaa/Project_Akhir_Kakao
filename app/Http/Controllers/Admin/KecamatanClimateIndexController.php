<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KecamatanClimateIndex;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KecamatanClimateIndexController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'periode' => ['nullable', 'string', 'max:20'],
            'kabupaten' => ['nullable', 'string', 'max:255'],
        ]);

        $records = KecamatanClimateIndex::query()
            ->when($filters['q'] ?? null, fn ($query, string $search) => $query->where('kecamatan', 'like', "%{$search}%"))
            ->when($filters['periode'] ?? null, fn ($query, string $periode) => $query->where('periode', $periode))
            ->when($filters['kabupaten'] ?? null, fn ($query, string $kabupaten) => $query->where('kabupaten', $kabupaten))
            ->orderByDesc('periode')
            ->orderBy('kabupaten')
            ->orderBy('kecamatan')
            ->paginate(25)
            ->withQueryString();

        $periodes = KecamatanClimateIndex::query()->select('periode')->distinct()->orderByDesc('periode')->pluck('periode');
        $districts = KecamatanClimateIndex::query()->select('kabupaten')->distinct()->orderBy('kabupaten')->pluck('kabupaten');

        return view('admin.climate.index', compact('records', 'periodes', 'districts', 'filters'));
    }

    public function create(): View
    {
        return view('admin.climate.create', [
            'kecamatanCatalog' => $this->kecamatanCatalog(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        KecamatanClimateIndex::create($data);

        return redirect()
            ->route('admin.climate.index', ['periode' => $data['periode']])
            ->with('status', "Data periode {$data['periode']} untuk {$data['kecamatan']} berhasil ditambahkan.")
            ->with('map_url', route('map', [
                'thematic' => $data['ndvi'] !== null ? 'p2' : 'p3',
                'periode' => $data['periode'],
            ]));
    }

    public function edit(KecamatanClimateIndex $climateIndex): View
    {
        return view('admin.climate.edit', [
            'record' => $climateIndex,
            'kecamatanCatalog' => $this->kecamatanCatalog(),
        ]);
    }

    public function update(Request $request, KecamatanClimateIndex $climateIndex): RedirectResponse
    {
        $data = $this->validatedData($request, $climateIndex);
        $climateIndex->update($data);

        return redirect()
            ->route('admin.climate.index', ['periode' => $data['periode']])
            ->with('status', "Data periode {$data['periode']} untuk {$data['kecamatan']} berhasil diperbarui.")
            ->with('map_url', route('map', [
                'thematic' => $data['ndvi'] !== null ? 'p2' : 'p3',
                'periode' => $data['periode'],
            ]));
    }

    public function destroy(KecamatanClimateIndex $climateIndex): RedirectResponse
    {
        $climateIndex->delete();

        return redirect()->route('admin.climate.index')->with('status', 'Data runtun waktu berhasil dihapus.');
    }

    private function validatedData(Request $request, ?KecamatanClimateIndex $ignore = null): array
    {
        $catalog = $this->kecamatanCatalog();
        $flatByCode = [];
        foreach ($catalog as $kabupaten => $items) {
            foreach ($items as $item) {
                $flatByCode[$item['kode_kecamatan']] = $item;
            }
        }

        $validated = $request->validate([
            'kode_kecamatan' => [
                'required',
                'string',
                'max:20',
                Rule::in(array_keys($flatByCode)),
            ],
            'periode' => [
                'required',
                'string',
                'regex:/^\d{4}-(0[1-9]|1[0-2])$/',
                Rule::unique('kecamatan_climate_indices', 'periode')
                    ->where(fn ($query) => $query->where('kode_kecamatan', $request->input('kode_kecamatan')))
                    ->ignore($ignore?->id),
            ],
            'ndvi' => ['nullable', 'numeric', 'between:-1,1', 'required_without:chirps'],
            'chirps' => ['nullable', 'numeric', 'min:0', 'max:5000', 'required_without:ndvi'],
            'sumber_data' => ['nullable', 'string', 'max:255'],
        ], [
            'periode.regex' => 'Format periode harus YYYY-MM, misalnya 2026-11.',
            'periode.unique' => 'Data untuk kecamatan dan periode tersebut sudah ada.',
            'ndvi.required_without' => 'Isi minimal salah satu nilai NDVI atau CHIRPS.',
            'chirps.required_without' => 'Isi minimal salah satu nilai NDVI atau CHIRPS.',
        ]);

        $meta = $flatByCode[$validated['kode_kecamatan']];

        return [
            'kode_kabupaten' => $meta['kode_kabupaten'],
            'kode_kecamatan' => $meta['kode_kecamatan'],
            'kabupaten' => $meta['kabupaten'],
            'kecamatan' => $meta['kecamatan'],
            'periode' => $validated['periode'],
            'ndvi' => isset($validated['ndvi']) && $validated['ndvi'] !== '' ? round((float) $validated['ndvi'], 4) : null,
            'chirps' => isset($validated['chirps']) && $validated['chirps'] !== '' ? round((float) $validated['chirps'], 2) : null,
            'sumber_data' => ($validated['sumber_data'] ?? null) ?: 'Input Admin WebGIS',
        ];
    }

    private function kecamatanCatalog(): array
    {
        $files = glob(public_path('data/kecamatan/*.geojson.gz')) ?: [];
        $catalog = [];

        foreach ($files as $file) {
            $decoded = gzdecode((string) file_get_contents($file));
            if ($decoded === false) {
                continue;
            }
            $geojson = json_decode($decoded, true);
            foreach ($geojson['features'] ?? [] as $feature) {
                $props = $feature['properties'] ?? [];
                $kabupaten = (string) ($props['kabupaten'] ?? '');
                $kecamatan = (string) ($props['nama'] ?? '');
                $kodeKab = (string) ($props['kode_kabupaten'] ?? '');
                $kodeKec = (string) ($props['kode_kecamatan'] ?? '');

                if ($kabupaten === '' || $kecamatan === '' || $kodeKec === '') {
                    continue;
                }

                $catalog[$kabupaten][] = [
                    'kode_kabupaten' => $kodeKab,
                    'kode_kecamatan' => $kodeKec,
                    'kabupaten' => $kabupaten,
                    'kecamatan' => $kecamatan,
                ];
            }
        }

        ksort($catalog);
        foreach ($catalog as &$items) {
            usort($items, static fn (array $a, array $b) => strcmp($a['kecamatan'], $b['kecamatan']));
        }

        return $catalog;
    }
}

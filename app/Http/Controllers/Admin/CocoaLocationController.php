<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CocoaLocation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CocoaLocationController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'program' => ['nullable', Rule::in(['peremajaan', 'perluasan'])],
            'kabupaten' => ['nullable', 'string', 'max:255'],
        ]);

        $locations = CocoaLocation::query()
            ->when($filters['q'] ?? null, function ($query, string $search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('nama_poktan', 'like', "%{$search}%")
                        ->orWhere('desa', 'like', "%{$search}%")
                        ->orWhere('kecamatan', 'like', "%{$search}%");
                });
            })
            ->when($filters['program'] ?? null, fn ($query, string $program) => $query->where('program', $program))
            ->when($filters['kabupaten'] ?? null, fn ($query, string $kabupaten) => $query->where('kabupaten', $kabupaten))
            ->orderBy('kabupaten')
            ->orderBy('kecamatan')
            ->orderBy('nama_poktan')
            ->paginate(20)
            ->withQueryString();

        $districts = CocoaLocation::query()->select('kabupaten')->distinct()->orderBy('kabupaten')->pluck('kabupaten');

        return view('admin.locations.index', compact('locations', 'districts', 'filters'));
    }

    public function create(): View
    {
        return view('admin.locations.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        CocoaLocation::create($data);

        return redirect()->route('admin.locations.index')->with('status', 'Lokasi kakao berhasil ditambahkan.');
    }

    public function edit(CocoaLocation $cocoaLocation): View
    {
        return view('admin.locations.edit', ['location' => $cocoaLocation]);
    }

    public function update(Request $request, CocoaLocation $cocoaLocation): RedirectResponse
    {
        $cocoaLocation->update($this->validatedData($request));

        return redirect()->route('admin.locations.index')->with('status', 'Lokasi kakao berhasil diperbarui.');
    }

    public function destroy(CocoaLocation $cocoaLocation): RedirectResponse
    {
        $cocoaLocation->delete();

        return redirect()->route('admin.locations.index')->with('status', 'Lokasi kakao berhasil dihapus.');
    }

    private function validatedData(Request $request): array
    {
        $data = $request->validate([
            'program' => ['required', Rule::in(['peremajaan', 'perluasan'])],
            'kabupaten' => ['required', 'string', 'max:255'],
            'kecamatan' => ['required', 'string', 'max:255'],
            'desa' => ['required', 'string', 'max:255'],
            'nama_poktan' => ['required', 'string', 'max:255'],
            'luas_lahan_ha' => ['required', 'numeric', 'min:0.001', 'max:9999999999.999'],
            'jumlah_benih_batang' => ['nullable', 'integer', 'min:0', 'max:4294967295'],
            'varietas_benih' => ['nullable', 'string', 'max:255'],
            'hok' => ['nullable', 'numeric', 'min:0', 'max:9999999999.999'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90', 'required_with:longitude'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180', 'required_with:latitude'],
            'koordinat_sumber' => ['nullable', 'string', 'max:255'],
            'catatan_koordinat' => ['nullable', 'string', 'max:2000'],
            'sumber_dokumen' => ['nullable', 'string', 'max:255'],
        ]);

        $data['perlu_verifikasi'] = $request->boolean('perlu_verifikasi');

        return $data;
    }
}

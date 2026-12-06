<?php

namespace App\Http\Controllers;

use App\Models\CocoaLocation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MapCocoaLocationController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'kabupaten' => ['sometimes', 'required_with:program', 'string', 'max:255'],
            'program' => ['sometimes', 'required_with:kabupaten', Rule::in(['peremajaan', 'perluasan'])],
            'tahun' => ['sometimes', 'integer', 'min:2000', 'max:2100'],
        ]);

        $features = CocoaLocation::query()
            ->when($filters['kabupaten'] ?? null, fn ($query, string $kabupaten) => $query->where('kabupaten', $kabupaten))
            ->when($filters['program'] ?? null, fn ($query, string $program) => $query->where('program', $program))
            ->when($filters['tahun'] ?? null, fn ($query, int $tahun) => $query->where('tahun', $tahun))
            ->orderBy('id')
            ->get()
            ->map(static function (CocoaLocation $location): array {
                $hasCoordinates = $location->latitude !== null && $location->longitude !== null;

                return [
                    'type' => 'Feature',
                    'properties' => [
                        'id' => $location->id,
                        'nama_poktan' => $location->nama_poktan,
                        'kabupaten' => $location->kabupaten,
                        'program' => $location->program,
                        'tahun' => $location->tahun,
                        'kecamatan' => $location->kecamatan,
                        'desa' => $location->desa,
                        'luas_lahan_ha' => $location->luas_lahan_ha,
                        'jumlah_benih_batang' => $location->jumlah_benih_batang,
                        'varietas_benih' => $location->varietas_benih,
                        'hok' => $location->hok,
                        'latitude' => $location->latitude,
                        'longitude' => $location->longitude,
                        'koordinat_sumber' => $location->koordinat_sumber,
                        'catatan_koordinat' => $location->catatan_koordinat,
                        'perlu_verifikasi' => $location->perlu_verifikasi,
                    ],
                    'geometry' => $hasCoordinates
                        ? [
                            'type' => 'Point',
                            'coordinates' => [$location->longitude, $location->latitude],
                        ]
                        : null,
                ];
            });

        return response()->json([
            'type' => 'FeatureCollection',
            'features' => $features,
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\KecamatanClimateIndex;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MapClimateIndexController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $periodes = KecamatanClimateIndex::query()
            ->select('periode')
            ->distinct()
            ->orderBy('periode')
            ->pluck('periode')
            ->values();

        $latestNdviPeriode = KecamatanClimateIndex::query()
            ->whereNotNull('ndvi')
            ->max('periode');

        $latestChirpsPeriode = KecamatanClimateIndex::query()
            ->whereNotNull('chirps')
            ->max('periode');

        $requestedPeriode = $request->query('periode');
        $activePeriode = is_string($requestedPeriode) && $periodes->contains($requestedPeriode)
            ? $requestedPeriode
            : ($latestNdviPeriode ?? $periodes->last() ?? null);

        if ($activePeriode === null) {
            return response()->json([
                'periodes' => [],
                'active_periode' => null,
                'latest_ndvi_periode' => null,
                'latest_chirps_periode' => null,
                'by_kecamatan' => new \stdClass(),
                'by_kabupaten' => new \stdClass(),
            ]);
        }

        $rows = KecamatanClimateIndex::query()
            ->where('periode', $activePeriode)
            ->orderBy('kode_kecamatan')
            ->get();

        $byKecamatan = [];
        $kabAgg = [];

        foreach ($rows as $row) {
            $byKecamatan[$row->kode_kecamatan] = [
                'kode_kecamatan' => $row->kode_kecamatan,
                'kode_kabupaten' => $row->kode_kabupaten,
                'kabupaten' => $row->kabupaten,
                'kecamatan' => $row->kecamatan,
                'ndvi' => $row->ndvi,
                'chirps' => $row->chirps,
                'sumber_data' => $row->sumber_data,
            ];

            if (! isset($kabAgg[$row->kode_kabupaten])) {
                $kabAgg[$row->kode_kabupaten] = [
                    'kode_kabupaten' => $row->kode_kabupaten,
                    'kabupaten' => $row->kabupaten,
                    'ndvi_sum' => 0.0,
                    'ndvi_count' => 0,
                    'chirps_sum' => 0.0,
                    'chirps_count' => 0,
                ];
            }

            if ($row->ndvi !== null) {
                $kabAgg[$row->kode_kabupaten]['ndvi_sum'] += $row->ndvi;
                $kabAgg[$row->kode_kabupaten]['ndvi_count']++;
            }
            if ($row->chirps !== null) {
                $kabAgg[$row->kode_kabupaten]['chirps_sum'] += $row->chirps;
                $kabAgg[$row->kode_kabupaten]['chirps_count']++;
            }
        }

        $byKabupaten = [];
        foreach ($kabAgg as $kodeKab => $agg) {
            $byKabupaten[$kodeKab] = [
                'kode_kabupaten' => $kodeKab,
                'kabupaten' => $agg['kabupaten'],
                'ndvi' => $agg['ndvi_count'] > 0 ? round($agg['ndvi_sum'] / $agg['ndvi_count'], 4) : null,
                'chirps' => $agg['chirps_count'] > 0 ? round($agg['chirps_sum'] / $agg['chirps_count'], 2) : null,
                'kecamatan_count' => max($agg['ndvi_count'], $agg['chirps_count']),
            ];
        }

        return response()->json([
            'periodes' => $periodes,
            'active_periode' => $activePeriode,
            'latest_ndvi_periode' => $latestNdviPeriode,
            'latest_chirps_periode' => $latestChirpsPeriode,
            'by_kecamatan' => $byKecamatan,
            'by_kabupaten' => $byKabupaten,
        ]);
    }
}

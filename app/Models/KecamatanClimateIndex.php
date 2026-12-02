<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KecamatanClimateIndex extends Model
{
    protected $fillable = [
        'kode_kabupaten',
        'kode_kecamatan',
        'kabupaten',
        'kecamatan',
        'periode',
        'ndvi',
        'chirps',
        'sumber_data',
    ];

    protected function casts(): array
    {
        return [
            'ndvi' => 'float',
            'chirps' => 'float',
        ];
    }
}

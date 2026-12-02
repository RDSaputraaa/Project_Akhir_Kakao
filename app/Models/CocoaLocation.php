<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CocoaLocation extends Model
{
    protected $fillable = [
        'program',
        'kabupaten',
        'kecamatan',
        'desa',
        'nama_poktan',
        'luas_lahan_ha',
        'jumlah_benih_batang',
        'varietas_benih',
        'hok',
        'latitude',
        'longitude',
        'koordinat_sumber',
        'catatan_koordinat',
        'perlu_verifikasi',
        'sumber_dokumen',
        'source_key',
    ];

    protected function casts(): array
    {
        return [
            'luas_lahan_ha' => 'float',
            'jumlah_benih_batang' => 'integer',
            'hok' => 'integer',
            'latitude' => 'float',
            'longitude' => 'float',
            'perlu_verifikasi' => 'boolean',
        ];
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CocoaLocation extends Model
{
    protected $fillable = [
        'program',
        'tahun',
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
            'tahun' => 'integer',
            'luas_lahan_ha' => 'float',
            'jumlah_benih_batang' => 'integer',
            'hok' => 'float',
            'latitude' => 'float',
            'longitude' => 'float',
            'perlu_verifikasi' => 'boolean',
        ];
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProduksiKakao extends Model
{
    use HasFactory;

    protected $table = 'produksi_kakao';

    protected $fillable = [
        'kecamatan_id',
        'tahun',
        'luas_tanam_ha',
        'luas_panen_ha',
        'produksi_ton',
        'sumber_data',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tahun' => 'integer',
            'luas_tanam_ha' => 'decimal:2',
            'luas_panen_ha' => 'decimal:2',
            'produksi_ton' => 'decimal:2',
        ];
    }

    public function kecamatan(): BelongsTo
    {
        return $this->belongsTo(Kecamatan::class);
    }
}

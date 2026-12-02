<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kecamatan extends Model
{
    use HasFactory;

    protected $table = 'kecamatan';

    protected $fillable = [
        'kode_kecamatan',
        'nama',
        'kabupaten',
        'provinsi',
    ];

    public function produksiKakao(): HasMany
    {
        return $this->hasMany(ProduksiKakao::class);
    }
}

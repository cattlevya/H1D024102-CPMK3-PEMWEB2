<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ruangan extends Model
{
    protected $fillable = ['nama', 'tipe', 'kapasitas', 'lokasi', 'deskripsi', 'foto'];

    protected $casts = [
        'foto' => 'array',
        'kapasitas' => 'integer',
    ];

    public function fasilitas(): HasMany
    {
        return $this->hasMany(Fasilitas::class);
    }

    public function reservasi(): HasMany
    {
        return $this->hasMany(Reservasi::class);
    }

    /** Daftar nama fasilitas sebagai array string (mempermudah view). */
    public function getFasilitasListAttribute(): array
    {
        return $this->fasilitas->pluck('nama_fasilitas')->all();
    }
}

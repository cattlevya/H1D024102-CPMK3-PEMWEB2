<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Fasilitas extends Model
{
    /** Eloquent meng-pluralisasi jadi "fasilitas" yang salah; pin nama tabel. */
    protected $table = 'fasilitas';

    protected $fillable = ['ruangan_id', 'nama_fasilitas'];

    public function ruangan(): BelongsTo
    {
        return $this->belongsTo(Ruangan::class);
    }
}

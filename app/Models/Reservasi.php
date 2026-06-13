<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservasi extends Model
{
    protected $fillable = [
        'ruangan_id', 'user_id', 'tanggal', 'jam_mulai', 'jam_selesai', 'status', 'keterangan',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function ruangan(): BelongsTo
    {
        return $this->belongsTo(Ruangan::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** "HH:MM" (kolom time mengembalikan "HH:MM:SS"). */
    public function jam(string $field): string
    {
        return substr((string) $this->{$field}, 0, 5);
    }

    /**
     * Reservasi yang bentrok dengan rentang waktu pada ruangan & tanggal tertentu.
     * Hanya status disetujui yang dianggap mengunci slot (sesuai prototipe).
     */
    public function scopeBentrok(Builder $q, int $ruanganId, string $tanggal, string $mulai, string $selesai): Builder
    {
        return $q->where('ruangan_id', $ruanganId)
            ->whereDate('tanggal', $tanggal)
            ->where('status', 'disetujui')
            ->where('jam_mulai', '<', $selesai)
            ->where('jam_selesai', '>', $mulai);
    }
}

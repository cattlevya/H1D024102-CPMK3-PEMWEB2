<?php

namespace App\Livewire;

use App\Models\Reservasi;
use App\Models\Ruangan;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('components.layouts.app')]
#[Title('RuangKita — Jadwal Harian')]
class JadwalHarian extends Component
{
    #[Url(as: 'ruangan')]
    public ?int $ruangan_id = null;

    public string $tanggal = '2026-06-12';

    public function mount(): void
    {
        // default ke ruangan pertama bila belum dipilih
        $this->ruangan_id ??= Ruangan::orderBy('id')->value('id');
    }

    private function toMin(string $t): int
    {
        [$h, $m] = array_map('intval', explode(':', $t));
        return $h * 60 + $m;
    }

    public function render()
    {
        $board = request()->query('board') === '1';

        $resv = Reservasi::where('ruangan_id', $this->ruangan_id)
            ->whereDate('tanggal', $this->tanggal)
            ->where('status', '!=', 'ditolak')
            ->get();

        $rows = [];
        $free = $pend = $book = 0;

        for ($h = 7; $h <= 20; $h++) {
            $jam = sprintf('%02d:00', $h);
            $start = $h * 60;
            $end = $start + 60;

            $hit = $resv->first(function ($b) use ($start, $end) {
                return $start < $this->toMin($b->jam('jam_selesai'))
                    && $end > $this->toMin($b->jam('jam_mulai'));
            });

            if (! $hit) {
                $free++;
                $rows[] = ['jam' => $jam, 'cls' => 'free', 'st' => 'TERSEDIA', 'note' => $board ? 'Kosong' : 'klik untuk pesan'];
            } elseif ($hit->status === 'disetujui') {
                $book++;
                $rows[] = ['jam' => $jam, 'cls' => 'booked', 'st' => 'TERPAKAI', 'note' => $hit->keterangan];
            } else {
                $pend++;
                $rows[] = ['jam' => $jam, 'cls' => 'pending', 'st' => 'MENUNGGU', 'note' => $hit->keterangan];
            }
        }

        return view('livewire.jadwal-harian', [
            'rooms' => Ruangan::orderBy('id')->get(),
            'rows' => $rows,
            'board' => $board,
            'counts' => compact('free', 'pend', 'book'),
        ]);
    }
}

<?php

namespace App\Livewire;

use App\Models\Reservasi;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('components.layouts.app')]
#[Title('RuangKita — Reservasi Saya')]
class ReservasiSaya extends Component
{
    #[Url(keep: true)]
    public ?string $embed = null;
    public function batal(int $id): void
    {
        $resv = Reservasi::where('id', $id)
            ->where('user_id', auth()->id())
            ->where('status', 'menunggu')
            ->first();

        if ($resv) {
            $resv->delete();
            $this->dispatch('toast', message: 'Reservasi dibatalkan.', type: 'warn');
        }
    }

    public function render()
    {
        $mine = Reservasi::with('ruangan')
            ->where('user_id', auth()->id())
            ->orderByDesc('tanggal')
            ->get();

        return view('livewire.reservasi-saya', [
            'mine' => $mine,
            'counts' => [
                'ok' => $mine->where('status', 'disetujui')->count(),
                'wait' => $mine->where('status', 'menunggu')->count(),
                'no' => $mine->where('status', 'ditolak')->count(),
            ],
        ]);
    }
}

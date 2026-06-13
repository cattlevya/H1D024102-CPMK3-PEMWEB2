<?php

namespace App\Livewire;

use App\Models\Ruangan;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('components.layouts.app')]
#[Title('RuangKita — Jelajah Ruangan')]
class RuanganFilter extends Component
{
    #[Url(keep: true)]
    public ?string $embed = null;

    #[Url(as: 'q')]
    public string $q = '';

    #[Url]
    public string $tipe = '';

    #[Url]
    public int $kapasitas = 0;

    public ?int $detailId = null;

    public function openDetail(int $id): void
    {
        $this->detailId = $id;
    }

    public function closeDetail(): void
    {
        $this->detailId = null;
    }

    public function render()
    {
        $rooms = Ruangan::with('fasilitas')
            ->when($this->q !== '', fn ($query) => $query->where('nama', 'like', '%'.$this->q.'%'))
            ->when($this->tipe !== '', fn ($query) => $query->where('tipe', $this->tipe))
            ->when($this->kapasitas > 0, fn ($query) => $query->where('kapasitas', '>=', $this->kapasitas))
            ->orderBy('id')
            ->get();

        $detail = $this->detailId ? Ruangan::with('fasilitas')->find($this->detailId) : null;

        $stats = [
            'total' => Ruangan::count(),
            'kelas' => Ruangan::where('tipe', 'kelas')->count(),
            'lab' => Ruangan::where('tipe', 'lab')->count(),
            'menunggu' => \App\Models\Reservasi::where('status', 'menunggu')->count(),
        ];

        return view('livewire.ruangan-filter', compact('rooms', 'detail', 'stats'));
    }
}

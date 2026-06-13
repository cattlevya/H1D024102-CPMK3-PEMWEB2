<?php

namespace App\Livewire;

use App\Models\Reservasi;
use App\Models\Ruangan;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('components.layouts.app')]
#[Title('RuangKita — Form Reservasi')]
class ReservasiForm extends Component
{
    #[Url(keep: true)]
    public ?string $embed = null;

    #[Url(as: 'ruangan')]
    public ?int $ruangan_id = null;

    public string $tanggal = '2026-06-12';
    public string $jam_mulai = '07:00';
    public string $jam_selesai = '08:00';
    public string $keterangan = '';

    /** Daftar jam operasional 07:00–21:00. */
    public function jamList(): array
    {
        $jam = [];
        for ($h = 7; $h <= 21; $h++) {
            $jam[] = sprintf('%02d:00', $h);
        }
        return $jam;
    }

    private function toMin(string $t): int
    {
        [$h, $m] = array_map('intval', explode(':', $t));
        return $h * 60 + $m;
    }

    /** Reservasi disetujui yang mengunci slot pada pilihan saat ini. */
    private function bookedForSelection()
    {
        if (! $this->ruangan_id || ! $this->tanggal) {
            return collect();
        }

        return Reservasi::where('ruangan_id', $this->ruangan_id)
            ->whereDate('tanggal', $this->tanggal)
            ->where('status', 'disetujui')
            ->orderBy('jam_mulai')
            ->get();
    }

    /**
     * Status konflik realtime (dipanggil di render setiap properti berubah —
     * setara updatedJamMulai() pada konsep Livewire).
     * @return array{state:string, msg:string}
     */
    private function conflictState(): array
    {
        if (! $this->ruangan_id || ! $this->tanggal) {
            return ['state' => 'none', 'msg' => ''];
        }
        $s = $this->toMin($this->jam_mulai);
        $e = $this->toMin($this->jam_selesai);
        if ($e <= $s) {
            return ['state' => 'bad', 'msg' => 'JAM SELESAI HARUS SETELAH JAM MULAI'];
        }
        $bentrok = $this->bookedForSelection()->contains(function ($b) use ($s, $e) {
            $bs = $this->toMin($b->jam('jam_mulai'));
            $be = $this->toMin($b->jam('jam_selesai'));
            return $s < $be && $e > $bs; // overlap
        });

        return $bentrok
            ? ['state' => 'bad', 'msg' => 'SLOT WAKTU INI SUDAH TERPAKAI']
            : ['state' => 'ok', 'msg' => 'SLOT TERSEDIA — SILAKAN LANJUT'];
    }

    public function simpan()
    {
        $this->validate([
            'ruangan_id' => 'required|exists:ruangans,id',
            'tanggal' => 'required|date',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
            'keterangan' => 'nullable|string|max:255',
        ], [
            'ruangan_id.required' => 'Pilih ruangan dulu.',
        ]);

        if ($this->toMin($this->jam_selesai) <= $this->toMin($this->jam_mulai)) {
            $this->addError('jam_selesai', 'Jam selesai harus setelah jam mulai.');
            return;
        }

        if ($this->conflictState()['state'] === 'bad') {
            $this->dispatch('toast', message: 'Tidak bisa kirim: slot bentrok.', type: 'bad');
            return;
        }

        Reservasi::create([
            'ruangan_id' => $this->ruangan_id,
            'user_id' => auth()->id(),
            'tanggal' => $this->tanggal,
            'jam_mulai' => $this->jam_mulai,
            'jam_selesai' => $this->jam_selesai,
            'status' => 'menunggu',
            'keterangan' => $this->keterangan ?: '—',
        ]);

        session()->flash('toast', 'Reservasi diajukan! Status: MENUNGGU.');

        $embedQuery = $this->embed === '1' ? ['embed' => '1'] : [];
        return $this->redirect(route('reservasi-saya', $embedQuery), navigate: false);
    }

    public function render()
    {
        $room = $this->ruangan_id ? Ruangan::with('fasilitas')->find($this->ruangan_id) : null;

        return view('livewire.reservasi-form', [
            'rooms' => Ruangan::orderBy('id')->get(),
            'room' => $room,
            'booked' => $this->bookedForSelection(),
            'conflict' => $this->conflictState(),
            'jamList' => $this->jamList(),
        ]);
    }
}

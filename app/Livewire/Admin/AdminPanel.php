<?php

namespace App\Livewire\Admin;

use App\Models\Fasilitas;
use App\Models\Reservasi;
use App\Models\Ruangan;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.bare')]
#[Title('RuangKita — Panel Admin')]
class AdminPanel extends Component
{
    public string $tab = 'overview';

    // ----- Room modal state -----
    public bool $showRoomModal = false;
    public ?int $editingId = null;
    public string $r_nama = '';
    public string $r_tipe = 'kelas';
    public ?int $r_kapasitas = null;
    public string $r_lokasi = '';
    public string $r_deskripsi = '';
    public array $facilDraft = [];
    public string $facilInput = '';
    public array $photoDraft = [];
    public string $photoInput = '';

    public function setTab(string $tab): void
    {
        $this->tab = $tab;
    }

    // ---------- ROOMS CRUD ----------
    public function openRoomForm(?int $id = null): void
    {
        $this->resetValidation();
        $this->editingId = $id;
        if ($id) {
            $r = Ruangan::with('fasilitas')->findOrFail($id);
            $this->r_nama = $r->nama;
            $this->r_tipe = $r->tipe;
            $this->r_kapasitas = $r->kapasitas;
            $this->r_lokasi = $r->lokasi;
            $this->r_deskripsi = $r->deskripsi ?? '';
            $this->facilDraft = $r->fasilitas_list;
            $this->photoDraft = $r->foto ?? [];
        } else {
            $this->r_nama = '';
            $this->r_tipe = 'kelas';
            $this->r_kapasitas = null;
            $this->r_lokasi = '';
            $this->r_deskripsi = '';
            $this->facilDraft = [];
            $this->photoDraft = [];
        }
        $this->facilInput = '';
        $this->photoInput = '';
        $this->showRoomModal = true;
    }

    public function closeRoomModal(): void
    {
        $this->showRoomModal = false;
    }

    public function addFacil(): void
    {
        $v = trim($this->facilInput);
        if ($v !== '') {
            $this->facilDraft[] = $v;
            $this->facilInput = '';
        }
    }

    public function removeFacil(int $i): void
    {
        unset($this->facilDraft[$i]);
        $this->facilDraft = array_values($this->facilDraft);
    }

    public function addPhoto(): void
    {
        $v = trim($this->photoInput);
        if ($v !== '') {
            $this->photoDraft[] = $v;
            $this->photoInput = '';
        }
    }

    public function removePhoto(int $i): void
    {
        unset($this->photoDraft[$i]);
        $this->photoDraft = array_values($this->photoDraft);
    }

    public function saveRoom(): void
    {
        $this->validate([
            'r_nama' => 'required|string|max:255',
            'r_tipe' => 'required|in:kelas,lab',
            'r_kapasitas' => 'required|integer|min:1',
            'r_lokasi' => 'nullable|string|max:255',
            'r_deskripsi' => 'nullable|string',
        ], [
            'r_nama.required' => 'Nama wajib diisi.',
            'r_kapasitas.required' => 'Kapasitas harus angka > 0.',
            'r_kapasitas.min' => 'Kapasitas harus angka > 0.',
        ]);

        $payload = [
            'nama' => $this->r_nama,
            'tipe' => $this->r_tipe,
            'kapasitas' => $this->r_kapasitas,
            'lokasi' => $this->r_lokasi ?: '—',
            'deskripsi' => $this->r_deskripsi,
            'foto' => $this->photoDraft ?: null,
        ];

        if ($this->editingId) {
            $r = Ruangan::findOrFail($this->editingId);
            $r->update($payload);
            $msg = 'Ruangan diperbarui.';
        } else {
            $r = Ruangan::create($payload);
            $msg = 'Ruangan ditambahkan.';
        }

        // sinkron fasilitas: hapus lama, isi ulang dari draft
        $r->fasilitas()->delete();
        foreach ($this->facilDraft as $nama) {
            $r->fasilitas()->create(['nama_fasilitas' => $nama]);
        }

        $this->showRoomModal = false;
        $this->dispatch('toast', message: $msg, type: 'ok');
    }

    public function deleteRoom(int $id): void
    {
        Ruangan::findOrFail($id)->delete();
        $this->dispatch('toast', message: 'Ruangan dihapus.', type: 'warn');
    }

    // ---------- APPROVAL ----------
    public function decide(int $id, string $status): void
    {
        $r = Reservasi::findOrFail($id);
        $r->update(['status' => $status]);
        $this->dispatch('toast',
            message: $status === 'disetujui' ? 'Reservasi disetujui.' : 'Reservasi ditolak.',
            type: $status === 'disetujui' ? 'ok' : 'bad',
        );
    }

    public function render()
    {
        return view('livewire.admin.admin-panel', [
            'rooms' => Ruangan::with('fasilitas')->orderBy('id')->get(),
            'recent' => Reservasi::with(['ruangan', 'user'])->latest('id')->take(5)->get(),
            'waiting' => Reservasi::with(['ruangan', 'user'])->where('status', 'menunggu')->get(),
            'stats' => [
                'rooms' => Ruangan::count(),
                'wait' => Reservasi::where('status', 'menunggu')->count(),
                'ok' => Reservasi::where('status', 'disetujui')->count(),
                'users' => \App\Models\User::count(),
            ],
        ]);
    }
}

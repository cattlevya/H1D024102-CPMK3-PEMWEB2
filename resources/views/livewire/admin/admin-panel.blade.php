<div>
  @if(!request()->has('embed'))
    <nav class="nav">
      <div class="brand">
        <span class="brand-mark"><i data-lucide="door-open"></i></span>
        <span class="brand-name">RUANG<b>KITA</b></span>
      </div>
      <button class="nav-toggle"><i data-lucide="menu"></i></button>
      <div class="nav-links">
        <button class="nav-link {{ $tab === 'overview' ? 'active' : '' }}" wire:click="setTab('overview')"><i data-lucide="gauge"></i> RINGKASAN</button>
        <button class="nav-link {{ $tab === 'rooms' ? 'active' : '' }}" wire:click="setTab('rooms')"><i data-lucide="building-2"></i> RUANGAN</button>
        <button class="nav-link {{ $tab === 'approval' ? 'active' : '' }}" wire:click="setTab('approval')"><i data-lucide="clipboard-check"></i> APPROVAL</button>
      </div>
      <div class="nav-user">
        <span class="avatar" style="background:var(--amber)">A</span>
        <span class="who"><b>{{ auth()->user()->name }}</b><small>ADMIN</small></span>
        <form method="POST" action="{{ route('logout') }}" style="display:inline">@csrf
          <button class="icobtn" type="submit" title="Keluar"><i data-lucide="log-out"></i></button>
        </form>
      </div>
    </nav>
  @else
    {{-- Jika di-embed (di dalam laptop), sediakan baris navigasi tab ringkas yang orisinal tanpa elemen user info/brand --}}
    <div class="nav-links" style="display:flex; justify-content:center; gap:12px; margin-bottom:20px; padding: 10px 0; border-bottom:2px dashed var(--line);">
      <button class="nav-link {{ $tab === 'overview' ? 'active' : '' }}" wire:click="setTab('overview')" style="font-family:var(--font-pixel); font-size:12px;"><i data-lucide="gauge"></i> RINGKASAN</button>
      <button class="nav-link {{ $tab === 'rooms' ? 'active' : '' }}" wire:click="setTab('rooms')" style="font-family:var(--font-pixel); font-size:12px;"><i data-lucide="building-2"></i> RUANGAN</button>
      <button class="nav-link {{ $tab === 'approval' ? 'active' : '' }}" wire:click="setTab('approval')" style="font-family:var(--font-pixel); font-size:12px;"><i data-lucide="clipboard-check"></i> APPROVAL</button>
    </div>
  @endif

  <div class="wrap">
    <div class="page-head">
      <div>
        <p class="crumb">PANEL ADMIN</p>
        <h1 class="h-xl">{{ ['overview' => 'RINGKASAN', 'rooms' => 'RUANGAN', 'approval' => 'APPROVAL'][$tab] }}</h1>
      </div>
    </div>

    {{-- ================= OVERVIEW ================= --}}
    @if ($tab === 'overview')
      <div class="grid grid-4 mb">
        <div class="card"><div class="stat ok"><span class="ic"><i data-lucide="building-2"></i></span><div><div class="num">{{ $stats['rooms'] }}</div><div class="lbl">Total Ruangan</div></div></div></div>
        <div class="card"><div class="stat warn"><span class="ic"><i data-lucide="clock"></i></span><div><div class="num">{{ $stats['wait'] }}</div><div class="lbl">Menunggu Approval</div></div></div></div>
        <div class="card"><div class="stat"><span class="ic"><i data-lucide="check-circle-2"></i></span><div><div class="num">{{ $stats['ok'] }}</div><div class="lbl">Disetujui</div></div></div></div>
        <div class="card"><div class="stat bad"><span class="ic"><i data-lucide="users"></i></span><div><div class="num">{{ $stats['users'] }}</div><div class="lbl">Total Pengguna</div></div></div></div>
      </div>
      <div class="card">
        <div class="card-head"><span class="card-title"><i data-lucide="history"></i> RESERVASI TERBARU</span></div>
        <div class="table-wrap">
          <table>
            <thead><tr><th>Ruangan</th><th>Pemohon</th><th>Tanggal</th><th>Waktu</th><th>Status</th></tr></thead>
            <tbody>
              @foreach ($recent as $r)
                <tr>
                  <td><b>{{ $r->ruangan->nama ?? '—' }}</b></td>
                  <td>{{ $r->user->name ?? '—' }}</td>
                  <td>{{ $r->tanggal->format('Y-m-d') }}</td>
                  <td><span class="tag-time">{{ $r->jam('jam_mulai') }}–{{ $r->jam('jam_selesai') }}</span></td>
                  <td><x-status-badge :status="$r->status" /></td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    @endif

    {{-- ================= ROOMS (CRUD) ================= --}}
    @if ($tab === 'rooms')
      <div class="flex between center mb wrap-it gap">
        <span class="muted">{{ $rooms->count() }} ruangan terdaftar</span>
        <button class="btn btn-primary" wire:click="openRoomForm"><i data-lucide="plus"></i> TAMBAH RUANGAN</button>
      </div>
      <div class="table-wrap">
        <table>
          <thead><tr><th>Nama</th><th>Tipe</th><th>Kapasitas</th><th>Lokasi</th><th>Fasilitas</th><th>Aksi</th></tr></thead>
          <tbody>
            @foreach ($rooms as $r)
              <tr wire:key="room-{{ $r->id }}">
                <td><b>{{ $r->nama }}</b></td>
                <td>@if ($r->tipe === 'lab')<span class="badge badge-lab">LAB</span>@else<span class="badge badge-kelas">KELAS</span>@endif</td>
                <td>{{ $r->kapasitas }} org</td>
                <td class="muted">{{ $r->lokasi }}</td>
                <td class="muted" style="font-size:15px">{{ implode(', ', $r->fasilitas_list) }}</td>
                <td><div class="flex gap">
                  <button class="icobtn" wire:click="openRoomForm({{ $r->id }})" title="Edit"><i data-lucide="pencil"></i></button>
                  <button class="icobtn" wire:click="deleteRoom({{ $r->id }})" wire:confirm="Hapus ruangan ini?" title="Hapus"><i data-lucide="trash-2"></i></button>
                </div></td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif

    {{-- ================= APPROVAL ================= --}}
    @if ($tab === 'approval')
      <div class="card">
        <div class="card-head"><span class="card-title"><i data-lucide="clipboard-check"></i> MENUNGGU PERSETUJUAN</span>
          <span class="muted">{{ $waiting->count() }} menunggu</span></div>
        <div class="table-wrap">
          <table>
            <thead><tr><th>Ruangan</th><th>Pemohon</th><th>Tanggal</th><th>Waktu</th><th>Keperluan</th><th>Aksi</th></tr></thead>
            <tbody>
              @forelse ($waiting as $r)
                <tr wire:key="appr-{{ $r->id }}">
                  <td><b>{{ $r->ruangan->nama ?? '—' }}</b></td>
                  <td>{{ $r->user->name ?? '—' }}</td>
                  <td>{{ $r->tanggal->format('Y-m-d') }}</td>
                  <td><span class="tag-time">{{ $r->jam('jam_mulai') }}–{{ $r->jam('jam_selesai') }}</span></td>
                  <td class="muted">{{ $r->keterangan }}</td>
                  <td><div class="flex gap">
                    <button class="btn btn-sm btn-ok" wire:click="decide({{ $r->id }}, 'disetujui')"><i data-lucide="check"></i> SETUJU</button>
                    <button class="btn btn-sm btn-bad" wire:click="decide({{ $r->id }}, 'ditolak')"><i data-lucide="x"></i> TOLAK</button>
                  </div></td>
                </tr>
              @empty
                <tr><td colspan="6" class="muted" style="text-align:center;padding:24px">Tidak ada yang menunggu. Mantap! 🎉</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    @endif
  </div>

  {{-- ===== MODAL: ROOM FORM ===== --}}
  @if ($showRoomModal)
    <div class="overlay show" wire:click.self="closeRoomModal">
      <form class="card modal" wire:submit="saveRoom">
        <div class="card-head">
          <span class="card-title"><i data-lucide="building-2"></i> {{ $editingId ? 'EDIT RUANGAN' : 'TAMBAH RUANGAN' }}</span>
          <button type="button" class="icobtn" wire:click="closeRoomModal"><i data-lucide="x"></i></button>
        </div>

        <div class="field {{ $errors->has('r_nama') ? 'invalid' : '' }}">
          <label>NAMA RUANGAN</label>
          <input class="input" wire:model="r_nama" placeholder="cth: Lab Komputer 2" />
          <p class="err">{{ $errors->first('r_nama') ?: 'Nama wajib diisi.' }}</p>
        </div>
        <div class="inline">
          <div class="field">
            <label>TIPE</label>
            <select class="select" wire:model="r_tipe">
              <option value="kelas">Kelas / Aula</option>
              <option value="lab">Laboratorium</option>
            </select>
          </div>
          <div class="field {{ $errors->has('r_kapasitas') ? 'invalid' : '' }}">
            <label>KAPASITAS</label>
            <input class="input" type="number" wire:model="r_kapasitas" placeholder="cth: 30" />
            <p class="err">{{ $errors->first('r_kapasitas') ?: 'Kapasitas harus angka > 0.' }}</p>
          </div>
        </div>
        <div class="field">
          <label>LOKASI</label>
          <input class="input" wire:model="r_lokasi" placeholder="cth: Gedung B Lt.2" />
        </div>

        <div class="field">
          <label>DESKRIPSI RUANGAN</label>
          <textarea class="textarea" wire:model="r_deskripsi" placeholder="Tuliskan deskripsi ruangan..." rows="3" style="width: 100%; font-family: inherit; background: var(--indigo-dd); border: 2px solid var(--indigo); color: var(--cream); padding: 8px 12px; resize: none;"></textarea>
        </div>

        {{-- inline foto --}}
        <div class="field">
          <label>FOTO RUANGAN (URL / PATH ASSET)</label>
          <div class="flex gap mb wrap-it" style="gap:8px; display: flex; flex-wrap: wrap;">
            @forelse ($photoDraft as $i => $p)
              <div class="chip flex center gap" wire:key="photo-{{ $i }}" style="background:var(--indigo-dd); border: 2px solid var(--indigo); padding:4px 8px; font-size:11px; display:inline-flex; align-items:center; gap:6px;">
                @if(str_starts_with($p, 'http') || str_starts_with($p, '/'))
                  <img src="{{ $p }}" style="width:20px; height:20px; object-fit:cover; border:1px solid var(--indigo);" />
                @endif
                <span style="max-width:150px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap">{{ $p }}</span>
                <i data-lucide="x" wire:click="removePhoto({{ $i }})" style="width:13px; height:13px; cursor:pointer;"></i>
              </div>
            @empty
              <span class="muted" style="font-size:14px">belum ada foto</span>
            @endforelse
          </div>
          <div class="flex gap">
            <input class="input" wire:model="photoInput" wire:keydown.enter.prevent="addPhoto" placeholder="cth: /assets/rooms/lab-1.jpg lalu Enter" />
            <button type="button" class="btn btn-ghost" wire:click="addPhoto"><i data-lucide="plus"></i></button>
          </div>
        </div>

        {{-- inline fasilitas --}}
        <div class="field">
          <label>FASILITAS</label>
          <div class="flex gap mb wrap-it">
            @forelse ($facilDraft as $i => $f)
              <span class="chip flex center gap" wire:key="facil-{{ $i }}">{{ $f }} <i data-lucide="x" wire:click="removeFacil({{ $i }})" style="width:13px;height:13px;cursor:pointer"></i></span>
            @empty
              <span class="muted" style="font-size:15px">belum ada fasilitas</span>
            @endforelse
          </div>
          <div class="flex gap">
            <input class="input" wire:model="facilInput" wire:keydown.enter.prevent="addFacil" placeholder="tambah fasilitas lalu Enter" />
            <button type="button" class="btn btn-ghost" wire:click="addFacil"><i data-lucide="plus"></i></button>
          </div>
        </div>

        <div class="flex gap mt">
          <button class="btn btn-primary" type="submit"><i data-lucide="save"></i> SIMPAN</button>
          <button class="btn btn-ghost" type="button" wire:click="closeRoomModal">BATAL</button>
        </div>
      </form>
    </div>
  @endif
</div>

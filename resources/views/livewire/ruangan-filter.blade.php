<div>
  <div class="page-head">
    <div>
      <p class="crumb">BERANDA / RUANGAN</p>
      <h1 class="h-xl">JELAJAH RUANGAN</h1>
    </div>
    <a class="btn btn-primary" href="{{ route('reservasi', request()->has('embed') ? ['embed' => 1] : []) }}"><i data-lucide="calendar-plus"></i> RESERVASI BARU</a>
  </div>

  {{-- STATS --}}
  <div class="grid grid-4 mb">
    <div class="card"><div class="stat ok"><span class="ic"><i data-lucide="building-2"></i></span><div><div class="num">{{ $stats['total'] }}</div><div class="lbl">Total Ruangan</div></div></div></div>
    <div class="card"><div class="stat"><span class="ic"><i data-lucide="door-closed"></i></span><div><div class="num">{{ $stats['kelas'] }}</div><div class="lbl">Ruang Kelas</div></div></div></div>
    <div class="card"><div class="stat warn"><span class="ic"><i data-lucide="flask-conical"></i></span><div><div class="num">{{ $stats['lab'] }}</div><div class="lbl">Laboratorium</div></div></div></div>
    <div class="card"><div class="stat bad"><span class="ic"><i data-lucide="clock"></i></span><div><div class="num">{{ $stats['menunggu'] }}</div><div class="lbl">Reservasi Menunggu</div></div></div></div>
  </div>

  {{-- FILTER BAR --}}
  <div class="card mb">
    <div class="card-head"><span class="card-title"><i data-lucide="filter"></i> FILTER & CARI</span>
      <span class="muted">{{ $rooms->count() }} ruangan</span>
    </div>
    <div class="inline">
      <div class="field" style="margin:0">
        <label>CARI NAMA</label>
        <input class="input" wire:model.live.debounce.300ms="q" placeholder="cth: Lab Komputer" />
      </div>
      <div class="field" style="margin:0">
        <label>TIPE</label>
        <select class="select" wire:model.live="tipe">
          <option value="">Semua</option>
          <option value="kelas">Kelas / Aula</option>
          <option value="lab">Laboratorium</option>
        </select>
      </div>
      <div class="field" style="margin:0">
        <label>KAPASITAS MIN.</label>
        <select class="select" wire:model.live="kapasitas">
          <option value="0">Semua</option>
          <option value="20">≥ 20</option>
          <option value="40">≥ 40</option>
          <option value="100">≥ 100</option>
        </select>
      </div>
    </div>
  </div>

  {{-- ROOM GRID --}}
  <div class="grid grid-3">
    @forelse ($rooms as $r)
      <div class="card room-card">
        <div class="thumb" wire:click="openDetail({{ $r->id }})" style="cursor:pointer">
          <i data-lucide="{{ $r->tipe === 'lab' ? 'monitor' : 'presentation' }}" class="ph"></i>
          <span class="corner">
            @if ($r->tipe === 'lab')
              <span class="badge badge-lab"><i data-lucide="flask-conical"></i> LAB</span>
            @else
              <span class="badge badge-kelas"><i data-lucide="graduation-cap"></i> KELAS</span>
            @endif
          </span>
        </div>
        <div class="body">
          <div class="name" wire:click="openDetail({{ $r->id }})" style="cursor:pointer">{{ $r->nama }}</div>
          <div class="room-meta">
            <span><i data-lucide="users"></i> {{ $r->kapasitas }} org</span>
            <span><i data-lucide="map-pin"></i> {{ $r->lokasi }}</span>
          </div>
          <div class="facil">
            @foreach ($r->fasilitas_list as $f)
              <span class="chip">{{ $f }}</span>
            @endforeach
          </div>
          <div class="actions">
            <a class="btn btn-sm btn-primary" href="{{ route('reservasi', array_merge(['ruangan' => $r->id], request()->has('embed') ? ['embed' => 1] : [])) }}"><i data-lucide="calendar-plus"></i> RESERVASI</a>
            <button class="btn btn-sm btn-ghost" wire:click="openDetail({{ $r->id }})"><i data-lucide="eye"></i> DETAIL</button>
            <a class="btn btn-sm btn-ghost" href="{{ route('jadwal', array_merge(['ruangan' => $r->id], request()->has('embed') ? ['embed' => 1, 'board' => 1] : [])) }}"><i data-lucide="calendar-days"></i> JADWAL</a>
          </div>
        </div>
      </div>
    @empty
      <div class="card"><span class="muted">Tidak ada ruangan yang cocok dengan filter.</span></div>
    @endforelse
  </div>

  {{-- DETAIL MODAL --}}
  @if ($detail)
    <div class="overlay show" wire:click.self="closeDetail">
      <div class="card modal">
        <div class="card-head">
          <span class="card-title"><i data-lucide="door-open"></i> {{ $detail->nama }}</span>
          <button class="icobtn" wire:click="closeDetail"><i data-lucide="x"></i></button>
        </div>

        <div class="flex gap mb" style="align-items:center">
          @if ($detail->tipe === 'lab')
            <span class="badge badge-lab"><i data-lucide="flask-conical"></i> LAB</span>
          @else
            <span class="badge badge-kelas"><i data-lucide="graduation-cap"></i> KELAS</span>
          @endif
        </div>

        @if ($detail->foto && count($detail->foto) > 0)
          <div class="field mb" x-data="{ activePhotoIndex: 0, photos: @js($detail->foto) }" style="margin-bottom:16px;">
            <label>GALERI FOTO</label>
            {{-- Foto Utama --}}
            <div style="border: 2px solid var(--indigo); background: var(--indigo-dd); padding: 4px; box-shadow: 3px 3px 0 var(--ink); margin-bottom: 8px;">
              <img :src="photos[activePhotoIndex]" style="width: 100%; height: 220px; object-fit: cover; display: block;" alt="Foto Ruangan" />
            </div>
            
            {{-- Thumbnails jika lebih dari 1 foto --}}
            @if (count($detail->foto) > 1)
              <div class="flex gap" style="gap: 8px; overflow-x: auto; padding: 4px 0;">
                @foreach ($detail->foto as $index => $p)
                  <img src="{{ $p }}" 
                       @click="activePhotoIndex = {{ $index }}" 
                       :style="activePhotoIndex === {{ $index }} 
                         ? 'width: 50px; height: 50px; object-fit: cover; border: 2px solid var(--amber) !important; transform: scale(1.05); cursor: pointer; transition: all 0.1s; box-shadow: 2px 2px 0 var(--ink);' 
                         : 'width: 50px; height: 50px; object-fit: cover; border: 2px solid var(--indigo); cursor: pointer; transition: all 0.1s; box-shadow: 2px 2px 0 var(--ink);'" 
                       alt="Thumbnail" />
                @endforeach
              </div>
            @endif
          </div>
        @endif

        <p class="detail-desc">{{ $detail->deskripsi ?: 'Belum ada deskripsi.' }}</p>

        <div class="detail-info">
          <div class="box"><div class="k">KAPASITAS</div><div class="v"><i data-lucide="users"></i> {{ $detail->kapasitas }} orang</div></div>
          <div class="box"><div class="k">LOKASI</div><div class="v"><i data-lucide="map-pin"></i> {{ $detail->lokasi }}</div></div>
        </div>

        <div class="field">
          <label>FASILITAS</label>
          <div class="facil">
            @foreach ($detail->fasilitas_list as $f)
              <span class="chip">{{ $f }}</span>
            @endforeach
          </div>
        </div>

        <hr class="divider" />
        <div class="flex gap wrap-it">
          <a class="btn btn-primary" href="{{ route('reservasi', array_merge(['ruangan' => $detail->id], request()->has('embed') ? ['embed' => 1] : [])) }}"><i data-lucide="calendar-plus"></i> RESERVASI RUANGAN INI</a>
          <a class="btn btn-ghost" href="{{ route('jadwal', array_merge(['ruangan' => $detail->id], request()->has('embed') ? ['embed' => 1, 'board' => 1] : [])) }}"><i data-lucide="calendar-days"></i> LIHAT JADWAL</a>
          <button class="btn btn-ghost" wire:click="closeDetail">TUTUP</button>
        </div>
      </div>
    </div>
  @endif
</div>

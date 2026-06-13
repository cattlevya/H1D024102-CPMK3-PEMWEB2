<div>
  <div class="page-head">
    <div>
      <p class="crumb">BERANDA / RESERVASI BARU</p>
      <h1 class="h-xl">FORM RESERVASI</h1>
    </div>
    <a class="btn btn-ghost" href="{{ route('dashboard', request()->has('embed') ? ['embed' => 1] : []) }}"><i data-lucide="arrow-left"></i> KEMBALI</a>
  </div>

  <div class="grid" style="grid-template-columns: 1.4fr 1fr;">
    {{-- FORM --}}
    <form class="card" wire:submit="simpan">
      <div class="card-head"><span class="card-title"><i data-lucide="calendar-plus"></i> DETAIL RESERVASI</span></div>

      <div class="field {{ $errors->has('ruangan_id') ? 'invalid' : '' }}">
        <label>PILIH RUANGAN</label>
        <select class="select" wire:model.live="ruangan_id">
          <option value="">— pilih ruangan —</option>
          @foreach ($rooms as $r)
            <option value="{{ $r->id }}">{{ $r->nama }} ({{ $r->tipe === 'lab' ? 'Lab' : 'Kelas' }}, {{ $r->kapasitas }} org)</option>
          @endforeach
        </select>
        <p class="err">{{ $errors->first('ruangan_id') ?: 'Pilih ruangan dulu.' }}</p>
      </div>

      <div class="field {{ $errors->has('tanggal') ? 'invalid' : '' }}">
        <label>TANGGAL</label>
        <input class="input" type="date" wire:model.live="tanggal" />
        <p class="err">{{ $errors->first('tanggal') ?: 'Tanggal wajib diisi.' }}</p>
      </div>

      <div class="inline">
        <div class="field">
          <label>JAM MULAI</label>
          <select class="select" wire:model.live="jam_mulai">
            @foreach ($jamList as $j)<option value="{{ $j }}">{{ $j }}</option>@endforeach
          </select>
        </div>
        <div class="field {{ $errors->has('jam_selesai') ? 'invalid' : '' }}">
          <label>JAM SELESAI</label>
          <select class="select" wire:model.live="jam_selesai">
            @foreach ($jamList as $j)<option value="{{ $j }}">{{ $j }}</option>@endforeach
          </select>
          <p class="err">{{ $errors->first('jam_selesai') ?: 'Jam selesai harus setelah jam mulai.' }}</p>
        </div>
      </div>

      <div class="field">
        <label>KEPERLUAN</label>
        <textarea class="textarea" wire:model="keterangan" placeholder="cth: Praktikum, rapat, seminar..."></textarea>
      </div>

      {{-- realtime conflict banner --}}
      @if ($conflict['state'] === 'bad')
        <div class="card flat mb" style="border-color: var(--pink); background: rgba(255,93,143,.08);">
          <span class="flex center gap" style="color:var(--pink); font-family:var(--font-disp); font-size:16px;">
            <i data-lucide="alert-triangle"></i> {{ $conflict['msg'] }}
          </span>
        </div>
      @elseif ($conflict['state'] === 'ok')
        <div class="card flat mb" style="border-color: var(--emerald); background: rgba(63,217,138,.08);">
          <span class="flex center gap" style="color:var(--emerald); font-family:var(--font-disp); font-size:16px;">
            <i data-lucide="check-circle-2"></i> {{ $conflict['msg'] }}
          </span>
        </div>
      @endif

      <button class="btn btn-primary btn-block" type="submit"><i data-lucide="send"></i> AJUKAN RESERVASI</button>
    </form>

    {{-- LIVE PREVIEW / INFO --}}
    <div>
      <div class="card mb">
        <div class="card-head"><span class="card-title"><i data-lucide="info"></i> INFO RUANGAN</span></div>
        @if ($room)
          <div class="name h-md mb">{{ $room->nama }}</div>
          <div class="room-meta mb">
            <span><i data-lucide="users"></i> {{ $room->kapasitas }} org</span>
            <span><i data-lucide="map-pin"></i> {{ $room->lokasi }}</span>
            <span>
              @if ($room->tipe === 'lab')<i data-lucide="flask-conical"></i> Lab @else <i data-lucide="graduation-cap"></i> Kelas @endif
            </span>
          </div>
          <div class="facil">
            @foreach ($room->fasilitas_list as $f)<span class="chip">{{ $f }}</span>@endforeach
          </div>
        @else
          <div class="muted">Pilih ruangan untuk melihat detail.</div>
        @endif
      </div>

      <div class="card">
        <div class="card-head"><span class="card-title"><i data-lucide="clock"></i> TERPAKAI HARI INI</span></div>
        <div class="grid" style="gap:10px;">
          @if (! $room || ! $tanggal)
            <span class="muted">Pilih ruangan & tanggal.</span>
          @elseif ($booked->isEmpty())
            <span class="muted" style="color:var(--emerald)">Belum ada reservasi disetujui. Lega!</span>
          @else
            @foreach ($booked as $b)
              <div class="slot booked">
                <span class="jam">{{ $b->jam('jam_mulai') }}–{{ $b->jam('jam_selesai') }}</span>
                <span>{{ $b->keterangan }}</span>
                <span class="st">TERPAKAI</span>
              </div>
            @endforeach
          @endif
        </div>
      </div>
    </div>
  </div>
</div>

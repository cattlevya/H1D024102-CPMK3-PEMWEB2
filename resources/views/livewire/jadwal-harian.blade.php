<div wire:poll.8s>
  <div class="page-head">
    <div>
      <p class="crumb">BERANDA / JADWAL HARIAN</p>
      <h1 class="h-xl">JADWAL HARIAN</h1>
    </div>
    <span class="badge badge-info"><i data-lucide="radio"></i> LIVE</span>
  </div>

  {{-- controls --}}
  <div class="card mb">
    <div class="inline">
      <div class="field" style="margin:0">
        <label>RUANGAN</label>
        <select class="select" wire:model.live="ruangan_id">
          @foreach ($rooms as $r)<option value="{{ $r->id }}">{{ $r->nama }}</option>@endforeach
        </select>
      </div>
      <div class="field" style="margin:0">
        <label>TANGGAL</label>
        <input class="input" type="date" wire:model.live="tanggal" />
      </div>
    </div>
    <div class="flex gap mt wrap-it" style="font-size:16px">
      <span class="flex center gap"><span class="badge badge-ok">&nbsp;</span> Tersedia</span>
      <span class="flex center gap"><span class="badge badge-warn">&nbsp;</span> Menunggu</span>
      <span class="flex center gap"><span class="badge badge-bad">&nbsp;</span> Terpakai</span>
    </div>
  </div>

  <div class="card">
    <div class="card-head">
      <span class="card-title"><i data-lucide="clock"></i> SLOT 07:00–21:00</span>
      <span class="muted">{{ $counts['free'] }} kosong · {{ $counts['pend'] }} menunggu · {{ $counts['book'] }} terpakai</span>
    </div>
    <div class="jadwal">
      @foreach ($rows as $s)
        @if ($s['cls'] === 'free' && ! $board)
          <a class="slot free" href="{{ route('reservasi', ['ruangan' => $ruangan_id]) }}">
            <span class="jam">{{ $s['jam'] }}</span><span class="st">{{ $s['st'] }}</span><span class="slot-note">{{ $s['note'] }}</span>
          </a>
        @else
          <div class="slot {{ $s['cls'] }}">
            <span class="jam">{{ $s['jam'] }}</span><span class="st">{{ $s['st'] }}</span><span class="slot-note">{{ $s['note'] }}</span>
          </div>
        @endif
      @endforeach
    </div>
  </div>
</div>

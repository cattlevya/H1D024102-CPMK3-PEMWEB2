<div>
  <div class="page-head">
    <div>
      <p class="crumb">BERANDA / RESERVASI SAYA</p>
      <h1 class="h-xl">RESERVASI SAYA</h1>
    </div>
    <a class="btn btn-primary" href="{{ route('reservasi', request()->has('embed') ? ['embed' => 1] : []) }}"><i data-lucide="calendar-plus"></i> RESERVASI BARU</a>
  </div>

  <div class="grid grid-3 mb">
    <div class="card"><div class="stat ok"><span class="ic"><i data-lucide="check-circle-2"></i></span><div><div class="num">{{ $counts['ok'] }}</div><div class="lbl">Disetujui</div></div></div></div>
    <div class="card"><div class="stat warn"><span class="ic"><i data-lucide="clock"></i></span><div><div class="num">{{ $counts['wait'] }}</div><div class="lbl">Menunggu</div></div></div></div>
    <div class="card"><div class="stat bad"><span class="ic"><i data-lucide="x-circle"></i></span><div><div class="num">{{ $counts['no'] }}</div><div class="lbl">Ditolak</div></div></div></div>
  </div>

  <div class="card">
    <div class="card-head"><span class="card-title"><i data-lucide="ticket"></i> DAFTAR RESERVASI</span></div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Ruangan</th><th>Tanggal</th><th>Waktu</th><th>Keperluan</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
          @forelse ($mine as $r)
            <tr wire:key="resv-{{ $r->id }}">
              <td><b>{{ $r->ruangan->nama ?? '—' }}</b></td>
              <td>{{ $r->tanggal->format('Y-m-d') }}</td>
              <td><span class="tag-time">{{ $r->jam('jam_mulai') }}–{{ $r->jam('jam_selesai') }}</span></td>
              <td class="muted">{{ $r->keterangan }}</td>
              <td><x-status-badge :status="$r->status" /></td>
              <td>
                @if ($r->status === 'menunggu')
                  <button class="icobtn" wire:click="batal({{ $r->id }})" wire:confirm="Batalkan reservasi ini?" title="Batalkan"><i data-lucide="trash-2"></i></button>
                @else
                  <span class="muted" style="font-size:15px">—</span>
                @endif
              </td>
            </tr>
          @empty
            <tr><td colspan="6" class="muted" style="text-align:center;padding:24px">Belum ada reservasi. Yuk buat satu!</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

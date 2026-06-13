@props(['status' => 'menunggu'])
@php
  $map = [
    'disetujui' => ['badge-ok', 'check-circle-2', 'DISETUJUI'],
    'menunggu'  => ['badge-warn', 'clock', 'MENUNGGU'],
    'ditolak'   => ['badge-bad', 'x-circle', 'DITOLAK'],
  ];
  [$cls, $ic, $txt] = $map[$status] ?? $map['menunggu'];
@endphp
<span class="badge {{ $cls }}"><i data-lucide="{{ $ic }}"></i> {{ $txt }}</span>

@props(['title' => 'RuangKita'])

<x-layouts.bare :title="$title" data-bg>
  <nav class="nav">
    @if(!request()->has('embed'))
      <a class="brand" href="{{ route('dashboard') }}">
        <span class="brand-mark"><i data-lucide="door-open"></i></span>
        <span class="brand-name">RUANG<b>KITA</b></span>
      </a>
      <button class="nav-toggle"><i data-lucide="menu"></i></button>
    @endif

    <div class="nav-links" style="{{ request()->has('embed') ? 'margin: 0 auto; justify-content: center;' : '' }}">
      <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}{{ request()->has('embed') ? '?embed=1' : '' }}"><i data-lucide="layout-grid"></i> RUANGAN</a>
      <a class="nav-link {{ request()->routeIs('reservasi') ? 'active' : '' }}" href="{{ route('reservasi') }}{{ request()->has('embed') ? '?embed=1' : '' }}"><i data-lucide="calendar-plus"></i> RESERVASI</a>
      
      @if(!request()->has('embed'))
        <a class="nav-link {{ request()->routeIs('jadwal') ? 'active' : '' }}" href="{{ route('jadwal') }}"><i data-lucide="calendar-days"></i> JADWAL</a>
      @endif

      <a class="nav-link {{ request()->routeIs('reservasi-saya') ? 'active' : '' }}" href="{{ route('reservasi-saya') }}{{ request()->has('embed') ? '?embed=1' : '' }}"><i data-lucide="ticket"></i> RESERVASI SAYA</a>
    </div>

    @if(!request()->has('embed'))
      <div class="nav-user">
        <span class="avatar">{{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}</span>
        <span class="who"><b>{{ auth()->user()->name ?? 'Tamu' }}</b><small>{{ strtoupper(auth()->user()->role ?? 'USER') }}</small></span>
        <form method="POST" action="{{ route('logout') }}" style="display:inline">
          @csrf
          <button class="icobtn" type="submit" title="Keluar"><i data-lucide="log-out"></i></button>
        </form>
      </div>
    @endif
  </nav>

  <div class="wrap">
    {{ $slot }}
  </div>
</x-layouts.bare>

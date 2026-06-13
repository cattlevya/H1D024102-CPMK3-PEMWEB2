<x-layouts.bare title="RuangKita — Ruang Reservasi">
  <x-slot:head>
    <link rel="stylesheet" href="{{ asset('assets/reservasi-stage.css') }}" />
  </x-slot:head>

  {{-- LOADER --}}
  <div id="loader" style="position:fixed;inset:0;z-index:100;display:flex;align-items:center;justify-content:center;background:radial-gradient(circle at 50% 40%,#2a2150,#14111f 70%);transition:opacity .5s,visibility .5s">
    <div style="text-align:center;width:min(90vw,480px)">
      <div class="pixel" style="font-size:34px;text-shadow:3px 3px 0 #5B4FE9,6px 6px 0 #211a36">RUANG<span style="color:#FFB23E">KITA</span></div>
      <p style="font-size:20px;letter-spacing:2px;color:#5B4FE9;margin-top:14px">MENYIAPKAN RUANG RESERVASI</p>
      <div style="margin:26px auto 10px;height:20px;border:3px solid #F4ECD6;background:#211a36;padding:3px">
        <div id="barFill" style="height:100%;width:0;background:repeating-linear-gradient(90deg,#FFB23E 0 10px,#3FD98A 10px 20px);transition:width .2s steps(8)"></div>
      </div>
      <p id="loaderPct" style="font-size:18px;letter-spacing:1px">MEMUAT... 0%</p>
    </div>
  </div>

  {{-- APP --}}
  <main id="app" class="hidden" aria-hidden="true">
    <div id="resvApp" 
         data-laptop="{{ auth()->user() && auth()->user()->role === 'admin' ? route('admin') : route('dashboard') }}" 
         data-laptop-label="{{ auth()->user() && auth()->user()->role === 'admin' ? 'PANEL ADMIN' : 'DASHBOARD' }}" 
         data-room-label="RUANG RESERVASI">
      <img id="stage" class="stage-img" alt="Ruang reservasi pixel art" />
      <div class="scanlines"></div>
      <div class="vignette"></div>

      <header class="s-top">
        <div class="s-brand">
          <span class="mk"><i data-lucide="door-open"></i></span>
          <span class="nm">RUANG<b>KITA</b></span>
        </div>
        <a class="btn btn-ghost btn-sm" href="{{ url('/') }}"><i data-lucide="arrow-left"></i> KELUAR</a>
      </header>

      {{-- HUB hotspots --}}
      <div class="hub" id="hub">
        <button class="hotspot hot-laptop" id="hotLaptop" aria-label="Buka laptop untuk reservasi"></button>
        <button class="hotspot hot-board" id="hotBoard" aria-label="Lihat papan jadwal"></button>

        <div class="hub-intro">
          <p class="hub-eyebrow"><i data-lucide="mouse-pointer-click"></i> RUANG INTERAKTIF</p>
          <h1 class="hub-title">RUANG RESERVASI</h1>
          <p class="hub-sub">Pilih objek untuk mulai</p>
        </div>

        <div class="callout callout-board">
          <span class="callout-tag"><span class="key">▸</span> KLIK PAPAN</span>
          <h2 class="callout-title"><i data-lucide="calendar-days"></i> LIHAT JADWAL</h2>
        </div>

        <div class="callout callout-laptop">
          <span class="callout-tag"><span class="key">▸</span> KLIK LAPTOP</span>
          <h2 class="callout-title"><i data-lucide="calendar-plus"></i> BUAT RESERVASI</h2>
        </div>
      </div>

      {{-- LAPTOP SCREEN: dashboard di dalam layar laptop --}}
      <div class="laptop-screen" id="laptopScreen" aria-hidden="true">
        <iframe id="laptopFrame" title="Dashboard RuangKita" src="about:blank"></iframe>
      </div>
      {{-- BOARD SCREEN: jadwal di permukaan papan --}}
      <div class="board-screen" id="boardScreen" aria-hidden="true">
        <iframe id="boardFrame" title="Jadwal RuangKita" src="about:blank"></iframe>
      </div>
      <button class="btn btn-ghost btn-sm screen-exit" id="screenExit"><i data-lucide="corner-up-left"></i> KEMBALI KE RUANG</button>

      <footer class="s-bot">
        <span>© 2026 RUANGKITA</span>
        <span id="statusTag">RUANG RESERVASI</span>
      </footer>
    </div>
  </main>

  <x-slot:scripts>
    <script src="{{ asset('assets/reservasi-stage.js') }}"></script>
  </x-slot:scripts>
</x-layouts.bare>

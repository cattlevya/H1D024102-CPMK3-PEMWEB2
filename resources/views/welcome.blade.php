<x-layouts.bare title="RuangKita — Mau Reservasi Apa?" :landing="true">

  {{-- ===== LOADER ===== --}}
  <div id="loader">
    <div class="loader-inner">
      <h1 class="loader-logo">RUANG<span>KITA</span></h1>
      <p class="loader-sub">SISTEM RESERVASI RUANG &amp; LAB</p>
      <div class="bar"><div class="bar-fill" id="barFill"></div></div>
      <p class="loader-pct" id="loaderPct">MEMUAT... 0%</p>
    </div>
  </div>

  {{-- ===== FULLSCREEN STAGE ===== --}}
  <main id="app" class="hidden" aria-hidden="true">

    <img id="stage" class="stage-img" alt="Adegan lorong kampus pixel art" />

    <div class="scanlines" aria-hidden="true"></div>
    <div class="vignette" aria-hidden="true"></div>

    <button class="hotspot hot-left"  id="hotLeft"  aria-label="Masuk ke Ruang Kelas / Aula"></button>
    <button class="hotspot hot-right" id="hotRight" aria-label="Masuk ke Laboratorium"></button>

    <header class="topbar">
      <div class="brand">
        <span class="brand-mark"><i data-lucide="door-open"></i></span>
        <span class="brand-name">RUANG<b>KITA</b></span>
      </div>
      @if(auth()->check())
        <form method="POST" action="{{ route('logout') }}" style="display:inline">
          @csrf
          <button class="sound-toggle" type="submit" style="display: inline-flex; align-items: center; gap: 6px; text-decoration: none; border-radius: 0;">
            <i data-lucide="log-out" style="width: 12px; height: 12px; stroke-width: 3;"></i> KELUAR
          </button>
        </form>
      @else
        <a class="sound-toggle" href="{{ route('login') }}" style="display: inline-flex; align-items: center; gap: 6px; text-decoration: none; border-radius: 0;">
          <i data-lucide="log-in" style="width: 12px; height: 12px; stroke-width: 3;"></i> MASUK
        </a>
      @endif
    </header>

    {{-- ===== CENTER HERO (idle) ===== --}}
    <section class="hero" id="hero">
      <p class="hero-eyebrow">SELAMAT DATANG DI KAMPUS</p>
      <h1 class="hero-title">MAU RESERVASI<br><span>APA HARI INI?</span></h1>
      <p class="hero-lead">
        Pilih tujuanmu di lorong. Belok kiri menuju ruang kelas &amp; aula,
        atau belok kanan menuju laboratorium.
      </p>

      <div class="choices">
        <button class="choice choice-class" id="doorClass">
          <i data-lucide="graduation-cap" class="ch-ico"></i>
          <span class="ch-main">KELAS / AULA</span>
        </button>
        <span class="choice-or">atau</span>
        <button class="choice choice-lab" id="doorLab">
          <i data-lucide="flask-conical" class="ch-ico"></i>
          <span class="ch-main">LABORATORIUM</span>
        </button>
      </div>
    </section>

    {{-- ===== ROOM PANEL (after arriving) ===== --}}
    <section class="room-panel" id="roomPanel" aria-hidden="true">
      <p class="rp-eyebrow" id="rpEyebrow">LOKASI TERPILIH</p>
      <h2 class="rp-title" id="rpTitle">LABORATORIUM</h2>
      <p class="rp-desc" id="rpDesc"></p>
      <div class="rp-actions">
        <a class="btn btn-primary" id="btnReserve" href="#">RESERVASI RUANGAN INI ▸</a>
        <button class="btn btn-ghost" id="btnBack">◂ KEMBALI</button>
      </div>
    </section>

    <footer class="botbar">
      <span>© 2026 RUANGKITA</span>
      <span id="statusTag">LORONG</span>
    </footer>

  </main>

  <x-slot:scripts>
    <script src="{{ asset('assets/landing.js') }}"></script>
  </x-slot:scripts>
</x-layouts.bare>

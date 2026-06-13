<x-layouts.bare title="RuangKita — Masuk">
  <div class="auth-wrap">
    <div class="auth-card">
      <div class="auth-logo">
        <div class="lk">RUANG<span>KITA</span></div>
        <p>◂ MASUK UNTUK RESERVASI ▸</p>
      </div>

      <form class="card" method="POST" action="{{ route('login') }}">
        @csrf
        <div class="card-head">
          <span class="card-title"><i data-lucide="log-in"></i> LOGIN</span>
        </div>

        @if (session('status'))
          <div class="card flat mb" style="border-color:var(--emerald);background:rgba(63,217,138,.08)">
            <span class="flex center gap" style="color:var(--emerald);font-family:var(--font-disp);font-size:13px">
              <i data-lucide="check-circle-2"></i> {{ session('status') }}
            </span>
          </div>
        @endif

        <div class="field {{ $errors->has('email') ? 'invalid' : '' }}">
          <label>EMAIL</label>
          <input class="input" type="email" name="email" value="{{ old('email') }}" placeholder="nama@kampus.ac.id" required autofocus />
          <p class="err">{{ $errors->first('email') ?: 'Email wajib diisi dengan benar.' }}</p>
        </div>

        <div class="field {{ $errors->has('password') ? 'invalid' : '' }}">
          <label>PASSWORD</label>
          <input class="input" type="password" name="password" placeholder="••••••••" required />
          <p class="err">{{ $errors->first('password') ?: 'Password wajib diisi.' }}</p>
        </div>

        <div class="flex between center mb" style="font-size:17px">
          <label class="muted flex center gap" style="cursor:pointer">
            <input type="checkbox" name="remember" /> Ingat saya
          </label>
          @if (Route::has('password.request'))
            <a href="{{ route('password.request') }}">Lupa password?</a>
          @endif
        </div>

        <button class="btn btn-primary btn-block" type="submit"><i data-lucide="arrow-right-circle"></i> MASUK</button>

        <p class="auth-foot">Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a></p>
        <hr class="divider" />
        <a href="{{ url('/') }}" class="btn btn-ghost btn-block btn-sm"><i data-lucide="home"></i> KEMBALI KE LORONG</a>
      </form>

      <p class="auth-foot muted" style="margin-top:14px">demo: admin@ruangkita.test / mahasiswa@ruangkita.test — password: <b>password</b></p>
    </div>
  </div>

  <script>lucide.createIcons();</script>
</x-layouts.bare>

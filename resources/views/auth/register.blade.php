<x-layouts.bare title="RuangKita — Daftar">
  <div class="auth-wrap">
    <div class="auth-card">
      <div class="auth-logo">
        <div class="lk">RUANG<span>KITA</span></div>
        <p>◂ BUAT AKUN BARU ▸</p>
      </div>

      <form class="card" method="POST" action="{{ route('register') }}">
        @csrf
        <div class="card-head">
          <span class="card-title"><i data-lucide="user-plus"></i> DAFTAR</span>
        </div>

        <div class="field {{ $errors->has('name') ? 'invalid' : '' }}">
          <label>NAMA LENGKAP</label>
          <input class="input" type="text" name="name" value="{{ old('name') }}" placeholder="cth: Budi Santoso" required autofocus />
          <p class="err">{{ $errors->first('name') ?: 'Nama wajib diisi.' }}</p>
        </div>

        <div class="field {{ $errors->has('email') ? 'invalid' : '' }}">
          <label>EMAIL</label>
          <input class="input" type="email" name="email" value="{{ old('email') }}" placeholder="nama@kampus.ac.id" required />
          <p class="err">{{ $errors->first('email') ?: 'Email wajib diisi dengan benar.' }}</p>
        </div>

        <div class="inline">
          <div class="field {{ $errors->has('password') ? 'invalid' : '' }}">
            <label>PASSWORD</label>
            <input class="input" type="password" name="password" placeholder="min. 8 karakter" required />
            <p class="err">{{ $errors->first('password') ?: 'Password minimal 8 karakter.' }}</p>
          </div>
          <div class="field">
            <label>ULANGI PASSWORD</label>
            <input class="input" type="password" name="password_confirmation" placeholder="••••••••" required />
          </div>
        </div>

        <button class="btn btn-primary btn-block" type="submit"><i data-lucide="user-check"></i> DAFTAR</button>

        <p class="auth-foot">Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a></p>
        <hr class="divider" />
        <a href="{{ url('/') }}" class="btn btn-ghost btn-block btn-sm"><i data-lucide="home"></i> KEMBALI KE LORONG</a>
      </form>
    </div>
  </div>

  <script>lucide.createIcons();</script>
</x-layouts.bare>

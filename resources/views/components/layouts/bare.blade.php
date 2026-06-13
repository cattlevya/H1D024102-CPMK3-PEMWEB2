<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>{{ $title ?? 'RuangKita' }}</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&family=VT323&display=swap" rel="stylesheet" />
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  @if (($landing ?? false))
    <link rel="stylesheet" href="{{ asset('assets/landing.css') }}?v=2" />
  @else
    <link rel="stylesheet" href="{{ asset('assets/app.css') }}?v=9" />
  @endif
  @livewireStyles
  {{ $head ?? '' }}
  <script>(function(){var p=new URLSearchParams(location.search);if(p.get("embed")==="1")document.documentElement.classList.add("embed");if(p.get("board")==="1")document.documentElement.classList.add("board");})();</script>
</head>
<body {{ $attributes }}>
  {{ $slot }}

  @livewireScripts
  <script src="https://unpkg.com/lucide@latest"></script>
  <script src="{{ asset('assets/app.js') }}"></script>
  <script>
    // render ulang ikon lucide setiap selesai update Livewire
    document.addEventListener('livewire:init', () => {
      Livewire.hook('commit', ({ respond }) => {
        respond(() => queueMicrotask(() => window.lucide && window.lucide.createIcons()));
      });
      // toast dari komponen Livewire ($this->dispatch('toast', ...))
      Livewire.on('toast', (e) => {
        const d = Array.isArray(e) ? e[0] : e;
        if (window.toast) window.toast(d.message, d.type || 'ok');
      });
    });
  </script>
  @if (session('toast'))
    <script>
      document.addEventListener('DOMContentLoaded', () => window.toast && window.toast(@json(session('toast')), 'ok'));
    </script>
  @endif
  {{ $scripts ?? '' }}
</body>
</html>

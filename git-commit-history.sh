#!/usr/bin/env bash

# Pastikan berada di direktori project
cd /home/ale/College/PEMWEB2/ruangkita2 || exit 1

# Fungsi pembantu untuk membuat commit dengan tanggal kustom
custom_commit() {
    local date_str="$1"
    local message="$2"
    
    echo "Creating commit: '$message' on $date_str"
    
    # Set git environment variables untuk backdating
    export GIT_AUTHOR_DATE="$date_str"
    export GIT_COMMITTER_DATE="$date_str"
    
    # Lakukan commit
    git commit -m "$message"
}

# ==========================================
# COMMIT 1: Initial files
# ==========================================
# Tambahkan berkas dasar
git add .gitignore artisan bootstrap/ config/ public/index.php public/robots.txt composer.json composer.lock package.json package-lock.json vite.config.js tailwind.config.js postcss.config.js README.md 2>/dev/null
custom_commit "2026-06-13 10:15:00 +0700" "init: inisialisasi proyek laravel dan konfigurasi dasar"

# ==========================================
# COMMIT 2: Database migrations & seeders
# ==========================================
# Tambahkan model, migration, dan seeder
git add app/Models/ database/ 2>/dev/null
custom_commit "2026-06-13 13:40:00 +0700" "feat: membuat migrasi database, model, dan seeder ruangan"

# ==========================================
# COMMIT 3: Layouts & Landing (Welcome & Stage)
# ==========================================
# Tambahkan view layout, welcome, stage, dan aset visual
git add resources/views/components/layouts/bare.blade.php resources/views/welcome.blade.php resources/views/reservasi-stage.blade.php resources/views/admin-stage.blade.php public/assets/ public/frames/ public/assets/reservations/ 2>/dev/null
custom_commit "2026-06-13 17:20:00 +0700" "feat: implementasi layout bare, interaktif stage, dan landing page"

# ==========================================
# COMMIT 4: Livewire & Routes (Core Features)
# ==========================================
# Tambahkan sisa views, routes, dan komponen livewire
git add app/Livewire/ resources/views/livewire/ resources/views/components/layouts/app.blade.php routes/ 2>/dev/null
custom_commit "2026-06-13 20:10:00 +0700" "feat: implementasi ruangan filter, reservasi form, dan reservasi saya dengan livewire"

# ==========================================
# COMMIT 5: Final bugfixes & polish
# ==========================================
# Tambahkan sisa seluruh berkas yang belum tercakup
git add .
custom_commit "2026-06-13 22:15:00 +0700" "fix: perbaikan crash detail galeri foto via indeks numerik dan rute landing page"

echo "Semua commit berhasil dibuat dengan timestamp buatan!"

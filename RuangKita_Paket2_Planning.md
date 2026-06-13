# 🏛️ RuangKita — Sistem Reservasi Ruang & Laboratorium
**Tugas Besar Pemrograman Web 2 | Paket 2**
Stack: Laravel 13 · Livewire 4 · PHP 8.3/8.4 · MySQL/MariaDB · Tailwind CSS

---

## 1. Ringkasan Proyek

RuangKita adalah aplikasi web reservasi ruang kelas dan laboratorium berbasis waktu slot, dilengkapi validasi bentrok jadwal secara realtime menggunakan Livewire. Keunikan utama proyek ini adalah pengalaman **Landing Page 3D Immersive** yang menempatkan pengguna di dalam sebuah lorong virtual sebelum masuk ke sistem.

---

## 2. Konsep UI/UX — 3D Corridor Experience

### Ide Besar

> Pengguna tidak membuka halaman biasa — mereka **berdiri di ujung lorong gedung kampus**, melihat dua pintu: ke kiri (Ruang Kelas / Aula) dan ke kanan (Laboratorium). Klik salah satu, dan kamera bergerak maju ke dalam ruangan tersebut.

### Narasi Visual

```
[LAYAR AWAL]
        ___________
       |           |
  [←]  |  LORONG   |  [→]
  KELAS|   kamera  |LAB
  AULA |  di tengah|
       |___________|

↓ Klik kanan (Lab)           ↓ Klik kiri (Kelas/Aula)
Kamera bergerak maju kanan   Kamera bergerak maju kiri
Masuk ruang lab 3D           Masuk ruang kelas 3D
```

### Tiga Scene Utama

| Scene | Trigger | Isi |
|---|---|---|
| **Lorong (default)** | Landing | Perspektif first-person, ada pintu kiri & kanan |
| **Ruang Lab** | Klik Kanan | Interior lab: meja, komputer, papan nama ruangan |
| **Ruang Kelas / Aula** | Klik Kiri | Interior kelas: kursi, proyektor, papan tulis |

Dari dalam tiap ruangan, tombol **"Reservasi Ruangan Ini"** membawa pengguna ke halaman booking dengan filter ruangan sudah terpilih.

---

## 3. Teknologi yang Dibutuhkan

### 3.1 Backend (Wajib sesuai soal)

| Kebutuhan | Teknologi |
|---|---|
| Framework utama | **Laravel 13** |
| Reaktif / tanpa reload | **Livewire 4** |
| Database | **MySQL / MariaDB** |
| Auth & middleware | Laravel Breeze / Fortify |
| Validasi server | Laravel Form Requests + Livewire rules |

### 3.2 Frontend — 3D Landing Page

| Kebutuhan | Teknologi | Keterangan |
|---|---|---|
| Rendering 3D di browser | **Three.js** | Library WebGL paling populer, cukup untuk lorong sederhana |
| CSS 3D alternatif | **CSS Perspective + Transform** | Lebih ringan, lorong dibuat dari div bertumpuk |
| Animasi transisi | **GSAP (GreenSock)** | Animasi kamera smooth saat berpindah scene |
| Asset 3D (opsional) | **Blender → GLTF/GLB** | Jika ingin model 3D realistis (meja, kursi, dll) |
| Shader/environment | Three.js EnvironmentMap | Pencahayaan realistis |

> **Rekomendasi untuk scope tugas:** Gunakan **CSS 3D Perspective** untuk lorong dasar, dan **Three.js** hanya jika ingin model lebih detail. GSAP untuk semua animasi transisi.

### 3.3 UI Framework

| Kebutuhan | Teknologi |
|---|---|
| Styling utama | **Tailwind CSS** |
| Komponen tambahan | DaisyUI atau Flowbite (optional) |
| Icon | Heroicons / Lucide |
| Font | Inter (body) + Sora/Space Grotesk (display) |
| Kalender/jadwal visual | FullCalendar.js atau custom Livewire grid |

---

## 4. Arsitektur Proyek

### Struktur Folder Laravel (ringkas)

```
ruangkita/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── RuanganController.php
│   │   │   ├── ReservasiController.php
│   │   │   └── FasilitasController.php
│   │   └── Middleware/
│   ├── Livewire/
│   │   ├── ReservasiForm.php         ← validasi bentrok realtime
│   │   ├── JadwalHarian.php          ← island jadwal per ruangan
│   │   └── RuanganFilter.php         ← filter + pencarian
│   └── Models/
│       ├── User.php
│       ├── Ruangan.php
│       ├── Fasilitas.php
│       └── Reservasi.php
├── resources/
│   ├── views/
│   │   ├── welcome.blade.php         ← Landing Page 3D
│   │   ├── layouts/
│   │   ├── ruangan/
│   │   └── livewire/
│   └── js/
│       ├── corridor.js               ← logika Three.js / CSS 3D
│       └── transitions.js            ← GSAP animations
└── database/
    ├── migrations/
    └── seeders/
```

### Skema Database (Minimal 4 Tabel)

```sql
users          → id, name, email, password, role (admin/user)
ruangans       → id, nama, kapasitas, tipe (kelas/lab), deskripsi, foto
fasilitas      → id, ruangan_id, nama_fasilitas
reservasis     → id, ruangan_id, user_id, tanggal, jam_mulai, jam_selesai,
                 status (menunggu/disetujui/ditolak), keterangan
```

### Relasi Eloquent

```
Ruangan  hasMany  Fasilitas
Ruangan  hasMany  Reservasi
User     hasMany  Reservasi
Reservasi belongsTo Ruangan
Reservasi belongsTo User
```

---

## 5. Fitur Wajib (sesuai soal)

### 5.1 Autentikasi
- [x] Register & Login
- [x] Role: `admin` dan `user/pemohon`
- [x] Middleware proteksi route per role

### 5.2 CRUD via Livewire (no full reload)
- [x] **Ruangan**: tambah, edit, hapus, lihat detail + foto
- [x] **Fasilitas**: CRUD per ruangan (inline, pakai Island)
- [x] **Reservasi**: Form booking + approval admin

### 5.3 Validasi Bentrok Jadwal (Livewire Realtime)
```php
// ReservasiForm.php
public function updatedJamMulai() {
    $this->checkConflict();
}

private function checkConflict() {
    $bentrok = Reservasi::where('ruangan_id', $this->ruangan_id)
        ->where('tanggal', $this->tanggal)
        ->where('status', 'disetujui')
        ->where(function($q) {
            $q->whereBetween('jam_mulai', [$this->jam_mulai, $this->jam_selesai])
              ->orWhereBetween('jam_selesai', [$this->jam_mulai, $this->jam_selesai]);
        })->exists();

    $this->addError('jadwal', $bentrok ? 'Slot waktu ini sudah terpakai.' : null);
}
```

### 5.4 Tampilan Jadwal Harian (Livewire Island)
- Grid jam (07.00–21.00) per ruangan
- Update realtime saat ada reservasi baru (`wire:poll` atau `dispatch`)

### 5.5 Pencarian & Filter
- Filter berdasarkan: tipe ruangan (kelas/lab), kapasitas, tanggal, jam
- Reaktif tanpa reload menggunakan `wire:model.live`

### 5.6 Status Alur Reservasi

```
Pemohon submit → [menunggu] → Admin review → [disetujui] atau [ditolak]
                                              ↓
                                       Notifikasi UI (flash/toast)
```

---

## 6. Komponen Livewire (Fitur Khas)

| Komponen | Tipe | Fungsi |
|---|---|---|
| `ReservasiForm` | Full-page component | Form booking dengan validasi bentrok realtime |
| `JadwalHarian` | Island (independen) | Grid jadwal per ruangan, update sendiri |
| `RuanganFilter` | Island | Filter + search tanpa reload halaman |
| `StatusBadge` | Directive / wire:show | Badge status dengan warna kondisional |
| `KonfirmasiApproval` | Event dispatch | Admin approve/tolak, trigger notif ke pemohon |

---

## 7. Implementasi 3D Landing Page

### Opsi A — CSS 3D Perspective (Ringan, Cepat)

```html
<!-- Struktur lorong pakai CSS transform 3D -->
<div class="corridor-wrapper" style="perspective: 800px">
  <div class="corridor" id="corridor">
    <!-- Lantai, dinding kiri, dinding kanan, langit-langit -->
    <div class="floor"></div>
    <div class="wall-left" onclick="goLeft()"></div>
    <div class="wall-right" onclick="goRight()"></div>
    <div class="ceiling"></div>
    <!-- Pintu -->
    <div class="door door-left">KELAS / AULA</div>
    <div class="door door-right">LABORATORIUM</div>
  </div>
</div>
```

```js
// GSAP transition saat klik kanan → ke Lab
function goRight() {
  gsap.to("#corridor", {
    rotateY: -25,
    z: 600,
    duration: 1.2,
    ease: "power3.inOut",
    onComplete: () => showScene("lab")
  });
}
```

### Opsi B — Three.js (Lebih Realistis)

```js
// Setup dasar Three.js
const scene = new THREE.Scene();
const camera = new THREE.PerspectiveCamera(75, w/h, 0.1, 1000);
camera.position.set(0, 1.7, 8); // posisi mata manusia di lorong

// Animasi kamera ke kanan (lab)
function flyToLab() {
  gsap.to(camera.position, {
    x: 5, z: -2, duration: 1.5,
    ease: "power2.inOut",
    onComplete: () => loadLabScene()
  });
}
```

### Rekomendasi Implementasi Bertahap

```
Tahap 1 → Buat lorong dengan CSS 3D + GSAP (2-3 hari)
Tahap 2 → Tambah tekstur gambar ruangan kelas & lab sebagai "latar"
Tahap 3 → Integrasi ke Laravel (landing page route /)
Tahap 4 → (Opsional bonus) Upgrade ke Three.js dengan model GLTF
```

---

## 8. Daftar Kebutuhan (Checklist Lengkap)

### Tools & Software
- [ ] PHP 8.3+ & Composer
- [ ] Node.js 20+ & npm
- [ ] Laravel 13 (`composer create-project laravel/laravel`)
- [ ] Livewire 4 (`composer require livewire/livewire`)
- [ ] GSAP (`npm install gsap`)
- [ ] Three.js (`npm install three`) — jika pilih Opsi B
- [ ] Vite (sudah bawaan Laravel)
- [ ] MySQL / MariaDB lokal (XAMPP / Laragon / DBngin)

### Asset Visual 3D
- [ ] Foto / texture dinding, lantai, langit-langit lorong kampus
- [ ] Foto ruang kelas (untuk latar scene kiri)
- [ ] Foto ruang laboratorium (untuk latar scene kanan)
- [ ] (Opsional) Model GLTF furnitur dari Sketchfab / Poly Haven

### Seeder Data
- [ ] `UserSeeder` → 1 admin + 5 user mahasiswa
- [ ] `RuanganSeeder` → min. 5 ruangan (3 kelas + 2 lab)
- [ ] `FasilitasSeeder` → fasilitas per ruangan
- [ ] `ReservasiSeeder` → beberapa reservasi contoh berbeda status

---

## 9. Urutan Pengerjaan yang Disarankan

```
Week 1 — Fondasi
  ✅ Setup Laravel + Livewire + Auth (Breeze)
  ✅ Buat migrasi & model (users, ruangans, fasilitas, reservasis)
  ✅ Seeder data dummy

Week 2 — Fitur Inti
  ✅ CRUD Ruangan (admin) via Livewire
  ✅ CRUD Fasilitas (inline per ruangan)
  ✅ Form Reservasi + validasi bentrok realtime

Week 3 — Fitur Tambahan
  ✅ Jadwal harian per ruangan (Island Livewire)
  ✅ Alur approval admin (status + notifikasi UI)
  ✅ Filter & pencarian reaktif

Week 4 — 3D Landing Page + Polish
  ✅ Implementasi corridor 3D (CSS atau Three.js)
  ✅ Animasi GSAP transisi scene
  ✅ Responsive design, seeder, README
```

---

## 10. README Template (Wajib)

```markdown
# RuangKita — Sistem Reservasi Ruang & Laboratorium

Aplikasi web untuk reservasi ruang kelas dan laboratorium kampus
dengan tampilan landing page 3D immersive.

## Fitur Utama
- Landing page 3D lorong kampus interaktif
- Reservasi ruang dengan validasi bentrok jadwal realtime
- Dashboard admin untuk approval reservasi
- Jadwal harian per ruangan (live update)

## Stack
Laravel 13 · Livewire 4 · MySQL · Tailwind CSS · Three.js · GSAP

## Instalasi
git clone <repo>
cd ruangkita
composer install
npm install
cp .env.example .env
php artisan key:generate
# Atur DB di .env
php artisan migrate --seed
npm run dev
php artisan serve
```

---

## 11. Nilai Tambah (Opsional, Nambah Poin)

- [ ] **Kalender mingguan visual** — tampilan kalender per ruangan
- [ ] **Email/notifikasi** saat reservasi disetujui (Laravel Mail)
- [ ] **Pembatasan jam operasional** — ruangan hanya bisa dipesan 07.00–21.00
- [ ] **Export jadwal** ke PDF (baggikan ke dosen/mahasiswa)
- [ ] **Mode gelap** landing page 3D (atmosfer malam)

---

*Dibuat untuk: Ujian CPMK03 — Pemrograman Web 2, Informatika UNSOED*

# RuangKita — Sistem Reservasi Ruang & Laboratorium

Tugas Besar **Pemrograman Web 2 — Paket 2**.
Aplikasi web reservasi ruang kelas & laboratorium berbasis slot waktu, dengan
**validasi bentrok jadwal realtime** (Livewire) dan **landing page lorong
kampus interaktif** bergaya pixel-art / CRT (stop-motion frame).

## Video Demo
https://youtu.be/vm-TbcmBu3M

## Fitur Utama

- **Landing lorong interaktif** (`/`) — pilih pintu Kelas/Aula atau Lab, animasi
  stop-motion, lalu masuk ke sistem.
- **Ruang reservasi & admin interaktif** — klik **laptop** (panel) atau **papan**
  (jadwal) di dalam ruangan pixel-art.
- **Reservasi** dengan **cek bentrok jadwal realtime** (`wire:model.live`).
- **Jadwal harian** per ruangan, live update (`wire:poll`), juga tampil di papan.
- **Panel admin**: CRUD ruangan + fasilitas (inline), approval reservasi, ringkasan.
- **Auth + role** (admin / user) dengan proteksi route via middleware.

## Stack

Laravel 13 · Livewire 4 · MySQL/MariaDB · Tailwind CSS (Vite) · CSS pixel-art kustom · Lucide icons

## Skema Database

| Tabel | Inti |
|---|---|
| `users` | + `role` (admin/user) |
| `ruangans` | nama, tipe (kelas/lab), kapasitas, lokasi, deskripsi, foto |
| `fasilitas` | ruangan_id, nama_fasilitas |
| `reservasis` | ruangan_id, user_id, tanggal, jam_mulai, jam_selesai, status, keterangan |

Relasi: `Ruangan hasMany Fasilitas/Reservasi`, `User hasMany Reservasi`,
`Reservasi belongsTo Ruangan/User`.

## Instalasi

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate

# atur koneksi DB di .env (default: mysql, database "ruangkita")
# buat database: CREATE DATABASE ruangkita;

php artisan migrate --seed
npm run build      # atau: npm run dev
php artisan serve
```

> **Catatan environment:** butuh ekstensi PHP `pdo_mysql` aktif. Jika `php.ini`
> sistem belum mengaktifkannya, set `PHP_INI_SCAN_DIR` ke folder yang berisi
> `extension=pdo_mysql`, atau aktifkan langsung di `php.ini`.

## Akun Demo (password: `password`)

| Email | Peran | Masuk ke |
|---|---|---|
| `admin@ruangkita.test` | admin | Ruang Admin (`/admin-stage`) |
| `mahasiswa@ruangkita.test` | user | Ruang Reservasi (`/reservasi-stage`) |

User lain: `budi@`, `sari@`, `dewi@`, `andi@ruangkita.test`.

## Rute Utama

| Rute | Komponen | Akses |
|---|---|---|
| `/` | Landing lorong | publik |
| `/login`, `/register` | Auth (Breeze) | tamu |
| `/dashboard` | `RuanganFilter` (grid + filter live) | auth |
| `/reservasi` | `ReservasiForm` (cek bentrok realtime) | auth |
| `/jadwal` | `JadwalHarian` (island + poll) | auth |
| `/reservasi-saya` | `ReservasiSaya` | auth |
| `/reservasi-stage` | Ruang interaktif (laptop→dashboard, papan→jadwal) | auth |
| `/admin` | `Admin\AdminPanel` (CRUD + approval) | admin |
| `/admin-stage` | Ruang admin interaktif | admin |

## Komponen Livewire

`RuanganFilter` · `ReservasiForm` · `JadwalHarian` · `ReservasiSaya` ·
`Admin\AdminPanel`.

## Test

```bash
php artisan test
```

---

*Dibuat untuk Ujian CPMK03 — Pemrograman Web 2, Informatika UNSOED.*

<?php

namespace Database\Seeders;

use App\Models\Reservasi;
use App\Models\Ruangan;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReservasiSeeder extends Seeder
{
    public function run(): void
    {
        // mapping nama -> id berdasarkan urutan seeder ruangan & user
        $ruangan = Ruangan::pluck('id', 'nama');
        $user = User::pluck('id', 'name');

        $data = [
            ['Lab Komputer 1',    'Mahasiswa', '2026-06-12', '09:00', '11:00', 'disetujui', 'Praktikum Pemrograman Web'],
            ['Ruang Kelas A-101', 'Mahasiswa', '2026-06-12', '13:00', '15:00', 'menunggu',  'Diskusi kelompok'],
            ['Aula Serbaguna',    'Budi',      '2026-06-13', '08:00', '12:00', 'menunggu',  'Seminar Nasional'],
            ['Lab Jaringan',      'Sari',      '2026-06-11', '10:00', '12:00', 'ditolak',   'Bentrok jadwal'],
            ['Ruang Kelas A-102', 'Mahasiswa', '2026-06-14', '15:00', '17:00', 'disetujui', 'Bimbingan TA'],
        ];

        foreach ($data as [$namaRuangan, $namaUser, $tanggal, $mulai, $selesai, $status, $ket]) {
            Reservasi::create([
                'ruangan_id' => $ruangan[$namaRuangan],
                'user_id' => $user[$namaUser],
                'tanggal' => $tanggal,
                'jam_mulai' => $mulai,
                'jam_selesai' => $selesai,
                'status' => $status,
                'keterangan' => $ket,
            ]);
        }
    }
}

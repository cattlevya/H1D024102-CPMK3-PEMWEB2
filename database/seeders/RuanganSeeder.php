<?php

namespace Database\Seeders;

use App\Models\Ruangan;
use Illuminate\Database\Seeder;

class RuanganSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nama' => 'Ruang Kelas A-101', 'tipe' => 'kelas', 'kapasitas' => 40, 'lokasi' => 'Gedung A Lt.1',
                'deskripsi' => 'Ruang kelas standar untuk perkuliahan reguler. Dilengkapi proyektor HD, pendingin ruangan, dan koneksi WiFi kampus. Cocok untuk kuliah teori dan presentasi.',
                'foto' => [
                    'https://images.unsplash.com/photo-1497633762265-9d179a990aa6?w=600&auto=format&fit=crop',
                    'https://images.unsplash.com/photo-1580582932707-520aed937b7b?w=600&auto=format&fit=crop',
                    'https://images.unsplash.com/photo-1541339907198-e08756dedf3f?w=600&auto=format&fit=crop'
                ],
                'fasilitas' => ['Proyektor', 'AC', 'Whiteboard', 'WiFi'],
            ],
            [
                'nama' => 'Ruang Kelas A-102', 'tipe' => 'kelas', 'kapasitas' => 30, 'lokasi' => 'Gedung A Lt.1',
                'deskripsi' => 'Ruang kelas kompak untuk kelompok kecil, bimbingan, dan diskusi. Suasana tenang dengan papan tulis lebar.',
                'foto' => [
                    'https://images.unsplash.com/photo-1541339907198-e08756dedf3f?w=600&auto=format&fit=crop',
                    'https://images.unsplash.com/photo-1427504494785-3a9ca7044f45?w=600&auto=format&fit=crop'
                ],
                'fasilitas' => ['Proyektor', 'AC', 'Whiteboard'],
            ],
            [
                'nama' => 'Aula Serbaguna', 'tipe' => 'kelas', 'kapasitas' => 200, 'lokasi' => 'Gedung C Lt.1',
                'deskripsi' => 'Aula besar berkapasitas 200 orang untuk seminar, wisuda, dan acara kampus. Dilengkapi panggung, sound system profesional, dan tata cahaya.',
                'foto' => [
                    'https://images.unsplash.com/photo-1517457373958-b7bdd4587205?w=600&auto=format&fit=crop',
                    'https://images.unsplash.com/photo-1505373877841-8d25f7d46678?w=600&auto=format&fit=crop'
                ],
                'fasilitas' => ['Sound System', 'Panggung', 'AC', 'Proyektor', 'Mic'],
            ],
            [
                'nama' => 'Lab Komputer 1', 'tipe' => 'lab', 'kapasitas' => 30, 'lokasi' => 'Gedung B Lt.2',
                'deskripsi' => 'Laboratorium komputer dengan 30 unit PC spesifikasi tinggi. Ideal untuk praktikum pemrograman, basis data, dan pengujian perangkat lunak.',
                'foto' => [
                    'https://images.unsplash.com/photo-1562774053-701939374585?w=600&auto=format&fit=crop',
                    'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=600&auto=format&fit=crop'
                ],
                'fasilitas' => ['30 PC', 'AC', 'Proyektor', 'WiFi', 'Server'],
            ],
            [
                'nama' => 'Lab Jaringan', 'tipe' => 'lab', 'kapasitas' => 24, 'lokasi' => 'Gedung B Lt.3',
                'deskripsi' => 'Laboratorium khusus jaringan komputer dengan perangkat router dan switch nyata. Digunakan untuk praktikum jaringan, keamanan, dan administrasi sistem.',
                'foto' => [
                    'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=600&auto=format&fit=crop',
                    'https://images.unsplash.com/photo-1544197150-b99a580bb7a8?w=600&auto=format&fit=crop'
                ],
                'fasilitas' => ['24 PC', 'Router Lab', 'Switch', 'AC'],
            ],
        ];

        foreach ($data as $row) {
            $fasilitas = $row['fasilitas'];
            unset($row['fasilitas']);
            $ruangan = Ruangan::create($row);
            foreach ($fasilitas as $nama) {
                $ruangan->fasilitas()->create(['nama_fasilitas' => $nama]);
            }
        }
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kegiatan;

class KegiatanSeeder extends Seeder
{
    public function run()
    {
        Kegiatan::create([
            'judul' => 'Lomba Mewarnai',
            'deskripsi' => 'Kegiatan mewarnai bersama untuk melatih kreativitas dan fokus anak.',
            'tanggal' => '2024-09-01',
            'foto' => 'event-1.jpg',
        ]);

        Kegiatan::create([
            'judul' => 'Peringatan Hari Kartini',
            'deskripsi' => 'Anak-anak mengenakan baju adat dan mengikuti lomba peragaan busana.',
            'tanggal' => '2024-04-21',
            'foto' => 'event-2.jpg',
        ]);

        Kegiatan::create([
            'judul' => 'Pentas Seni Akhir Tahun',
            'deskripsi' => 'Penampilan menyanyi, menari, dan drama kecil dari anak-anak PAUD Al Mubarok.',
            'tanggal' => '2024-12-20',
            'foto' => 'event-3.jpg',
        ]);
    }
}

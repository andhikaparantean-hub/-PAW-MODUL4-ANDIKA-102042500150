<?php

namespace Database\Seeders;

use App\Models\Buku;
use Illuminate\Database\Seeder;

class BukuSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['judul' => 'Pemrograman Laravel',       'penulis' => 'Taylor Otwell',     'penerbit' => 'Informatika', 'tahun_terbit' => 2023, 'stok' => 10],
            ['judul' => 'Basis Data',                'penulis' => 'Fathansyah',        'penerbit' => 'Informatika', 'tahun_terbit' => 2020, 'stok' => 8],
            ['judul' => 'Algoritma dan Pemrograman', 'penulis' => 'Rinaldi Munir',     'penerbit' => 'Informatika', 'tahun_terbit' => 2019, 'stok' => 5],
            ['judul' => 'Rekayasa Perangkat Lunak',  'penulis' => 'Roger S. Pressman', 'penerbit' => 'Andi',        'tahun_terbit' => 2018, 'stok' => 3],
            ['judul' => 'Sistem Informasi',          'penulis' => 'Kenneth C. Laudon', 'penerbit' => 'Salemba',     'tahun_terbit' => 2017, 'stok' => 0],
            ['judul' => 'Jaringan Komputer',         'penulis' => 'Andrew Tanenbaum',  'penerbit' => 'Andi',        'tahun_terbit' => 2021, 'stok' => 6],
        ];

        foreach ($data as $item) {
            Buku::firstOrCreate(['judul' => $item['judul']], $item);
        }
    }
}
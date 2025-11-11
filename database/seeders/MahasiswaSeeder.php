<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Mahasiswa; // Sesuaikan path model Anda jika berbeda

class MahasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Hapus data lama jika ingin seeder selalu fresh
        // Mahasiswa::truncate(); 

        $data = [
            [
                'nama' => 'Budi Santoso',
                'nim' => '1120001',
                'jurusan' => 'Sistem Informasi',
                'alamat' => 'Jl. Merdeka No. 10, Bandung',
                'email' => 'budi.santoso@contoh.com',
            ],
            [
                'nama' => 'Siti Aminah',
                'nim' => '1120002',
                'jurusan' => 'Teknik Informatika',
                'alamat' => 'Perumahan Indah Blok C5, Jakarta',
                'email' => 'siti.aminah@contoh.com',
            ],
            [
                'nama' => 'Joko Susilo',
                'nim' => '1120003',
                'jurusan' => 'Sistem Informasi',
                'alamat' => 'Komp. Sari Asih, Bogor',
                'email' => 'joko.susilo@contoh.com',
            ],
            [
                'nama' => 'Maria Ginting',
                'nim' => '1120004',
                'jurusan' => 'Teknik Elektro',
                'alamat' => null, // Contoh data null
                'email' => 'maria.ginting@contoh.com',
            ],
        ];

        foreach ($data as $mahasiswa) {
            Mahasiswa::create($mahasiswa);
        }
    }
}
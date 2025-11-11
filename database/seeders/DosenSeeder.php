<?php

// database/seeders/DosenSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Dosen; // Asumsi Model bernama Dosen

class DosenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Hapus data lama (opsional, untuk memastikan data selalu fresh)
        // Dosen::truncate(); 

        $data = [
            [
                'nama' => 'Dr. Rina Puspita, S.Kom., M.T.',
                'nip' => 'D1001',
                'email' => 'rina.puspita@univ.ac.id',
                'alamat' => 'Jl. Pahlawan No. 5, Kota Bandung',
            ],
            [
                'nama' => 'Prof. Dr. Ir. Bima Sakti',
                'nip' => 'D1002',
                'email' => 'bima.sakti@univ.ac.id',
                'alamat' => 'Perumahan Sejahtera Blok A1, Jakarta',
            ],
            [
                'nama' => 'Iwan Setiawan, M.Sc.',
                'nip' => 'D1003',
                'email' => 'iwan.setiawan@univ.ac.id',
                'alamat' => 'Komp. Cipta Rasa, Bogor',
            ],
            [
                'nama' => 'Siska Dewi, Ph.D.',
                'nip' => 'D1004',
                'email' => 'siska.dewi@univ.ac.id',
                'alamat' => null, // Contoh data null
            ],
        ];

        foreach ($data as $dosen) {
            Dosen::create($dosen);
        }
    }
}

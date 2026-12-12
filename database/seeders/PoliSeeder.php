<?php

namespace Database\Seeders;

use App\Models\Poli;
use Illuminate\Database\Seeder;

class PoliSeeder extends Seeder
{
    public function run(): void
    {
        $polis = [
            [
                'kode_poli' => 'U',
                'nama_poli' => 'Poli Umum',
                'deskripsi' => 'Pelayanan pemeriksaan kesehatan umum.',
                'is_active' => true,
            ],
            [
                'kode_poli' => 'G',
                'nama_poli' => 'Poli Gigi',
                'deskripsi' => 'Pelayanan pemeriksaan dan perawatan gigi.',
                'is_active' => true,
            ],
            [
                'kode_poli' => 'A',
                'nama_poli' => 'Poli Anak',
                'deskripsi' => 'Pelayanan pemeriksaan kesehatan anak.',
                'is_active' => true,
            ],
        ];

        foreach ($polis as $poli) {
            Poli::updateOrCreate(
                ['kode_poli' => $poli['kode_poli']],
                $poli
            );
        }
    }
}

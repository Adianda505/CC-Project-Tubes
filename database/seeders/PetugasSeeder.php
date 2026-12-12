<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PetugasSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'petugas@smartqueue.test'],
            [
                'name' => 'Petugas Rumah Sakit',
                'password' => Hash::make('Petugas123!'),
                'role' => 'petugas',
            ]
        );
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ADMIN
        User::create([
            'name' => 'Admin LMS',
            'username' => 'admin',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);
        // DOSEN
        User::create([
            'name' => 'Yuliawati Yunus',
            'username' => '1006079101',
            'password' => Hash::make('dosen123'),
            'role' => 'dosen',
            'nidn' => '1006079101',
        ]);
        // MAHASISWA
        // User::create([
        //     'name'     => 'Ahsan Ansharullah',
        //     'username' => 'mahasiswa1',
        //     'password' => Hash::make('mahasiswa123'),
        //     'role'     => 'mahasiswa',
        //     'no_bp'    => '23101152630208',
        // ]);
    }
}

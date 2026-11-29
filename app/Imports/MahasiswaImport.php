<?php

namespace App\Imports;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToCollection;
use Illuminate\Support\Collection;

class MahasiswaImport implements ToCollection
{
    public function collection(Collection $rows)
    {
        // skip header
        $rows->shift();

        foreach ($rows as $row) {

            $nama = trim($row[2]);   // nama
            $nobp = trim($row[1]);   // nobp

            // Skip jika sudah ada
            if (User::where('username', $nobp)->exists()) {
                continue;
            }

            $password = $this->generatePassword($nama);

            User::create([
                'name'     => $nama,
                'username' => $nobp,
                'role'     => 'mahasiswa',
                'password' => Hash::make($password),
            ]);
        }
    }

    private function generatePassword(string $nama): string
    {
        $nama = preg_replace('/\s+/', '', strtolower($nama));

        $awal  = substr($nama, 0, 2);
        $akhir = substr($nama, -2);

        return $awal . rand(100, 999) . $akhir;
    }
}

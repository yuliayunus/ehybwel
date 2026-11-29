<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Kelas;
use App\Models\MataKuliah;

class LaporanController extends Controller
{
    public function index()
    {
        $data = [
            'totalUser'      => User::count(),
            'totalAdmin'     => User::where('role', 'admin')->count(),
            'totalDosen'     => User::where('role', 'dosen')->count(),
            'totalMahasiswa' => User::where('role', 'mahasiswa')->count(),
            'totalKelas'     => Kelas::count(),
            'totalMatkul'    => MataKuliah::count(),
        ];

        return view('admin.laporan.index', compact('data'));
    }
}

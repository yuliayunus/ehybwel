<?php

namespace App\Http\Controllers\Admin;
use App\Models\HelpdeskMessage;

use App\Http\Controllers\Controller;
use App\Models\MataKuliah;
use App\Models\Kelas;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard.admin', [
            'totalMataKuliah' => MataKuliah::count(),
            'totalKelas' => Kelas::count(),
            'totalDosen' => User::where('role', 'dosen')->count(),
            'totalMahasiswa' => User::where('role', 'mahasiswa')->count(),
        ]);

        $unreadHelpdesk = HelpdeskMessage::where('sender_type','student')
            ->where('is_read', false)
            ->count();

        return view('admin.dashboard', [
            'totalMataKuliah' => $totalMataKuliah,
            'totalKelas' => $totalKelas,
            'totalDosen' => $totalDosen,
            'totalMahasiswa' => $totalMahasiswa,
            'unreadHelpdesk' => $unreadHelpdesk, 
        ]);
    }
    
}

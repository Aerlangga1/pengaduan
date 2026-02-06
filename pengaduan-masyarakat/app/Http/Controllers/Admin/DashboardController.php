<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        // Admin/Petugas Dashboard
        if ($user->role === 'admin' || $user->role === 'petugas') {
            $stats = [
                'total' => Pengaduan::count(),
                'pending' => Pengaduan::where('status', 'pending')->count(),
                'diproses' => Pengaduan::where('status', 'diproses')->count(),
                'selesai' => Pengaduan::where('status', 'selesai')->count(),
                'total_masyarakat' => User::where('role', 'masyarakat')->count(),
                'total_petugas' => User::where('role', 'petugas')->count(),
                'total_berita' => \App\Models\Berita::count(),
            ];

            return view('admin.dashboard', compact('stats'));
        }
        
        // Masyarakat Dashboard
        $beritas = \App\Models\Berita::latest()->take(3)->get();
        return view('dashboard', compact('beritas'));
    }
}


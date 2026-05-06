<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Peminjaman;
use App\Models\Pengaduan;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_barang' => Barang::count(),
            'total_siswa' => User::where('role', 'siswa')->count(),
            'peminjaman_pending' => Peminjaman::where('status', 'pending')->count(),
            'pengaduan_pending' => Pengaduan::where('status', 'pending')->count(),
            'peminjaman_aktif' => Peminjaman::where('status', 'dipinjam')->count(),
        ];

        $peminjaman_terbaru = Peminjaman::with(['user', 'barang'])
            ->latest()
            ->take(5)
            ->get();

        $pengaduan_terbaru = Pengaduan::with(['user', 'barang'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'peminjaman_terbaru', 'pengaduan_terbaru'));
    }
}

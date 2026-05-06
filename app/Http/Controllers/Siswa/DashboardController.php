<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Barang;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        $stats = [
            'total_peminjaman' => $user->peminjamans()->count(),
            'peminjaman_aktif' => $user->peminjamans()->whereIn('status', ['disetujui', 'dipinjam'])->count(),
            'total_pengaduan' => $user->pengaduans()->count(),
            'pengaduan_pending' => $user->pengaduans()->where('status', 'pending')->count(),
        ];

        $peminjaman_terbaru = $user->peminjamans()
            ->with('barang')
            ->latest()
            ->take(5)
            ->get();

        $pengaduan_terbaru = $user->pengaduans()
            ->with('barang')
            ->latest()
            ->take(5)
            ->get();

        $barang_tersedia = Barang::where('tersedia', '>', 0)
            ->where('kondisi', 'baik')
            ->take(6)
            ->get();

        return view('siswa.dashboard', compact('stats', 'peminjaman_terbaru', 'pengaduan_terbaru', 'barang_tersedia'));
    }
}

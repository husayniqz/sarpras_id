<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $query = Peminjaman::with(['user', 'barang']);

        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        $peminjamans = $query->latest()->paginate(10);
        return view('admin.peminjaman.index', compact('peminjamans'));
    }

    public function show(Peminjaman $peminjaman)
    {
        $peminjaman->load(['user', 'barang']);
        return view('admin.peminjaman.show', compact('peminjaman'));
    }

    public function approve(Request $request, Peminjaman $peminjaman)
    {
        $request->validate([
            'catatan_admin' => 'nullable|string',
        ]);

        $barang = $peminjaman->barang;
        
        if ($barang->tersedia < $peminjaman->jumlah) {
            return back()->with('error', 'Stok barang tidak mencukupi.');
        }

        $barang->decrement('tersedia', $peminjaman->jumlah);

        $peminjaman->update([
            'status' => 'disetujui',
            'catatan_admin' => $request->catatan_admin,
        ]);

        return back()->with('success', 'Peminjaman disetujui.');
    }

    public function reject(Request $request, Peminjaman $peminjaman)
    {
        $request->validate([
            'catatan_admin' => 'required|string',
        ]);

        $peminjaman->update([
            'status' => 'ditolak',
            'catatan_admin' => $request->catatan_admin,
        ]);

        return back()->with('success', 'Peminjaman ditolak.');
    }

    public function return(Request $request, Peminjaman $peminjaman)
    {
        $peminjaman->barang->increment('tersedia', $peminjaman->jumlah);

        $peminjaman->update([
            'status' => 'dikembalikan',
            'tanggal_kembali_aktual' => now(),
            'catatan_admin' => $request->catatan_admin,
        ]);

        return back()->with('success', 'Barang telah dikembalikan.');
    }

    public function markBorrowed(Peminjaman $peminjaman)
    {
        $peminjaman->update(['status' => 'dipinjam']);
        return back()->with('success', 'Status diubah menjadi dipinjam.');
    }
}

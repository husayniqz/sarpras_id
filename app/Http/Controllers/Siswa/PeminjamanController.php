<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjamans = auth()->user()->peminjamans()
            ->with('barang')
            ->latest()
            ->paginate(10);

        return view('siswa.peminjaman.index', compact('peminjamans'));
    }

    public function create()
    {
        $barangs = Barang::where('tersedia', '>', 0)
            ->where('kondisi', 'baik')
            ->get();

        return view('siswa.peminjaman.create', compact('barangs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal_pinjam' => 'required|date|after_or_equal:today',
            'tanggal_kembali_rencana' => 'required|date|after:tanggal_pinjam',
            'keperluan' => 'required|string|max:500',
        ]);

        $barang = Barang::findOrFail($validated['barang_id']);

        if ($barang->tersedia < $validated['jumlah']) {
            return back()->withErrors(['jumlah' => 'Jumlah yang tersedia tidak mencukupi.'])
                ->withInput();
        }

        Peminjaman::create([
            'user_id' => auth()->id(),
            'barang_id' => $validated['barang_id'],
            'jumlah' => $validated['jumlah'],
            'tanggal_pinjam' => $validated['tanggal_pinjam'],
            'tanggal_kembali_rencana' => $validated['tanggal_kembali_rencana'],
            'keperluan' => $validated['keperluan'],
            'status' => 'pending',
        ]);

        return redirect()->route('siswa.peminjaman.index')
            ->with('success', 'Permohonan peminjaman berhasil diajukan.');
    }

    public function show(Peminjaman $peminjaman)
    {
        if ($peminjaman->user_id !== auth()->id()) {
            abort(403);
        }

        $peminjaman->load('barang');
        return view('siswa.peminjaman.show', compact('peminjaman'));
    }

    public function cancel(Peminjaman $peminjaman)
    {
        if ($peminjaman->user_id !== auth()->id()) {
            abort(403);
        }

        if ($peminjaman->status !== 'pending') {
            return back()->with('error', 'Hanya peminjaman dengan status pending yang dapat dibatalkan.');
        }

        $peminjaman->delete();

        return redirect()->route('siswa.peminjaman.index')
            ->with('success', 'Peminjaman berhasil dibatalkan.');
    }
}

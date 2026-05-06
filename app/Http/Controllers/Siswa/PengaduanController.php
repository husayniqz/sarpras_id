<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PengaduanController extends Controller
{
    public function index()
    {
        $pengaduans = auth()->user()->pengaduans()
            ->with('barang')
            ->latest()
            ->paginate(10);

        return view('siswa.pengaduan.index', compact('pengaduans'));
    }

    public function create()
    {
        $barangs = Barang::all();
        return view('siswa.pengaduan.create', compact('barangs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'barang_id' => 'nullable|exists:barangs,id',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'lokasi_kerusakan' => 'required|string|max:255',
            'tingkat_kerusakan' => 'required|in:ringan,sedang,berat',
            'foto_bukti' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $validated['user_id'] = auth()->id();
        $validated['status'] = 'pending';

        if ($request->hasFile('foto_bukti')) {
            $validated['foto_bukti'] = $request->file('foto_bukti')->store('pengaduan', 'public');
        }

        Pengaduan::create($validated);

        return redirect()->route('siswa.pengaduan.index')
            ->with('success', 'Pengaduan berhasil diajukan.');
    }

    public function show(Pengaduan $pengaduan)
    {
        if ($pengaduan->user_id !== auth()->id()) {
            abort(403);
        }

        $pengaduan->load('barang');
        return view('siswa.pengaduan.show', compact('pengaduan'));
    }
}

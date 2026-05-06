@extends('layouts.app')

@section('title', 'Detail Pengaduan - SARPRASSMKDJ')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('admin.pengaduan.index') }}" class="text-primary-500 hover:text-primary-700 flex items-center">
            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            Kembali
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-md p-8">
        <div class="flex justify-between items-start mb-6">
            <h1 class="text-2xl font-bold text-primary-700">{{ $pengaduan->judul }}</h1>
            <span class="px-4 py-2 rounded-full text-sm font-medium
                @if($pengaduan->status == 'pending') bg-yellow-100 text-yellow-700
                @elseif($pengaduan->status == 'diproses') bg-blue-100 text-blue-700
                @elseif($pengaduan->status == 'selesai') bg-green-100 text-green-700
                @else bg-red-100 text-red-700 @endif">
                {{ ucfirst($pengaduan->status) }}
            </span>
        </div>

        <div class="grid md:grid-cols-2 gap-6 mb-6">
            <div class="bg-primary-50 p-4 rounded-lg">
                <h3 class="font-semibold text-primary-700 mb-3">Data Pelapor</h3>
                <p><strong>Nama:</strong> {{ $pengaduan->user->name }}</p>
                <p><strong>NIS:</strong> {{ $pengaduan->user->nis }}</p>
                <p><strong>Kelas:</strong> {{ $pengaduan->user->kelas }}</p>
            </div>

            <div class="bg-primary-50 p-4 rounded-lg">
                <h3 class="font-semibold text-primary-700 mb-3">Info Kerusakan</h3>
                <p><strong>Lokasi:</strong> {{ $pengaduan->lokasi_kerusakan }}</p>
                <p><strong>Tingkat:</strong> 
                    <span class="px-2 py-1 text-xs rounded-full 
                        @if($pengaduan->tingkat_kerusakan == 'ringan') bg-green-100 text-green-700
                        @elseif($pengaduan->tingkat_kerusakan == 'sedang') bg-yellow-100 text-yellow-700
                        @else bg-red-100 text-red-700 @endif">
                        {{ ucfirst($pengaduan->tingkat_kerusakan) }}
                    </span>
                </p>
                @if($pengaduan->barang)
                <p><strong>Barang:</strong> {{ $pengaduan->barang->nama_barang }}</p>
                @endif
                <p><strong>Tanggal Lapor:</strong> {{ $pengaduan->created_at->format('d M Y H:i') }}</p>
            </div>
        </div>

        <div class="bg-gray-50 p-4 rounded-lg mb-6">
            <h3 class="font-semibold text-gray-700 mb-2">Deskripsi Kerusakan</h3>
            <p class="text-gray-600">{{ $pengaduan->deskripsi }}</p>
        </div>

        @if($pengaduan->foto_bukti)
        <div class="mb-6">
            <h3 class="font-semibold text-gray-700 mb-2">Foto Bukti</h3>
            <img src="{{ Storage::url($pengaduan->foto_bukti) }}" class="rounded-lg max-w-md">
        </div>
        @endif

        @if($pengaduan->tanggapan_admin)
        <div class="bg-blue-50 p-4 rounded-lg mb-6">
            <h3 class="font-semibold text-blue-700 mb-2">Tanggapan Admin</h3>
            <p class="text-gray-600">{{ $pengaduan->tanggapan_admin }}</p>
        </div>
        @endif

        <!-- Action Form -->
        @if($pengaduan->status != 'selesai' && $pengaduan->status != 'ditolak')
        <div class="border-t pt-6">
            <h3 class="font-semibold text-gray-700 mb-4">Update Status</h3>
            
            <form action="{{ route('admin.pengaduan.status', $pengaduan) }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Status</label>
                    <select name="status" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-400" required>
                        <option value="pending" {{ $pengaduan->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="diproses" {{ $pengaduan->status == 'diproses' ? 'selected' : '' }}>Diproses</option>
                        <option value="selesai">Selesai</option>
                        <option value="ditolak">Ditolak</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Tanggapan</label>
                    <textarea name="tanggapan_admin" rows="3" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-400">{{ $pengaduan->tanggapan_admin }}</textarea>
                </div>

                <button type="submit" class="w-full bg-primary-500 text-white py-3 rounded-lg font-semibold hover:bg-primary-600">
                    Update Status
                </button>
            </form>
        </div>
        @endif
    </div>
</div>
@endsection

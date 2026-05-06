@extends('layouts.app')

@section('title', 'Detail Pengaduan - SARPRASSMKDJ')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('siswa.pengaduan.index') }}" class="text-primary-500 hover:text-primary-700 flex items-center">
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

        <div class="bg-primary-50 p-4 rounded-lg mb-6">
            <h3 class="font-semibold text-primary-700 mb-3">Informasi Pengaduan</h3>
            <div class="grid md:grid-cols-2 gap-4">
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
                <p><strong>Barang Terkait:</strong> {{ $pengaduan->barang->nama_barang }}</p>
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
            <img src="{{ Storage::url($pengaduan->foto_bukti) }}" class="rounded-lg max-w-full">
        </div>
        @endif

        @if($pengaduan->tanggapan_admin)
        <div class="bg-blue-50 p-4 rounded-lg">
            <h3 class="font-semibold text-blue-700 mb-2">Tanggapan Admin</h3>
            <p class="text-gray-600">{{ $pengaduan->tanggapan_admin }}</p>
        </div>
        @endif
    </div>
</div>
@endsection

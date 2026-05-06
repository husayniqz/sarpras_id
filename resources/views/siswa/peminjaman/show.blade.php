@extends('layouts.app')

@section('title', 'Detail Peminjaman - SARPRASSMKDJ')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('siswa.peminjaman.index') }}" class="text-primary-500 hover:text-primary-700 flex items-center">
            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            Kembali
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-md p-8">
        <div class="flex justify-between items-start mb-6">
            <h1 class="text-2xl font-bold text-primary-700">Detail Peminjaman</h1>
            <span class="px-4 py-2 rounded-full text-sm font-medium
                @if($peminjaman->status == 'pending') bg-yellow-100 text-yellow-700
                @elseif($peminjaman->status == 'disetujui') bg-green-100 text-green-700
                @elseif($peminjaman->status == 'ditolak') bg-red-100 text-red-700
                @elseif($peminjaman->status == 'dipinjam') bg-blue-100 text-blue-700
                @else bg-gray-100 text-gray-700 @endif">
                {{ ucfirst($peminjaman->status) }}
            </span>
        </div>

        <div class="bg-primary-50 p-4 rounded-lg mb-6">
            <h3 class="font-semibold text-primary-700 mb-3">Informasi Barang</h3>
            <p><strong>Nama:</strong> {{ $peminjaman->barang->nama_barang }}</p>
            <p><strong>Kode:</strong> {{ $peminjaman->barang->kode_barang }}</p>
            <p><strong>Lokasi:</strong> {{ $peminjaman->barang->lokasi }}</p>
            <p><strong>Jumlah Dipinjam:</strong> {{ $peminjaman->jumlah }}</p>
        </div>

        <div class="bg-gray-50 p-4 rounded-lg mb-6">
            <h3 class="font-semibold text-gray-700 mb-3">Detail Peminjaman</h3>
            <div class="grid md:grid-cols-2 gap-4">
                <p><strong>Tanggal Pinjam:</strong> {{ $peminjaman->tanggal_pinjam->format('d M Y') }}</p>
                <p><strong>Rencana Kembali:</strong> {{ $peminjaman->tanggal_kembali_rencana->format('d M Y') }}</p>
                @if($peminjaman->tanggal_kembali_aktual)
                <p><strong>Tanggal Dikembalikan:</strong> {{ $peminjaman->tanggal_kembali_aktual->format('d M Y') }}</p>
                @endif
            </div>
            <p class="mt-3"><strong>Keperluan:</strong></p>
            <p class="text-gray-600">{{ $peminjaman->keperluan }}</p>
        </div>

        @if($peminjaman->catatan_admin)
        <div class="bg-blue-50 p-4 rounded-lg">
            <h3 class="font-semibold text-blue-700 mb-2">Catatan Admin</h3>
            <p class="text-gray-600">{{ $peminjaman->catatan_admin }}</p>
        </div>
        @endif
    </div>
</div>
@endsection

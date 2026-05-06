@extends('layouts.app')

@section('title', 'Dashboard Admin - SARPRASSMKDJ')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-primary-700">Dashboard Admin</h1>
    <p class="text-gray-600">Selamat datang kembali, {{ auth()->user()->name }}!</p>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-primary-500">
        <div class="flex items-center">
            <div class="bg-primary-100 p-3 rounded-full">
                <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-gray-500 text-sm">Total Barang</p>
                <p class="text-2xl font-bold text-primary-700">{{ $stats['total_barang'] }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-green-500">
        <div class="flex items-center">
            <div class="bg-green-100 p-3 rounded-full">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-gray-500 text-sm">Total Siswa</p>
                <p class="text-2xl font-bold text-green-700">{{ $stats['total_siswa'] }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-yellow-500">
        <div class="flex items-center">
            <div class="bg-yellow-100 p-3 rounded-full">
                <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-gray-500 text-sm">Peminjaman Pending</p>
                <p class="text-2xl font-bold text-yellow-700">{{ $stats['peminjaman_pending'] }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-red-500">
        <div class="flex items-center">
            <div class="bg-red-100 p-3 rounded-full">
                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-gray-500 text-sm">Pengaduan Pending</p>
                <p class="text-2xl font-bold text-red-700">{{ $stats['pengaduan_pending'] }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-purple-500">
        <div class="flex items-center">
            <div class="bg-purple-100 p-3 rounded-full">
                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-gray-500 text-sm">Peminjaman Aktif</p>
                <p class="text-2xl font-bold text-purple-700">{{ $stats['peminjaman_aktif'] }}</p>
            </div>
        </div>
    </div>
</div>

<div class="grid md:grid-cols-2 gap-8">
    <!-- Peminjaman Terbaru -->
    <div class="bg-white rounded-xl shadow-md p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-semibold text-primary-700">Peminjaman Terbaru</h2>
            <a href="{{ route('admin.peminjaman.index') }}" class="text-primary-500 hover:text-primary-700 text-sm">Lihat Semua →</a>
        </div>
        <div class="space-y-3">
            @forelse($peminjaman_terbaru as $p)
            <div class="flex items-center justify-between p-3 bg-primary-50 rounded-lg">
                <div>
                    <p class="font-medium text-gray-800">{{ $p->user->name }}</p>
                    <p class="text-sm text-gray-500">{{ $p->barang->nama_barang }}</p>
                </div>
                <span class="px-3 py-1 text-xs rounded-full 
                    @if($p->status == 'pending') bg-yellow-100 text-yellow-700
                    @elseif($p->status == 'disetujui') bg-green-100 text-green-700
                    @elseif($p->status == 'ditolak') bg-red-100 text-red-700
                    @elseif($p->status == 'dipinjam') bg-blue-100 text-blue-700
                    @else bg-gray-100 text-gray-700 @endif">
                    {{ ucfirst($p->status) }}
                </span>
            </div>
            @empty
            <p class="text-gray-500 text-center py-4">Belum ada peminjaman</p>
            @endforelse
        </div>
    </div>

    <!-- Pengaduan Terbaru -->
    <div class="bg-white rounded-xl shadow-md p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-semibold text-primary-700">Pengaduan Terbaru</h2>
            <a href="{{ route('admin.pengaduan.index') }}" class="text-primary-500 hover:text-primary-700 text-sm">Lihat Semua →</a>
        </div>
        <div class="space-y-3">
            @forelse($pengaduan_terbaru as $a)
            <div class="flex items-center justify-between p-3 bg-primary-50 rounded-lg">
                <div>
                    <p class="font-medium text-gray-800">{{ $a->judul }}</p>
                    <p class="text-sm text-gray-500">{{ $a->user->name }} - {{ $a->lokasi_kerusakan }}</p>
                </div>
                <span class="px-3 py-1 text-xs rounded-full 
                    @if($a->status == 'pending') bg-yellow-100 text-yellow-700
                    @elseif($a->status == 'diproses') bg-blue-100 text-blue-700
                    @elseif($a->status == 'selesai') bg-green-100 text-green-700
                    @else bg-red-100 text-red-700 @endif">
                    {{ ucfirst($a->status) }}
                </span>
            </div>
            @empty
            <p class="text-gray-500 text-center py-4">Belum ada pengaduan</p>
            @endforelse
        </div>
    </div>
</div>
@endsection

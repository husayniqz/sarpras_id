@extends('layouts.app')

@section('title', 'SARPRASSMKDJ - Sistem Sarana Prasarana')

@section('content')
<div class="text-center py-16">
    <div class="bg-white rounded-2xl shadow-xl p-12 max-w-4xl mx-auto">
        <div class="bg-primary-500 text-white p-6 rounded-full w-24 h-24 mx-auto mb-8 flex items-center justify-center">
            <svg class="w-14 h-14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
            </svg>
        </div>
        
        <h1 class="text-4xl font-bold text-primary-700 mb-4">SARPRASSMKDJ</h1>
        <p class="text-xl text-gray-600 mb-8">Sistem Pengaduan Barang Rusak & Peminjaman Barang</p>
        
        <div class="grid md:grid-cols-2 gap-8 mt-12">
            <div class="bg-primary-50 p-6 rounded-xl">
                <div class="bg-primary-400 text-white p-4 rounded-full w-16 h-16 mx-auto mb-4 flex items-center justify-center">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-primary-700 mb-2">Pengaduan Barang Rusak</h3>
                <p class="text-gray-600">Laporkan kerusakan sarana dan prasarana sekolah dengan mudah dan cepat.</p>
            </div>
            
            <div class="bg-primary-50 p-6 rounded-xl">
                <div class="bg-primary-400 text-white p-4 rounded-full w-16 h-16 mx-auto mb-4 flex items-center justify-center">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-primary-700 mb-2">Peminjaman Barang</h3>
                <p class="text-gray-600">Ajukan peminjaman barang untuk kegiatan sekolah secara online.</p>
            </div>
        </div>

        @guest
        <div class="mt-12 flex justify-center space-x-4">
            <a href="{{ route('login') }}" class="bg-white border-2 border-primary-500 text-primary-600 px-8 py-3 rounded-lg font-semibold hover:bg-primary-50 transition">
                Login
            </a>
            <a href="{{ route('register') }}" class="bg-primary-500 text-white px-8 py-3 rounded-lg font-semibold hover:bg-primary-600 transition">
                Daftar Sekarang
            </a>
        </div>
        @endguest
    </div>
</div>
@endsection

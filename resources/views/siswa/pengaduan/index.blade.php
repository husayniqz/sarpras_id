@extends('layouts.app')

@section('title', 'Riwayat Pengaduan - SARPRASSMKDJ')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold text-primary-700">Riwayat Pengaduan</h1>
    <a href="{{ route('siswa.pengaduan.create') }}" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 flex items-center">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
        </svg>
        Buat Pengaduan
    </a>
</div>

<div class="bg-white rounded-xl shadow-md overflow-hidden">
    <table class="w-full">
        <thead class="bg-primary-100">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-semibold text-primary-700 uppercase">Judul</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-primary-700 uppercase">Lokasi</th>
                <th class="px-6 py-3 text-center text-xs font-semibold text-primary-700 uppercase">Tingkat</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-primary-700 uppercase">Tanggal</th>
                <th class="px-6 py-3 text-center text-xs font-semibold text-primary-700 uppercase">Status</th>
                <th class="px-6 py-3 text-center text-xs font-semibold text-primary-700 uppercase">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @forelse($pengaduans as $a)
            <tr class="hover:bg-primary-50">
                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ Str::limit($a->judul, 30) }}</td>
                <td class="px-6 py-4 text-sm text-gray-600">{{ $a->lokasi_kerusakan }}</td>
                <td class="px-6 py-4 text-center">
                    <span class="px-2 py-1 text-xs rounded-full 
                        @if($a->tingkat_kerusakan == 'ringan') bg-green-100 text-green-700
                        @elseif($a->tingkat_kerusakan == 'sedang') bg-yellow-100 text-yellow-700
                        @else bg-red-100 text-red-700 @endif">
                        {{ ucfirst($a->tingkat_kerusakan) }}
                    </span>
                </td>
                <td class="px-6 py-4 text-sm text-gray-600">{{ $a->created_at->format('d M Y') }}</td>
                <td class="px-6 py-4 text-center">
                    <span class="px-3 py-1 text-xs rounded-full 
                        @if($a->status == 'pending') bg-yellow-100 text-yellow-700
                        @elseif($a->status == 'diproses') bg-blue-100 text-blue-700
                        @elseif($a->status == 'selesai') bg-green-100 text-green-700
                        @else bg-red-100 text-red-700 @endif">
                        {{ ucfirst($a->status) }}
                    </span>
                </td>
                <td class="px-6 py-4 text-center">
                    <a href="{{ route('siswa.pengaduan.show', $a) }}" class="text-primary-500 hover:text-primary-700">Detail</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-8 text-center text-gray-500">Belum ada data pengaduan</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $pengaduans->links() }}
</div>
@endsection

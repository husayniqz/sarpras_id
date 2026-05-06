@extends('layouts.app')

@section('title', 'Kelola Barang - SARPRASSMKDJ')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold text-primary-700">Kelola Barang</h1>
    <a href="{{ route('admin.barang.create') }}" class="bg-primary-500 text-white px-4 py-2 rounded-lg hover:bg-primary-600 flex items-center">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
        </svg>
        Tambah Barang
    </a>
</div>

<div class="bg-white rounded-xl shadow-md overflow-hidden">
    <table class="w-full">
        <thead class="bg-primary-100">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-semibold text-primary-700 uppercase">Kode</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-primary-700 uppercase">Nama Barang</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-primary-700 uppercase">Kategori</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-primary-700 uppercase">Lokasi</th>
                <th class="px-6 py-3 text-center text-xs font-semibold text-primary-700 uppercase">Jumlah</th>
                <th class="px-6 py-3 text-center text-xs font-semibold text-primary-700 uppercase">Tersedia</th>
                <th class="px-6 py-3 text-center text-xs font-semibold text-primary-700 uppercase">Kondisi</th>
                <th class="px-6 py-3 text-center text-xs font-semibold text-primary-700 uppercase">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @forelse($barangs as $barang)
            <tr class="hover:bg-primary-50">
                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $barang->kode_barang }}</td>
                <td class="px-6 py-4">
                    <div class="flex items-center">
                        @if($barang->foto)
                        <img src="{{ Storage::url($barang->foto) }}" class="w-10 h-10 rounded-lg object-cover mr-3">
                        @endif
                        <span class="text-sm text-gray-900">{{ $barang->nama_barang }}</span>
                    </div>
                </td>
                <td class="px-6 py-4 text-sm text-gray-600">{{ $barang->kategori }}</td>
                <td class="px-6 py-4 text-sm text-gray-600">{{ $barang->lokasi }}</td>
                <td class="px-6 py-4 text-sm text-center text-gray-600">{{ $barang->jumlah }}</td>
                <td class="px-6 py-4 text-sm text-center">
                    <span class="px-2 py-1 rounded-full {{ $barang->tersedia > 0 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                        {{ $barang->tersedia }}
                    </span>
                </td>
                <td class="px-6 py-4 text-center">
                    <span class="px-2 py-1 text-xs rounded-full 
                        @if($barang->kondisi == 'baik') bg-green-100 text-green-700
                        @elseif($barang->kondisi == 'rusak_ringan') bg-yellow-100 text-yellow-700
                        @else bg-red-100 text-red-700 @endif">
                        {{ str_replace('_', ' ', ucfirst($barang->kondisi)) }}
                    </span>
                </td>
                <td class="px-6 py-4 text-center">
                    <div class="flex justify-center space-x-2">
                        <a href="{{ route('admin.barang.edit', $barang) }}" class="text-primary-500 hover:text-primary-700">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </a>
                        <form action="{{ route('admin.barang.destroy', $barang) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="px-6 py-8 text-center text-gray-500">Belum ada data barang</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $barangs->links() }}
</div>
@endsection

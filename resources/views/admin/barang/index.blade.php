@extends('layouts.app')

@section('title', 'Manajemen Barang - Admin')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Data Barang Sarpras</h2>
    <a href="{{ route('admin.barang.create') }}" class="bg-primary-500 hover:bg-primary-600 text-white px-4 py-2 rounded-lg flex items-center transition shadow-sm">
        <i class="fas fa-plus mr-2"></i> Tambah Barang
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-50 text-gray-600 text-sm uppercase">
                <tr>
                    <th class="px-6 py-4 font-semibold">Foto</th>
                    <th class="px-6 py-4 font-semibold">Kode</th>
                    <th class="px-6 py-4 font-semibold">Nama Barang</th>
                    <th class="px-6 py-4 font-semibold">Stok (Total/Tersedia)</th>
                    <th class="px-6 py-4 font-semibold">Kondisi</th>
                    <th class="px-6 py-4 font-semibold text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($barangs as $barang)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4">
                        @if($barang->foto)
                            <img src="{{ asset('storage/' . $barang->foto) }}" class="w-12 h-12 object-cover rounded-md shadow-sm">
                        @else
                            <div class="w-12 h-12 bg-gray-100 flex items-center justify-center rounded-md">
                                <i class="fas fa-image text-gray-400"></i>
                            </div>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm font-mono text-primary-600">{{ $barang->kode_barang }}</td>
                    <td class="px-6 py-4">
                        <div class="text-sm font-bold text-gray-800">{{ $barang->nama_barang }}</div>
                        <div class="text-xs text-gray-500">{{ $barang->kategori }} | {{ $barang->lokasi }}</div>
                    </td>
                    <td class="px-6 py-4 text-sm">
                        <span class="font-bold">{{ $barang->jumlah }}</span> / 
                        <span class="text-green-600 font-bold">{{ $barang->tersedia }}</span>
                    </td>
                    <td class="px-6 py-4">
                        @php
                            $badge = [
                                'baik' => 'bg-green-100 text-green-700',
                                'rusak_ringan' => 'bg-yellow-100 text-yellow-700',
                                'rusak_berat' => 'bg-red-100 text-red-700',
                            ];
                        @endphp
                        <span class="px-2 py-1 rounded-full text-[10px] font-bold {{ $badge[$barang->kondisi] }}">
                            {{ strtoupper(str_replace('_', ' ', $barang->kondisi)) }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex justify-center space-x-2">
                            <a href="{{ route('admin.barang.edit', $barang->id) }}" class="text-blue-500 hover:text-blue-700 p-1">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.barang.destroy', $barang->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus barang ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 p-1">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-10 text-center text-gray-500 italic">Data barang masih kosong.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($barangs->hasPages())
    <div class="p-6 border-t border-gray-100 bg-gray-50">
        {{ $barangs->links() }}
    </div>
    @endif
</div>
@endsection
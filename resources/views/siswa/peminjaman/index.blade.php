@extends('layouts.app')

@section('title', 'Riwayat Peminjaman - SARPRASSMKDJ')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold text-primary-700">Riwayat Peminjaman</h1>
    <a href="{{ route('siswa.peminjaman.create') }}" class="bg-primary-500 text-white px-4 py-2 rounded-lg hover:bg-primary-600 flex items-center">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
        </svg>
        Ajukan Peminjaman
    </a>
</div>

<div class="bg-white rounded-xl shadow-md overflow-hidden">
    <table class="w-full">
        <thead class="bg-primary-100">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-semibold text-primary-700 uppercase">Barang</th>
                <th class="px-6 py-3 text-center text-xs font-semibold text-primary-700 uppercase">Jumlah</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-primary-700 uppercase">Tanggal Pinjam</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-primary-700 uppercase">Rencana Kembali</th>
                <th class="px-6 py-3 text-center text-xs font-semibold text-primary-700 uppercase">Status</th>
                <th class="px-6 py-3 text-center text-xs font-semibold text-primary-700 uppercase">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @forelse($peminjamans as $p)
            <tr class="hover:bg-primary-50">
                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $p->barang->nama_barang }}</td>
                <td class="px-6 py-4 text-center text-sm text-gray-600">{{ $p->jumlah }}</td>
                <td class="px-6 py-4 text-sm text-gray-600">{{ $p->tanggal_pinjam->format('d M Y') }}</td>
                <td class="px-6 py-4 text-sm text-gray-600">{{ $p->tanggal_kembali_rencana->format('d M Y') }}</td>
                <td class="px-6 py-4 text-center">
                    <span class="px-3 py-1 text-xs rounded-full 
                        @if($p->status == 'pending') bg-yellow-100 text-yellow-700
                        @elseif($p->status == 'disetujui') bg-green-100 text-green-700
                        @elseif($p->status == 'ditolak') bg-red-100 text-red-700
                        @elseif($p->status == 'dipinjam') bg-blue-100 text-blue-700
                        @else bg-gray-100 text-gray-700 @endif">
                        {{ ucfirst($p->status) }}
                    </span>
                </td>
                <td class="px-6 py-4 text-center space-x-2">
                    <a href="{{ route('siswa.peminjaman.show', $p) }}" class="text-primary-500 hover:text-primary-700">Detail</a>
                    @if($p->status == 'pending')
                    <form action="{{ route('siswa.peminjaman.cancel', $p) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin membatalkan?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-500 hover:text-red-700">Batal</button>
                    </form>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-8 text-center text-gray-500">Belum ada data peminjaman</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $peminjamans->links() }}
</div>
@endsection

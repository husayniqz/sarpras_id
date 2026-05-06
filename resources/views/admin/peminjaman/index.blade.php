@extends('layouts.app')

@section('title', 'Kelola Peminjaman - SARPRASSMKDJ')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold text-primary-700">Kelola Peminjaman</h1>
    
    <form action="" method="GET" class="flex items-center space-x-2">
        <select name="status" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-400">
            <option value="">Semua Status</option>
            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
            <option value="dipinjam" {{ request('status') == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
            <option value="dikembalikan" {{ request('status') == 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
            <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
        </select>
        <button type="submit" class="bg-primary-500 text-white px-4 py-2 rounded-lg hover:bg-primary-600">Filter</button>
    </form>
</div>

<div class="bg-white rounded-xl shadow-md overflow-hidden">
    <table class="w-full">
        <thead class="bg-primary-100">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-semibold text-primary-700 uppercase">Peminjam</th>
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
                <td class="px-6 py-4">
                    <p class="font-medium text-gray-900">{{ $p->user->name }}</p>
                    <p class="text-sm text-gray-500">{{ $p->user->kelas }} - {{ $p->user->nis }}</p>
                </td>
                <td class="px-6 py-4 text-sm text-gray-900">{{ $p->barang->nama_barang }}</td>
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
                <td class="px-6 py-4 text-center">
                    <a href="{{ route('admin.peminjaman.show', $p) }}" class="text-primary-500 hover:text-primary-700">
                        Detail
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="px-6 py-8 text-center text-gray-500">Belum ada data peminjaman</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $peminjamans->appends(request()->query())->links() }}
</div>
@endsection

@extends('layouts.app')

@section('title', 'Daftar - SARPRASSMKDJ')

@section('content')
<div class="max-w-md mx-auto mt-10">
    <div class="bg-white rounded-xl shadow-lg p-8">
        <div class="text-center mb-8">
            <h2 class="text-2xl font-bold text-primary-700">Daftar Akun Siswa</h2>
            <p class="text-gray-600">Buat akun baru untuk sistem</p>
        </div>

        <form action="{{ route('register') }}" method="POST">
            @csrf
            
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" 
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-400 focus:border-transparent @error('name') border-red-500 @enderror"
                    placeholder="Nama lengkap" required>
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">NIS</label>
                <input type="text" name="nis" value="{{ old('nis') }}" 
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-400 focus:border-transparent @error('nis') border-red-500 @enderror"
                    placeholder="Nomor Induk Siswa" required>
                @error('nis')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Kelas</label>
                <select name="kelas" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-400 focus:border-transparent @error('kelas') border-red-500 @enderror" required>
                    <option value="">Pilih Kelas</option>
                    <option value="RPL" {{ old('kelas') == 'RPL' ? 'selected' : '' }}>RPL</option>
                    <option value="TKJ" {{ old('kelas') == 'TKJ' ? 'selected' : '' }}>TKJ</option>
                    <option value="DKV" {{ old('kelas') == 'DKV' ? 'selected' : '' }}>DKV</option>
                    <option value="APT" {{ old('kelas') == 'DKV' ? 'selected' : '' }}>DKV</option>
                    <option value="APTH" {{ old('kelas') == 'APTH' ? 'selected' : '' }}>ATPH</option>
                    <option value="TKR" {{ old('kelas') == 'TKR' ? 'selected' : '' }}>TKR</option>
                    <option value="TSM" {{ old('kelas') == 'TSM' ? 'selected' : '' }}>TSM</option>

                </select>
                @error('kelas')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" 
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-400 focus:border-transparent @error('email') border-red-500 @enderror"
                    placeholder="email@example.com" required>
                @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Password</label>
                <input type="password" name="password" 
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-400 focus:border-transparent @error('password') border-red-500 @enderror"
                    placeholder="Minimal 8 karakter" required>
                @error('password')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

           

            <button type="submit" class="w-full bg-primary-500 text-white py-3 rounded-lg font-semibold hover:bg-primary-600 transition">
                Daftar
            </button>
        </form>

       
    </div>
</div>
@endsection

<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Barang;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@smkdj.sch.id',
            'role' => 'admin',
            'password' => Hash::make('password123'),
        ]);

        // Create Sample Student
        User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@smkdj.sch.id',
            'nis' => '12345',
            'kelas' => 'XI-RPL-1',
            'role' => 'siswa',
            'password' => Hash::make('password123'),
        ]);

        // Create Sample Barang
        $barangs = [
            ['kode_barang' => 'ELK-001', 'nama_barang' => 'Proyektor Epson', 'kategori' => 'Elektronik', 'lokasi' => 'Ruang Lab 1', 'jumlah' => 5, 'tersedia' => 5],
            ['kode_barang' => 'ELK-002', 'nama_barang' => 'Laptop ASUS', 'kategori' => 'Elektronik', 'lokasi' => 'Ruang Lab 2', 'jumlah' => 20, 'tersedia' => 20],
            ['kode_barang' => 'OLR-001', 'nama_barang' => 'Bola Basket', 'kategori' => 'Alat Olahraga', 'lokasi' => 'Gudang Olahraga', 'jumlah' => 10, 'tersedia' => 10],
            ['kode_barang' => 'FUR-001', 'nama_barang' => 'Meja Lipat', 'kategori' => 'Furniture', 'lokasi' => 'Gudang Utama', 'jumlah' => 15, 'tersedia' => 15],
        ];

        foreach ($barangs as $barang) {
            Barang::create($barang);
        }
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'barang_id',
        'judul',
        'deskripsi',
        'lokasi_kerusakan',
        'tingkat_kerusakan',
        'foto_bukti',
        'status',
        'tanggapan_admin',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }
}

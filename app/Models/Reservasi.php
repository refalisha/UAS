<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservasi extends Model
{
    protected $table = 'reservasi'; // nama tabel tunggal tanpa ini Laravel menebak reservasis
    protected $fillable = ['user_id', 'tanggal', 'layanan', 'catatan']; // kolom yang boleh diisi lewat create()
    protected $casts = ['tanggal' => 'date']; // tanggal dibaca sebagai tanggal bukan tulisan biasa

    // Setiap reservasi dimiliki oleh satu member
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

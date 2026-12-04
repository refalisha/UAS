<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Kunjungan extends Model 
{
use HasFactory; // agar model dapat memakai KunjunganFactory
protected $table = 'kunjungan'; // kalo tanpa kunjungan laravel menebak nama nya kunjungans sedangkan aku beri nama kunjungan saja karena laravel menggunakan bahasa inggris
protected $fillable = [ // daftar kolom yang boleh diisi dengan create dan update
'user_id',
'tanggal',
'layanan',
'biaya',
'foto',
'catatan',
];
protected $casts = ['tanggal' =>'date']; // agar tanggal otomatis menjadi angka tanggal tidak tulisan angka saja 
// Setiap kunjungan dimiliki oleh satu user
public function user()
{
return $this->belongsTo(User::class);// belongsTo kungjungan ini milik 1 user 
}
}
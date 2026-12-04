<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration

{
public function up(): void
{
Schema::create('kunjungan', function (Blueprint $table) {
$table->id();
$table->foreignId('user_id') // kolom relasi ke tabel users
->constrained('users')
->cascadeOnDelete();
$table->date('tanggal'); // tanggal kunjungan
$table->string('layanan'); // jenis layanan
$table->unsignedInteger('biaya')->default(0); // biaya seluruh layanan
$table->string('foto')->nullable(); 
$table->text('catatan')->nullable(); 
$table->timestamps();
});
}
public function down(): void
{
Schema::dropIfExists('kunjungan');
}
};
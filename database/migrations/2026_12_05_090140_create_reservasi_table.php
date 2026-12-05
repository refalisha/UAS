<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('reservasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id') // member yang reservasi
                  ->constrained('users')
                  ->cascadeOnDelete();
            $table->date('tanggal'); // tanggal rencana datang
            $table->string('layanan'); // layanan yang dipesan
            $table->text('catatan')->nullable(); // catatan dari member, boleh kosong
            $table->enum('status', ['menunggu', 'dikonfirmasi']) // hanya 2 pilihan status
                  ->default('menunggu'); // reservasi baru otomatis menunggu
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservasi');
    }
};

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
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role',['admin','user']) // hanya boleh berisi admin atau user
            ->default('user') // yang baru mendafter otomatis jadi user atau member 
            ->after('email'); // letakkan kolom ini setelah kolom email di tabel database 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role'); // menghapus kolom role di tabel database
        });
    }
};

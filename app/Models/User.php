<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // role ini untuk membedakan user dan admin, sehingga bisa mengatur aksesnya bole kemana aja, disini untuk seeder bisa mengisi role
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

// Satu user punya banyak kunjungan
public function kunjungan()
{
    return $this->hasMany(Kunjungan::class);
}

// Satu user punya banyak reservasi
public function reservasi()
{
    return $this->hasMany(Reservasi::class);
}

//mengecek apa user ini admin
public function isAdmin():bool
{
    return $this->role === 'admin'; // jika role user ini admin maka return true, jika bukan maka return false
}

}

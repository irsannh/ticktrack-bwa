<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens; // berfungsi agar Laravel dapat meng-generate token berdasarkan user yang melakukan auth.

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */

    // definisi kolom/atribut yang boleh diisi
    protected $fillable = [
        'name',
        'email',
        'password',
        'role'
    ];

    // definisi kolom/atribut yang tidak boleh ditampilkan baik via Blade/JSON.
    protected $hidden = [
        'password',
        'remember_token'
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // definisi relasi dengan Tabel Ticket (1 User -> Many Ticket)
    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }

    // untuk hasMany gunakan nama fungsi jamak
    public function ticketReplies()
    {
        return $this->hasMany(TicketReply::class);
    }
}

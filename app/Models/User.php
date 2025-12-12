<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Passport\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Relasi user ke berita yang dibuat
    public function beritas()
    {
        return $this->hasMany(Berita::class);
    }

    // Relasi user ke komentar yang dibuat
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
}

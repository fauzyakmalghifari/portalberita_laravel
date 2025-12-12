<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Berita extends Model
{
    use HasFactory;

    protected $table = 'berita';

    protected $fillable = [
        'user_id',
        'judul',
        'konten',
        'gambar',
    ];

    // Relasi berita ke penulis
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi berita ke komentar
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
}

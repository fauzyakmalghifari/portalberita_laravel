<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;

    protected $table = 'comments';

    protected $fillable = [
        'user_id',
        'berita_id',
        'komentar',
    ];

    // Relasi komentar ke user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi komentar ke berita
    public function berita()
    {
        return $this->belongsTo(Berita::class);
    }
}

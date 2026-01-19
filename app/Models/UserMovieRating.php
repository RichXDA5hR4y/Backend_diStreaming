<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserMovieRating extends Model
{
    use HasFactory;

    // Pastikan nama tabelnya sesuai dengan yang di Database / Migrasi
    // Kalau di ERD kemarin namanya 'user_movie_ratings'
    protected $table = 'user_movie_ratings';

    // Kolom apa saja yang boleh diisi lewat kodingan (Controller)
    protected $fillable = [
        'user_id',
        'movie_id',
        'rating'
    ];

    // (Opsional) Relasi balik ke User
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // (Opsional) Relasi balik ke Movie
    public function movie()
    {
        return $this->belongsTo(Movie::class, 'movie_id');
    }
}
<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    protected $fillable = ['title', 'description', 'rating', 'release_year', 'category_id', 'thumbnail'];
    
    // Agar 'rating_class' muncul otomatis di JSON (Soal 5)
    protected $appends = ['rating_class'];

    public function category() {
        return $this->belongsTo(MovieCategory::class, 'category_id');
    }

    // Accessor (Soal 5)
    public function getRatingClassAttribute() {
        if ($this->rating >= 8.5) return "Top Rated";
        if ($this->rating >= 7.0) return "Popular";
        return "Regular";
    }
}
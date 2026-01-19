<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MovieCategory extends Model
{
    protected $table = 'movie_categories';
    
    // Kolom yang boleh diisi → sesuaikan dengan nama kolom di database
    protected $fillable = ['category_name', 'description'];

    public function movies()
    {
        return $this->hasMany(Movie::class, 'category_id');
    }

    // HAPUS method getNameAttribute() — tidak perlu!
}
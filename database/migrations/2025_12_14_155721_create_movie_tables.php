<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // 1. Tabel Movie Categories (Soal 1 & 4)
        // Kita pakai nama tabel jamak (plural) standar Laravel: movie_categories
        Schema::create('movie_categories', function (Blueprint $table) {
            $table->id();
            $table->string('category_name')->unique();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // 2. Tabel Movies (Soal 1 & 2)
        Schema::create('movies', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->float('rating');
            $table->integer('release_year');
            $table->string('thumbnail')->nullable();
            
            // Relasi Foreign Key ke Categories
            $table->foreignId('category_id')->constrained('movie_categories')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('movies');
        Schema::dropIfExists('movie_categories');
    }
};
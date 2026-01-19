<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUserMovieRatingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('user_movie_ratings', function (Blueprint $table) {
            $table->id(); // Primary Key
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->integer('movie_id'); // Atau foreignId jika tabel movies pakai id standar
            $table->decimal('rating', 3, 1); // Contoh: 4.5
            $table->timestamps();
            
            // Mencegah 1 user rating film yang sama 2x (Opsional tapi bagus)
            $table->unique(['user_id', 'movie_id']); 
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('user_movie_ratings');
    }
}

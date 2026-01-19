<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('user_movie_ratings', function (Blueprint $table) {
            // Pastikan tipe datanya sama dengan movies.id (biasanya unsignedBigInteger)
            $table->unsignedBigInteger('movie_id')->change();

            // Tambahkan foreign key constraint
            $table->foreign('movie_id')
                  ->references('id')
                  ->on('movies')
                  ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::table('user_movie_ratings', function (Blueprint $table) {
            $table->dropForeign(['movie_id']);
        });
    }
};

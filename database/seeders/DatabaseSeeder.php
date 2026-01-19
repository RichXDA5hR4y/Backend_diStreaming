<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon; // Wajib import ini untuk tanggal otomatis

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // ---------------------------------------------
        // 1. INSERT CATEGORIES
        // ---------------------------------------------
        // Perbaikan: Ubah 'name' jadi 'category_name' sesuai struktur tabel
        $categories = [
            ['category_name' => 'Action', 'description' => 'Film aksi penuh ledakan'], 
            ['category_name' => 'Drama', 'description' => 'Menguras air mata'], 
            ['category_name' => 'Comedy', 'description' => 'Bikin tertawa terbahak-bahak'], 
            ['category_name' => 'Horror', 'description' => 'Menyeramkan'], 
            ['category_name' => 'Sci-Fi', 'description' => 'Teknologi masa depan'], 
            ['category_name' => 'Romance', 'description' => 'Kisah cinta'], 
            ['category_name' => 'Thriller', 'description' => 'Menegangkan'], 
            ['category_name' => 'Animation', 'description' => 'Kartun dan animasi'], 
            ['category_name' => 'Fantasy', 'description' => 'Dunia sihir'], 
            ['category_name' => 'Adventure', 'description' => 'Petualangan seru'], 
            ['category_name' => 'Mystery', 'description' => 'Teka-teki misterius'], 
            ['category_name' => 'Crime', 'description' => 'Kriminalitas'], 
            ['category_name' => 'Documentary', 'description' => 'Kisah nyata'], 
            ['category_name' => 'War', 'description' => 'Perang'], 
            ['category_name' => 'News', 'description' => 'Berita terkini']
        ];
        
        // Loop untuk insert data + timestamps
        foreach($categories as $cat){
            DB::table('movie_categories')->insert([
                'category_name' => $cat['category_name'],
                'description'   => $cat['description'],
                'created_at'    => Carbon::now(),
                'updated_at'    => Carbon::now(),
            ]);
        }

        // ---------------------------------------------
        // 2. INSERT USERS
        // ---------------------------------------------
        // Perbaikan: Menambahkan 'username' agar tidak error
        $users = [
            [
                'name' => 'Andi User', 
                'username' => 'andi123', // Wajib ada
                'email' => 'andi@mail.com', 
                'password' => Hash::make('pass123'),
                'created_at' => Carbon::now(), 'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Budi User', 
                'username' => 'budi_oke', // Wajib ada
                'email' => 'budi@mail.com', 
                'password' => Hash::make('pass123'),
                'created_at' => Carbon::now(), 'updated_at' => Carbon::now()
            ],
            // PENTING: User ini yang kita pakai buat Test di Postman
            [
                'name' => 'User Testing', 
                'username' => 'usertest', 
                'email' => 'user@example.com', 
                'password' => Hash::make('password123'),
                'created_at' => Carbon::now(), 'updated_at' => Carbon::now()
            ],
        ];
        DB::table('users')->insert($users);

        // ---------------------------------------------
        // 3. INSERT MOVIES
        // ---------------------------------------------
        $movies = [
            ['title' => 'The Dark Knight', 'release_year' => 2008, 'category_id' => 1, 'description' => 'Batman vs Joker', 'rating' => 9.0],
            ['title' => 'Inception', 'release_year' => 2010, 'category_id' => 5, 'description' => 'Dream within a dream', 'rating' => 8.8],
            ['title' => 'Avengers: Endgame', 'release_year' => 2019, 'category_id' => 1, 'description' => 'Heroes unite', 'rating' => 8.4],
            ['title' => 'Parasite', 'release_year' => 2019, 'category_id' => 2, 'description' => 'Social satire', 'rating' => 8.6],
            ['title' => 'The Hangover', 'release_year' => 2009, 'category_id' => 3, 'description' => 'Bachelor party gone wrong', 'rating' => 7.7],
            ['title' => 'Eat Pray Love', 'release_year' => 2010, 'category_id' => 6, 'description' => 'Self discovery journey', 'rating' => 5.8],
            ['title' => 'Thor: Love and Thunder', 'release_year' => 2022, 'category_id' => 1, 'description' => 'God of thunder returns', 'rating' => 6.3],
            ['title' => 'Love Actually', 'release_year' => 2003, 'category_id' => 6, 'description' => 'British romantic comedy', 'rating' => 7.6],
            ['title' => 'Toy Story 4', 'release_year' => 2019, 'category_id' => 8, 'description' => 'Toys come alive', 'rating' => 7.7],
            ['title' => 'Spirited Away', 'release_year' => 2001, 'category_id' => 8, 'description' => 'Girl in spirit world', 'rating' => 8.6],
            ['title' => 'The Conjuring', 'release_year' => 2013, 'category_id' => 4, 'description' => 'Haunted house story', 'rating' => 7.5],
            ['title' => 'Interstellar', 'release_year' => 2014, 'category_id' => 5, 'description' => 'Space travel wormhole', 'rating' => 8.7],
            ['title' => 'Joker', 'release_year' => 2019, 'category_id' => 2, 'description' => 'Villain origin story', 'rating' => 8.4],
            ['title' => 'Crazy Rich Asians', 'release_year' => 2018, 'category_id' => 6, 'description' => 'Romance in Singapore', 'rating' => 6.9],
            ['title' => 'Godzilla', 'release_year' => 2014, 'category_id' => 1, 'description' => 'Monster movie', 'rating' => 6.4],
        ];

        foreach($movies as $mov){
            // Tambahkan timestamp
            $mov['created_at'] = Carbon::now();
            $mov['updated_at'] = Carbon::now();
            DB::table('movies')->insert($mov);
        }
    }
}
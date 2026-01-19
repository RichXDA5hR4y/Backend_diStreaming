<?php

namespace App\Http\Controllers\Api; 

use App\Http\Controllers\Controller; 
use App\Models\UserMovieRating;
use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class RatingController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validasi Input (Security Layer)
        $validated = $request->validate([
            'movie_id' => 'required|exists:movies,movie_id', // Pastikan filmnya ada di DB
            'rating'   => 'required|numeric|min:1|max:10',    // Rating 1.0 - 10.0
        ]);

        // Ambil ID user yang sedang login (lewat Token JWT/Sanctum)
        $userId = Auth::id(); 
        
        // 2. Cek Logika Bisnis: Apakah user sudah pernah rating film ini?
        $existingRating = UserMovieRating::where('user_id', $userId)
                            ->where('movie_id', $request->movie_id)
                            ->first();

        if ($existingRating) {
            // Return Error 409 (Conflict) 
            return response()->json([
                'status' => 'error',
                'message' => 'Anda sudah memberikan rating untuk film ini. Gunakan fitur edit (PATCH) jika ingin mengubah.'
            ], 409);
        }

        // 3. Simpan Rating Baru
        DB::beginTransaction();
        try {
            $newRating = UserMovieRating::create([
                'user_id'  => $userId,
                'movie_id' => $request->movie_id,
                'rating'   => $request->rating
            ]);

            // KOMPLEKSITAS EKSTRA: Update kolom 'rating' (rata-rata) di tabel Movies
            $this->updateMovieAverageRating($request->movie_id);

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Rating berhasil ditambahkan',
                'data' => $newRating
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Terjadi kesalahan sistem'], 500);
        }
    }

    
    public function update(Request $request, $id)
    {
        // 1. Cari data rating berdasarkan ID (Primary Key tabel user_movie_ratings)
        $userRating = UserMovieRating::find($id);

        // 2. Error Handling 404 jika data tidak ada
        if (!$userRating) {
            return response()->json(['message' => 'Rating tidak ditemukan'], 404);
        }

        // 3. Validasi Kepemilikan (Authorization)
        // Pastikan yang edit adalah user yang membuat rating tersebut
        if ($userRating->user_id !== Auth::id()) {
            return response()->json(['message' => 'Anda tidak memiliki akses untuk mengedit rating ini'], 403);
        }

        // 4. Validasi Input (Hanya validasi field yang dikirim saja)
        $request->validate([
            'rating' => 'numeric|min:1|max:10'
        ]);

        // 5. Update Data
        // Fungsi update() di Laravel otomatis hanya mengupdate field yang dikirim
        $userRating->update($request->only(['rating']));

        // 6. Update lagi rata-rata di tabel Movies (Data Integrity)
        $this->updateMovieAverageRating($userRating->movie_id);

        return response()->json([
            'status' => 'success',
            'message' => 'Rating berhasil diperbarui',
            'data' => $userRating
        ]);
    }
    /**
     * Fungsi Helper untuk menghitung ulang rata-rata rating film
     * dan menyimpannya ke tabel 'movies'.
     */
    private function updateMovieAverageRating($movieId)
    {
        // Hitung rata-rata dari semua rating untuk film tersebut
        $average = UserMovieRating::where('movie_id', $movieId)->avg('rating');

        // Update tabel movies
        Movie::where('movie_id', $movieId)->update([
            'rating' => round($average, 1) // Bulatkan 1 desimal, misal 4.5
        ]);
    }
}
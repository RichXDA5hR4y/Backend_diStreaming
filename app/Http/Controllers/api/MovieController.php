<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MovieController extends Controller
{
    // GET ALL (Filter, Search, Sort - Soal 3 & 5)
    public function index(Request $request)
    {
        $query = Movie::with('category');

        if ($request->has('search')) $query->where('title', 'like', '%' . $request->search . '%');
        if ($request->has('category_id')) $query->where('category_id', $request->category_id);
        if ($request->has('sort_by') && $request->has('order')) $query->orderBy($request->sort_by, $request->order);

        return response()->json([
            'success' => true,
            'message' => 'Data film berhasil diambil',
            'data'    => $query->get()
        ]);
    }

    // POST (Create + Validasi Soal 6)
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'rating' => 'required|numeric|min:0|max:10',
            'release_year' => 'required|integer|min:1900|max:2030',
            'category_id' => 'required|exists:movie_categories,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Pesan error', 'errors' => $validator->errors()], 422);
        }

        $movie = Movie::create($request->all());
        return response()->json(['success' => true, 'message' => 'Pesan sukses', 'data' => $movie], 201);
    }

    // Detail, Update, Delete (Standar CRUD)
    public function show($id) {
        $movie = Movie::with('category')->find($id);
        if (!$movie) return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        return response()->json(['success' => true, 'message' => 'Pesan sukses', 'data' => $movie]);
    }

    public function destroy($id) {
        $movie = Movie::find($id);
        if (!$movie) return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        $movie->delete();
        return response()->json(['success' => true, 'message' => 'Pesan sukses']);
    }
}
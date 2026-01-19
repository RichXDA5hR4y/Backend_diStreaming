<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MovieCategory; 
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = MovieCategory::all();
        return response()->json(['data' => $categories]);
    }

    public function show($id)
    {
        // cari berdasarkan 'category_id' karena di ERD namanya itu, bukan 'id' biasa
        $category = MovieCategory::where('category_id', $id)->first(); 

        if (!$category) {
            return response()->json(['message' => 'Category not found'], 404);
        }
        return response()->json(['data' => $category]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_name' => 'required|string|max:255|unique:movie_categories,category_name',
            'description' => 'nullable|string'
        ]);

        $category = MovieCategory::create($validated);

        return response()->json([
            'message' => 'Category created',
            'data' => $category
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $category = MovieCategory::where('category_id', $id)->first();

        if (!$category) {
            return response()->json(['message' => 'Category not found'], 404);
        }

        $validated = $request->validate([
            'category_name' => 'required|string|max:255',
            'description' => 'nullable|string'
        ]);

        $category->update($validated);

        return response()->json([
            'message' => 'Category updated',
            'data' => $category
        ]);
    }

    public function destroy($id)
    {
        $category = MovieCategory::where('category_id', $id)->first();

        if (!$category) {
            return response()->json(['message' => 'Category not found'], 404);
        }

        $category->delete();

        return response()->json(['message' => 'Category deleted']);
    }
}
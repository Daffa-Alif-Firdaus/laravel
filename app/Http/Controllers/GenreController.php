<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class GenreController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Genre::all();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // --- UBAH BAGIAN INI ---
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:genres',
            'description' => 'nullable|string', // <-- TAMBAHKAN ATURAN VALIDASI INI
        ]);
        // --- SELESAI ---

        $genre = Genre::create($validated);

        return response($genre, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Genre $genre)
    {
        return $genre;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Genre $genre)
    {
        // --- UBAH BAGIAN INI ---
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255|unique:genres,name,' . $genre->id,
            'description' => 'nullable|string', // <-- TAMBAHKAN ATURAN VALIDASI INI
        ]);
        // --- SELESAI ---

        $genre->update($validated);

        return $genre;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Genre $genre)
    {
        $genre->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}


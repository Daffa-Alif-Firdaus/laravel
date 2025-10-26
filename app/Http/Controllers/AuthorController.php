<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Http\Response; // Pastikan ini ada

class AuthorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Author::all();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi SEMUA data yang mungkin masuk
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'photo' => 'nullable|string|url', // 'nullable' berarti boleh kosong
            'bio' => 'nullable|string',       // 'nullable' berarti boleh kosong
        ]);

        // $validated akan berisi ['name' => ..., 'photo' => ..., 'bio' => ...]
        // create() akan mencocokkannya dengan $fillable di Model
        $author = Author::create($validated); // <--- INI BAGIAN PENTING

        // Kembalikan data yang baru dibuat dengan status 201
        return response($author, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Author $author)
    {
        return $author;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Author $author)
    {
        // 'sometimes' berarti hanya validasi jika ada di request
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'photo' => 'sometimes|nullable|string|url',
            'bio' => 'sometimes|nullable|string',
        ]);

        $author->update($validated);

        return $author;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Author $author)
    {
        $author->delete();
        return response(null, Response::HTTP_NO_CONTENT);
    }
}


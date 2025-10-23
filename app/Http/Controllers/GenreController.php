<?php
namespace App\Http\Controllers;

use App\Models\Genre;
use Illuminate\Http\Request;

class GenreController extends Controller
{
    public function index()
    {
        $genres = Genre::all();

        // Mengirim data genres DAN title ke view
        return view('genres.index', [
            'title' => 'Daftar Genre', // <-- TAMBAHKAN BARIS INI
            'genres' => $genres
        ]);
    }
}


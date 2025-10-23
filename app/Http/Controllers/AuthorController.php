<?php
namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    public function index()
    {
        $authors = Author::all();

        // Mengirim data authors DAN title ke view
        return view('authors.index', [
            'title' => 'Daftar Penulis', // <-- TAMBAHKAN BARIS INI
            'authors' => $authors
        ]);
    }
}


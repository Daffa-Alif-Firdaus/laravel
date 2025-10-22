<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Genre; // <-- Tambahkan ini untuk mengimpor model Genre

class GenreController extends Controller
{
    // Fungsi untuk menampilkan semua genre
    public function index()
    {
        $data = [
            'title' => 'Daftar Genre',
            'genres' => Genre::getAll() // Memanggil fungsi getAll dari model
        ];

        return view('genres.index', $data); // Mengirim data ke view
    }
}
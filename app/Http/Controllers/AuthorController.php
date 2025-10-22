<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Author; // <-- Tambahkan ini untuk mengimpor model Author

class AuthorController extends Controller
{
    // Fungsi untuk menampilkan semua author
    public function index()
    {
        $data = [
            'title' => 'Daftar Penulis',
            'authors' => Author::getAll() // Memanggil fungsi getAll dari model
        ];

        return view('authors.index', $data); // Mengirim data ke view
    }
}
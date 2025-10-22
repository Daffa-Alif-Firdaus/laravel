<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    use HasFactory;

    // Fungsi untuk mengambil semua data author (sebagai array)
    public static function getAll()
    {
        return [
            ['id' => 1, 'name' => 'J.K. Rowling'],
            ['id' => 2, 'name' => 'Tere Liye'],
            ['id' => 3, 'name' => 'Andrea Hirata'],
            ['id' => 4, 'name' => 'Pramoedya Ananta Toer'],
            ['id' => 5, 'name' => 'Dee Lestari'],
        ];
    }
}
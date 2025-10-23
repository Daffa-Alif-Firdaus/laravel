<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    use HasFactory;

    // Array statis $authors dan fungsi statis all() SUDAH DIHAPUS.
    // Model ini sekarang siap menggunakan Eloquent.

    /**
     * Mendapatkan buku-buku yang dimiliki oleh penulis ini.
     */
    public function books()
    {
        return $this->hasMany(Book::class);
    }
}


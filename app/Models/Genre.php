<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Genre extends Model
{
    use HasFactory;

    // Array statis $genres dan fungsi statis all() SUDAH DIHAPUS.
    // Model ini sekarang siap menggunakan Eloquent.

    /**
     * Mendapatkan buku-buku yang dimiliki oleh genre ini.
     */
    public function books()
    {
        return $this->hasMany(Book::class);
    }
}


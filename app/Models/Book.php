<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     * (Asumsi dari proyek Anda sebelumnya)
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'author_id',
        'genre_id',
        'description',
        'price',
        'stock', // Stock penting untuk transaksi
    ];

    /**
     * Relasi: Satu buku dimiliki oleh satu Author
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(Author::class);
    }

    /**
     * Relasi: Satu buku dimiliki oleh satu Genre
     */
    public function genre(): BelongsTo
    {
        return $this->belongsTo(Genre::class);
    }

    /**
     * Relasi BARU: Satu buku bisa ada di banyak transaksi
     * (Sesuai Rencana Langkah 1.5)
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }
}


<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Baris truncate() DIHAPUS DARI SINI

        // 2. Siapkan data
        $data = [
            [
                'title' => 'Jejak Waktu di Nebula',
                'description' => 'Sebuah petualangan antargalaksi...',
                'price' => 150000,
                'stock' => 50,
                'cover_photo' => 'https://placehold.co/300x400/png?text=Buku+1',
                'genre_id' => 1, // Pastikan ID ini (Fiksi Ilmiah) ada
                'author_id' => 1, // Pastikan ID ini (Andi F. Noya) ada
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Pedang Emas Naga',
                'description' => 'Kisah epik di dunia sihir...',
                'price' => 120000,
                'stock' => 75,
                'cover_photo' => 'https://placehold.co/300x400/png?text=Buku+2',
                'genre_id' => 2, // Fantasi
                'author_id' => 2, // Siti Al-Azzahra
                'created_at' => now(),
                'updated_at' => now(),
            ],
             [
                'title' => 'Misteri Bayangan di Dermaga',
                'description' => 'Detektif handal memecahkan kasus...',
                'price' => 110000,
                'stock' => 60,
                'cover_photo' => 'https://placehold.co/300x400/png?text=Buku+3',
                'genre_id' => 3, // Misteri
                'author_id' => 3, // Budi Hartono
                'created_at' => now(),
                'updated_at' => now(),
            ],
             [
                'title' => 'Aroma Kopi di Ujung Senja',
                'description' => 'Kumpulan cerita pendek...',
                'price' => 95000,
                'stock' => 100,
                'cover_photo' => 'https://placehold.co/300x400/png?text=Buku+4',
                'genre_id' => 2, // Fantasi (Contoh)
                'author_id' => 4, // Dewi Lestari
                'created_at' => now(),
                'updated_at' => now(),
            ],
             [
                'title' => 'Seperti Dendam, Rindu Harus Dibayar Tuntas',
                'description' => 'Sebuah novel...',
                'price' => 135000,
                'stock' => 40,
                'cover_photo' => 'https://placehold.co/300x400/png?text=Buku+5',
                'genre_id' => 1, // Fiksi Ilmiah (Contoh)
                'author_id' => 5, // Eka Kurniawan
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // 3. Masukkan data
        DB::table('books')->insert($data);
    }
}


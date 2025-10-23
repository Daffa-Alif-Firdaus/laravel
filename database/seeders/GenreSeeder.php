<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GenreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Baris truncate() DIHAPUS DARI SINI
        //    (Karena 'migrate:fresh' sudah mengosongkan tabel)

        // 2. Siapkan data
        $data = [
            [
                'name' => 'Fiksi Ilmiah',
                'description' => 'Cerita berdasarkan sains dan teknologi masa depan.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Fantasi',
                'description' => 'Cerita dengan elemen magis dan dunia imajinatif.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Misteri',
                'description' => 'Cerita yang berfokus pada pemecahan kejahatan.',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ];

        // 3. Masukkan data
        DB::table('genres')->insert($data);
    }
}


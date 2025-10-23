<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AuthorSeeder extends Seeder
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
                'name' => 'Andi F. Noya',
                'photo' => 'https://placehold.co/150x150/png?text=Andi',
                'bio' => 'Penulis fiksi ilmiah veteran dengan 20 tahun pengalaman.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Siti Al-Azzahra',
                'photo' => 'https://placehold.co/150x150/png?text=Siti',
                'bio' => 'Novelis fantasi muda pemenang penghargaan.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Budi Hartono',
                'photo' => 'https://placehold.co/150x150/png?text=Budi',
                'bio' => 'Spesialis cerita misteri dan detektif.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Dewi Lestari',
                'photo' => 'https://placehold.co/150x150/png?text=Dewi',
                'bio' => 'Penulis serba bisa yang mengeksplorasi berbagai genre.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Eka Kurniawan',
                'photo' => 'https://placehold.co/150x150/png?text=Eka',
                'bio' => 'Dikenal dengan karya-karyanya yang puitis dan mendalam.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // 3. Masukkan data
        DB::table('authors')->insert($data);
    }
}


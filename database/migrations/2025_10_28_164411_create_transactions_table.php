<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();

            // Relasi ke tabel users (siapa pembelinya)
            // 'constrained' akan otomatis merujuk ke 'id' di tabel 'users'
            // 'onDelete('cascade')' berarti jika user dihapus, transaksinya ikut terhapus
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Relasi ke tabel books (apa yang dibeli)
            $table->foreignId('book_id')->constrained()->onDelete('cascade');

            $table->integer('quantity'); // Jumlah buku yang dibeli
            $table->decimal('total_price', 10, 2); // Total harga
            $table->string('status')->default('pending'); // Misal: pending, paid, shipped

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
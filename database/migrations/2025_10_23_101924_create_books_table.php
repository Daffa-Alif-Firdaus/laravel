<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->decimal('price', 10, 2); // Sesuai brief: DECIMAL(10,2)
            $table->integer('stock');
            
            // Sesuai brief: cover_photo VARCHAR(255)
            // Kita buat nullable() jika ada buku yg mungkin tdk punya cover
            $table->string('cover_photo')->nullable(); 

            // Kunci Asing (Foreign Keys)
            $table->foreignId('genre_id')->constrained('genres');
            $table->foreignId('author_id')->constrained('authors');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};

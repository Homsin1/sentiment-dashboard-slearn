<?php
// database/migrations/2026_02_24_xxxxxx_create_reviews_table.php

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
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->text('review')->nullable();           // Review Penggunaan Aplikasi S-Learn
            $table->text('text_final')->nullable();    
            $table->integer('score')->default(0);       
            $table->string('sentiment', 20)->nullable();   // Sentimen (positif/negatif)
            $table->timestamps();
            
            // Index untuk optimasi query
            $table->index('sentiment');
            $table->index('score');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
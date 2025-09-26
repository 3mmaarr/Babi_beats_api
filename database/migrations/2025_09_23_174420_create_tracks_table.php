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
        Schema::create('friends', function (Blueprint $table) {
            $table->id();
          $table->foreignId('album_id')->constrained()->onDelete('cascade'); 
            $table->foreignId('artist_id')->constrained()->onDelete('cascade'); 
            $table->string('title'); 
            $table->integer('duration')->nullable(); 
            $table->string('genre')->nullable(); 
            $table->string('audio_file')->nullable(); 
            $table->integer('track_number')->nullable(); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tracks');
    }
};

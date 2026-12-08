<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tracks', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->foreignId('album_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('artist_id')->constrained()->onDelete('cascade');
            $table->foreignId('genre_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedInteger('duration')->default(0);
            $table->string('file_path')->nullable();
            $table->string('cover')->nullable();
            $table->unsignedSmallInteger('track_number')->default(0);
            $table->unsignedBigInteger('plays_count')->default(0);
            $table->boolean('is_explicit')->default(false);
            $table->boolean('is_available')->default(true);
            $table->timestamps();

            $table->index('slug');
            $table->index('album_id');
            $table->index('artist_id');
            $table->index('genre_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tracks');
    }
};

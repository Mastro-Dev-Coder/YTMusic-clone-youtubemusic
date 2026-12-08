<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('albums', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->foreignId('artist_id')->constrained()->onDelete('cascade');
            $table->foreignId('genre_id')->nullable()->constrained()->nullOnDelete();
            $table->string('cover')->nullable();
            $table->date('release_date')->nullable();
            $table->enum('type', ['album', 'single', 'ep', 'compilation'])->default('album');
            $table->unsignedInteger('year')->nullable();
            $table->timestamps();

            $table->index('slug');
            $table->index('artist_id');
            $table->index('genre_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('albums');
    }
};

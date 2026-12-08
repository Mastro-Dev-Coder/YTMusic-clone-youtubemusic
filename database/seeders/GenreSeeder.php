<?php

namespace Database\Seeders;

use App\Models\Genre;
use Illuminate\Database\Seeder;

class GenreSeeder extends Seeder
{
    public function run(): void
    {
        $genres = [
            ['name' => 'Pop', 'slug' => 'pop', 'color' => '#FF6B9D', 'description' => 'Contemporary pop music hits'],
            ['name' => 'Hip-Hop', 'slug' => 'hip-hop', 'color' => '#FF4444', 'description' => 'Rap and hip-hop music'],
            ['name' => 'R&B', 'slug' => 'rnb', 'color' => '#9B59B6', 'description' => 'Rhythm and blues'],
            ['name' => 'Rock', 'slug' => 'rock', 'color' => '#E74C3C', 'description' => 'Rock and alternative rock'],
            ['name' => 'Electronic', 'slug' => 'electronic', 'color' => '#3498DB', 'description' => 'EDM and electronic music'],
            ['name' => 'Latin', 'slug' => 'latin', 'color' => '#E67E22', 'description' => 'Latin and reggaeton'],
            ['name' => 'Indie', 'slug' => 'indie', 'color' => '#1ABC9C', 'description' => 'Independent and alternative'],
            ['name' => 'K-Pop', 'slug' => 'k-pop', 'color' => '#FF69B4', 'description' => 'Korean pop music'],
            ['name' => 'Jazz', 'slug' => 'jazz', 'color' => '#F39C12', 'description' => 'Jazz and smooth jazz'],
            ['name' => 'Classical', 'slug' => 'classical', 'color' => '#8E44AD', 'description' => 'Classical and orchestral'],
            ['name' => 'Country', 'slug' => 'country', 'color' => '#D35400', 'description' => 'Country and folk'],
            ['name' => 'Metal', 'slug' => 'metal', 'color' => '#2C3E50', 'description' => 'Heavy metal and metalcore'],
            ['name' => 'Trap', 'slug' => 'trap', 'color' => '#E91E63', 'description' => 'Trap and drill music'],
        ];

        foreach ($genres as $genre) {
            Genre::create($genre);
        }
    }
}

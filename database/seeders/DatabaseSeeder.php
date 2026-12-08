<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Setting;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            GenreSeeder::class,
            ArtistSeeder::class,
            AlbumSeeder::class,
            TrackSeeder::class,
        ]);

        // Create admin user
        User::create([
            'name' => 'Admin',
            'email' => 'admin@ytmusic.app',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
            'is_admin' => true,
        ]);

        // Create demo user
        User::create([
            'name' => 'Demo User',
            'email' => 'demo@ytmusic.app',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
        ]);

        // Settings
        Setting::set('app_name', 'YT Music');
        Setting::set('app_tagline', 'Your music, your way');
        Setting::set('allow_registration', 'true');

        // Mark installer as complete (lock file)
        file_put_contents(storage_path('installer.lock'), date('c'));
    }
}

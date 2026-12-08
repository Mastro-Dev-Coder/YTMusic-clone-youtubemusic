<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if (app()->runningInConsole()) {
            return;
        }

        try {
            config([
                'app.name' => Setting::get('app_name', config('app.name', 'YT Music')),
                'app.description' => Setting::get('app_description', config('app.description', 'Your music, your way')),
                'app.tagline' => Setting::get('app_tagline', config('app.tagline', 'Your music, your way')),
                'app.keywords' => Setting::get('seo_keywords', config('app.keywords', 'music, streaming')),
                'app.robots' => Setting::get('seo_robots', config('app.robots', 'index, follow')),
                'app.seo_author' => Setting::get('seo_author', config('app.seo_author', '')),
                'app.logo' => Setting::get('app_logo', config('app.logo', '')),
                'app.favicon' => Setting::get('app_favicon', config('app.favicon', '')),
                'app.analytics_id' => Setting::get('google_analytics_id', config('app.analytics_id', '')),
                'app.enable_podcast' => Setting::get('enable_podcast', 'true'),
                'app.enable_radio' => Setting::get('enable_radio', 'true'),
                'app.enable_friends_room' => Setting::get('enable_friends_room', 'true'),
                'app.enable_likes' => Setting::get('enable_likes', 'true'),
                'app.items_per_page' => Setting::get('items_per_page', '12'),
                'app.maintenance_mode' => Setting::get('maintenance_mode', 'false'),
                'app.session_lifetime' => Setting::get('session_lifetime', '120'),
            ]);

            config([
                'session.lifetime' => (int) config('app.session_lifetime', 120),
            ]);
        } catch (\Exception $e) {
            //
        }
    }
}

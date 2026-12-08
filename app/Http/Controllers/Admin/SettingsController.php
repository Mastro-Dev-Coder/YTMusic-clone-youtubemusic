<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    public function general()
    {
        return view('admin.settings.general', [
            'app_name' => Setting::get('app_name', 'YT Music'),
            'app_tagline' => Setting::get('app_tagline', 'Your music, your way'),
            'allow_registration' => Setting::get('allow_registration', 'true'),
        ]);
    }

    public function seo()
    {
        return view('admin.settings.seo', [
            'app_description' => Setting::get('app_description', 'Your music, your way'),
            'seo_keywords' => Setting::get('seo_keywords', 'music, streaming, ytmusic'),
            'seo_author' => Setting::get('seo_author', 'YT Music'),
            'seo_robots' => Setting::get('seo_robots', 'index, follow'),
            'google_analytics_id' => Setting::get('google_analytics_id', ''),
        ]);
    }

    public function branding()
    {
        return view('admin.settings.branding', [
            'app_logo' => Setting::get('app_logo', ''),
            'app_favicon' => Setting::get('app_favicon', ''),
        ]);
    }

    public function features()
    {
        return view('admin.settings.features', [
            'enable_podcast' => Setting::get('enable_podcast', 'true'),
            'enable_radio' => Setting::get('enable_radio', 'true'),
            'enable_friends_room' => Setting::get('enable_friends_room', 'true'),
            'enable_likes' => Setting::get('enable_likes', 'true'),
            'items_per_page' => Setting::get('items_per_page', '12'),
            'maintenance_mode' => Setting::get('maintenance_mode', 'false'),
            'session_lifetime' => Setting::get('session_lifetime', '120'),
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'app_name' => 'nullable|string|max:255',
            'app_tagline' => 'nullable|string|max:255',
            'allow_registration' => 'nullable|string|in:true,false',
            'app_description' => 'nullable|string|max:500',
            'seo_keywords' => 'nullable|string|max:500',
            'seo_author' => 'nullable|string|max:255',
            'seo_robots' => 'nullable|string|max:255',
            'google_analytics_id' => 'nullable|string|max:100',
            'enable_podcast' => 'nullable|string|in:true,false',
            'enable_radio' => 'nullable|string|in:true,false',
            'enable_friends_room' => 'nullable|string|in:true,false',
            'enable_likes' => 'nullable|string|in:true,false',
            'items_per_page' => 'nullable|string|in:12,24,48,96',
            'maintenance_mode' => 'nullable|string|in:true,false',
            'session_lifetime' => 'nullable|string|in:60,120,180,240,480,1440',
        ]);

        foreach ($validated as $key => $value) {
            Setting::set($key, $value ?? '');
        }

        return back()->with('success', 'Settings saved successfully.');
    }

    public function uploadLogo(Request $request)
    {
        $request->validate([
            'logo' => 'required|image|mimes:jpeg,png,jpg,webp,svg|max:2048',
        ]);

        $path = $request->file('logo')->store('branding', 'public');
        Setting::set('app_logo', $path);

        return back()->with('success', 'Logo uploaded successfully.');
    }

    public function uploadFavicon(Request $request)
    {
        $request->validate([
            'favicon' => 'required|image|mimes:jpeg,png,jpg,ico,webp|max:1024',
        ]);

        $path = $request->file('favicon')->store('branding', 'public');
        Setting::set('app_favicon', $path);

        return back()->with('success', 'Favicon uploaded successfully.');
    }

    public function removeLogo()
    {
        $logo = Setting::get('app_logo');
        if ($logo) {
            Storage::disk('public')->delete($logo);
            Setting::set('app_logo', '');
        }

        return back()->with('success', 'Logo removed.');
    }

    public function removeFavicon()
    {
        $favicon = Setting::get('app_favicon');
        if ($favicon) {
            Storage::disk('public')->delete($favicon);
            Setting::set('app_favicon', '');
        }

        return back()->with('success', 'Favicon removed.');
    }
}

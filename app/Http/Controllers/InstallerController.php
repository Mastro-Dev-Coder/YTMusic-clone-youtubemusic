<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;

class InstallerController extends Controller
{
    public function index()
    {
        if (file_exists(storage_path('installer.lock'))) {
            return redirect('/');
        }

        return view('installer.index');
    }

    public function check()
    {
        $checks = [
            'php_version' => [
                'label' => 'PHP ' . phpversion(),
                'required' => '8.2',
                'passed' => version_compare(phpversion(), '8.2', '>='),
            ],
            'extensions' => [
                'label' => 'Required Extensions',
                'required' => 'mbstring, openssl, pdo, curl',
                'passed' => extension_loaded('mbstring') && extension_loaded('openssl') && extension_loaded('pdo') && extension_loaded('curl'),
            ],
            'writable_storage' => [
                'label' => 'Storage Directory Writable',
                'required' => 'Yes',
                'passed' => is_writable(storage_path()) || @chmod(storage_path(), 0755),
            ],
            'writable_bootstrap' => [
                'label' => 'Bootstrap Cache Writable',
                'required' => 'Yes',
                'passed' => is_writable(base_path('bootstrap/cache')) || @chmod(base_path('bootstrap/cache'), 0755),
            ],
            'database' => [
                'label' => 'Database Connection',
                'required' => 'MySQL/SQLite',
                'passed' => $this->testDatabase(),
            ],
        ];

        return view('installer.check', compact('checks'));
    }

    public function configure()
    {
        return view('installer.configure');
    }

    public function install(Request $request)
    {
        $request->validate([
            'admin_name' => 'required|string|max:255',
            'admin_email' => 'required|email',
            'admin_password' => 'required|string|min:8|confirmed',
        ]);

        Artisan::call('migrate:fresh', ['--force' => true]);
        Artisan::call('db:seed', ['--force' => true]);

        \App\Models\User::updateOrCreate(
            ['email' => $request->admin_email],
            [
                'name' => $request->admin_name,
                'password' => Hash::make($request->admin_password),
                'email_verified_at' => now(),
                'is_admin' => true,
            ]
        );

        Setting::set('app_name', $request->input('app_name', 'YT Music'));
        Setting::set('allow_registration', 'true');

        file_put_contents(storage_path('installer.lock'), date('c'));

        return view('installer.complete', [
            'admin_email' => $request->admin_email,
            'admin_password' => $request->admin_password,
        ]);
    }

    private function testDatabase(): bool
    {
        try {
            \Illuminate\Support\Facades\DB::connection()->getPdo();
            return true;
        } catch (\Exception) {
            return false;
        }
    }
}

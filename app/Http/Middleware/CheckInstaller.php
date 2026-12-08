<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckInstaller
{
    protected array $except = [
        'installer.*',
    ];

    public function handle(Request $request, Closure $next)
    {
        foreach ($this->except as $route) {
            if ($request->routeIs($route)) {
                return $next($request);
            }
        }

        if (!file_exists(storage_path('installer.lock'))) {
            return redirect()->route('installer.index');
        }

        return $next($request);
    }
}

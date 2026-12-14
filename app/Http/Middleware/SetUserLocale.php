<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class SetUserLocale
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->is('admin') || $request->is('admin/*')) {
            App::setLocale('id');
        } else {
            $locale = session('locale', 'id');

            $allowedLocales = [
                'id', 'en', 'ms', 'th', 'vi', 'ja', 'ko'
            ];

            if (!in_array($locale, $allowedLocales)) {
                $locale = 'id';
            }

            App::setLocale($locale);
        }

        return $next($request);
    }
}
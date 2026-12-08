<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class SetLocale
{
    public const SUPPORTED = ['it', 'en'];

    public function handle(Request $request, Closure $next)
    {
        $locale = session('locale');

        if (! in_array($locale, self::SUPPORTED, true)) {
            // cambio lingua automatico: usa l'header Accept-Language del browser
            $locale = $request->getPreferredLanguage(self::SUPPORTED) ?? config('app.fallback_locale', 'en');
        }

        App::setLocale($locale);

        return $next($request);
    }
}

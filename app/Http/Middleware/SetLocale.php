<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class SetLocale
{
    /**
     * Apply the language the visitor picked in the language switcher.
     */
    public function handle(Request $request, Closure $next)
    {
        $locale = $request->session()->get('locale', config('app.locale'));

        if (in_array($locale, config('app.available_locales', []), true)) {
            App::setLocale($locale);
        }

        return $next($request);
    }
}

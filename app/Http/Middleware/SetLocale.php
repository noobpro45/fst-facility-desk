<?php

namespace App\Http\Middleware;

use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Supported application locales.
     *
     * @var list<string>
     */
    public const SUPPORTED_LOCALES = ['id', 'en'];

    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->session()->get('locale');

        if (! is_string($locale) || ! in_array($locale, self::SUPPORTED_LOCALES, true)) {
            $userLocale = $request->user()?->preferred_locale;
            if (is_string($userLocale) && in_array($userLocale, self::SUPPORTED_LOCALES, true)) {
                $locale = $userLocale;
                $request->session()->put('locale', $locale);
            } else {
                $fallback = config('app.locale', 'id');
                $locale = in_array($fallback, self::SUPPORTED_LOCALES, true) ? $fallback : 'id';
            }
        }

        App::setLocale($locale);
        Carbon::setLocale($locale);

        return $next($request);
    }
}

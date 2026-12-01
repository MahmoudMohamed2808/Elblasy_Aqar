<?php

namespace App\Support;

use Illuminate\Http\Request;

/**
 * Single source of truth for the two interface versions: "desktop" and "mobile".
 *
 * The mode is resolved per request (explicit choice → cookie → User-Agent /
 * client hints) and bound into the container so public Blade layouts and
 * Filament PanelProviders can both read it without duplicating detection.
 */
class UiMode
{
    public const DESKTOP = 'desktop';
    public const MOBILE = 'mobile';

    /** Cookie kept plaintext (see bootstrap/app.php::encryptCookies except). */
    public const COOKIE = 'ui_mode';

    public static function detect(Request $request): string
    {
        $explicit = $request->query(self::COOKIE)
            ?? $request->input(self::COOKIE)
            ?? $request->cookie(self::COOKIE);

        if (in_array($explicit, [self::DESKTOP, self::MOBILE], true)) {
            return $explicit;
        }

        return self::looksMobile($request) ? self::MOBILE : self::DESKTOP;
    }

    public static function looksMobile(Request $request): bool
    {
        $headers = $request->headers;

        if ($headers->get('Sec-CH-UA-Mobile') === '?1') {
            return true;
        }
        if ($headers->get('Sec-CH-UA-Mobile') === '?0') {
            return false;
        }

        $ua = strtolower((string) $headers->get('User-Agent'));

        foreach (['iphone', 'ipod', 'windows phone', 'blackberry', 'opera mini'] as $needle) {
            if (str_contains($ua, $needle)) {
                return true;
            }
        }

        if (str_contains($ua, 'mobile')) {
            return true;
        }

        // Tablets (iPad / Android without the "Mobile" token).
        return str_contains($ua, 'ipad')
            || (str_contains($ua, 'android') && ! str_contains($ua, 'mobile'));
    }

    public static function current(): string
    {
        if (app()->bound('ui.mode')) {
            return (string) app('ui.mode');
        }

        // PanelProviders resolve colours while providers boot — before global
        // middleware runs — so detect straight from the current request here.
        if (app()->bound('request')) {
            return self::detect(app('request'));
        }

        return self::DESKTOP;
    }

    public static function isMobile(): bool
    {
        return self::current() === self::MOBILE;
    }

    public static function isDesktop(): bool
    {
        return self::current() === self::DESKTOP;
    }
}

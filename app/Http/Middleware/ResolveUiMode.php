<?php

namespace App\Http\Middleware;

use App\Support\UiMode;
use Closure;
use Illuminate\Http\Request;

/**
 * Runs on the global stack so it also covers Filament routes and 404 pages.
 *
 * It only READS the mode. Changing the mode is done through UiModeController,
 * which queues a plaintext cookie; the cookie is excluded from EncryptCookies
 * so it is readable here before the web middleware group decrypts cookies.
 */
class ResolveUiMode
{
    public function handle(Request $request, Closure $next)
    {
        $mode = UiMode::detect($request);

        app()->instance('ui.mode', $mode);
        $request->attributes->set('ui.mode', $mode);
        view()->share('uiMode', $mode);

        return $next($request);
    }
}

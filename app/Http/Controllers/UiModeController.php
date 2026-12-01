<?php

namespace App\Http\Controllers;

use App\Support\UiMode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class UiModeController extends Controller
{
    public function update(Request $request)
    {
        $mode = $request->validate([
            'mode' => 'required|in:desktop,mobile',
        ])['mode'];

        Cookie::queue(Cookie::make(
            UiMode::COOKIE,
            $mode,
            60 * 24 * 365,
            path: '/',
            secure: $request->isSecure(),
            httpOnly: true,
            sameSite: 'lax',
        ));

        return redirect()->back(fallback: '/');
    }
}

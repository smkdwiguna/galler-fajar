<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;

class VisitorToken
{
    public const COOKIE = 'dwiguna_visitor';

    /**
     * Return a stable hashed token for the current visitor and refresh the cookie.
     */
    public static function hash(Request $request): string
    {
        $raw = $request->cookie(self::COOKIE);

        if (! is_string($raw) || strlen($raw) < 12) {
            $raw = (string) Str::uuid();
        }

        Cookie::queue(self::COOKIE, $raw, 60 * 24 * 365 * 5);

        return hash('sha256', $raw);
    }
}

<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Header keamanan dasar untuk semua respons. */
class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        $h = $response->headers;

        $h->set('X-Content-Type-Options', 'nosniff');
        $h->set('X-Frame-Options', 'SAMEORIGIN');          // cegah clickjacking (iframe PDF sendiri tetap boleh)
        $h->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $h->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
        $h->remove('X-Powered-By');
        if (!headers_sent()) {
            header_remove('X-Powered-By'); // header bawaan PHP (versi PHP tidak perlu diumumkan)
        }
        if ($request->isSecure()) {
            $h->set('Strict-Transport-Security', 'max-age=31536000');
        }
        if ($request->is('admin', 'admin/*')) {
            $h->set('X-Robots-Tag', 'noindex, nofollow');
            $h->set('Cache-Control', 'no-store, private');  // halaman admin jangan disimpan di cache browser/proxy
        }

        return $response;
    }
}

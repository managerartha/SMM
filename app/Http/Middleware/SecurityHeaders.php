<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    /** Rute yang responsnya boleh dibingkai oleh halaman SMM sendiri. */
    private const FRAMABLE_ROUTES = ['documents.preview'];

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        // Pratinjau PDF boleh ditampilkan dalam bingkai, tetapi hanya oleh halaman SMM sendiri (same-origin).
        $framable = in_array($request->route()?->getName(), self::FRAMABLE_ROUTES, true);
        $response->headers->set('X-Frame-Options', $framable ? 'SAMEORIGIN' : 'DENY');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'same-origin');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
        $response->headers->set('Content-Security-Policy', $framable
            ? "frame-ancestors 'self'"
            : "default-src 'self'; img-src 'self' data:; style-src 'self' 'unsafe-inline'; script-src 'self' 'unsafe-inline' 'unsafe-eval'; frame-ancestors 'none'; form-action 'self' https://accounts.google.com; base-uri 'self'");
        if ($request->isSecure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000');
        }

        return $response;
    }
}

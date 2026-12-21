<?php

declare(strict_types=1);

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class CabecerasSeguras implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        $response->setHeader('X-Content-Type-Options', 'nosniff');
        $response->setHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->setHeader('Referrer-Policy', 'strict-origin-when-cross-origin');

        $response->setHeader('Permissions-Policy', 'geolocation=(self), camera=(), microphone=(), payment=()');

        if (ENVIRONMENT === 'production') {
            $response->setHeader('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        helper('csp');
        $nonce = csp_nonce();

        $ga = 'https://www.googletagmanager.com https://www.google-analytics.com';
        $csp = "default-src 'self'; "
            . "img-src 'self' data: blob: https://*.tile.openstreetmap.org "
            . "https://*.googleusercontent.com https://platform-lookaside.fbsbx.com "
            . "https://*.fbcdn.net https://*.cdninstagram.com "
            . "https://www.google-analytics.com https://*.google-analytics.com; "
            . "style-src 'self' 'unsafe-inline'; "
            . "script-src 'self' 'nonce-{$nonce}' {$ga}; "
            . "font-src 'self'; "
            . "connect-src 'self' {$ga} https://*.google-analytics.com https://*.analytics.google.com; "
            . "object-src 'none'; "
            . "frame-src 'none'; "
            . "frame-ancestors 'self'; "
            . "base-uri 'self'; "
            . "form-action 'self'";
        $response->setHeader('Content-Security-Policy', $csp);

        return $response;
    }
}

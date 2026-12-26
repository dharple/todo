<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Content Security Policy
    |--------------------------------------------------------------------------
    |
    | Sent on web responses.  With report_only enabled, the browser logs
    | violations to the console instead of blocking them; use that locally,
    | where Laravel's debug error pages rely on inline scripts.
    |
    | Scripts and stylesheets from other sites need the nonce that the
    | middleware adds to script-src and style-src, so that the policy doesn't
    | allow everything on a shared CDN.  Fonts can't use a nonce, so font-src
    | lists the CDN for Font Awesome.
    |
    | Bootstrap's CSS uses data: SVGs for some icons, so img-src allows data:.
    |
    */

    'csp' => [
        'report_only' => (bool) env('CSP_REPORT_ONLY', false),
        'directives' => [
            'default-src'     => ["'self'"],
            'script-src'      => ["'self'"],
            'style-src'       => ["'self'"],
            'font-src'        => ["'self'", 'https://cdnjs.cloudflare.com'],
            'img-src'         => ["'self'", 'data:'],
            'connect-src'     => ["'self'"],
            'object-src'      => ["'none'"],
            'base-uri'        => ["'self'"],
            'form-action'     => ["'self'"],
            'frame-ancestors' => ["'none'"],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Passwords
    |--------------------------------------------------------------------------
    |
    | The minimum length of new passwords.  NIST SP 800-63B recommends at least
    | 15 characters when a password is the only authentication factor, and
    | recommends against requiring a mix of character types.
    |
    */

    'password' => [
        'min' => 15,
    ],

    /*
    |--------------------------------------------------------------------------
    | Throttling
    |--------------------------------------------------------------------------
    |
    | See \Illuminate\Cache\RateLimiting\Limit for details.
    |
    */

    'throttling' => [
        'login' => [
            'ip' => [
                'maxAttempts' => 3,
                'decaySeconds' => 60,
            ],
            'username' => [
                'maxAttempts' => 5,
                'decaySeconds' => 60,
            ],
        ],
        'password_change' => [
            'maxAttempts' => 5,
            'decaySeconds' => 60,
        ],
    ],

];

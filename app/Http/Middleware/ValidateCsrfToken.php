<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken as Middleware;

class ValidateCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array<int, string>
     */
    protected $except = [
        // Login endpoint - users aren't authenticated yet
        'api/login',
        // CSRF token endpoint - needed to get the token
        'api/csrf-token',
        // Sanctum CSRF cookie endpoint
        'sanctum/csrf-cookie',
    ];

    /**
     * Determine if the request should be excluded from CSRF verification.
     * Exclude all API routes since we're using token-based authentication (Sanctum).
     *
     * @param  \Illuminate\Http\Request  $request
     * @return bool
     */
    protected function inExceptArray($request)
    {
        // Exclude all API routes from CSRF verification
        // API routes use Sanctum token authentication, not session-based auth
        if ($request->is('api/*')) {
            return true;
        }

        return parent::inExceptArray($request);
    }
}


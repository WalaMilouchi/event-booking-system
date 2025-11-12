<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

class Authenticate extends Middleware
{
    /**
     * Handle unauthenticated users.
     */
    protected function redirectTo($request): ?string
    {
        // 🔹 Pour les APIs, on ne redirige pas vers une page web
        if ($request->expectsJson()) {
            return null;
        }

        // 🔹 Désactive complètement la redirection vers une route "login"
        return null;
    }
}

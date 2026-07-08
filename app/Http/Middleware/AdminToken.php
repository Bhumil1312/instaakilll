<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminToken
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();
        $expected = hash('sha256', env('ADMIN_USERNAME', 'admin') . ':' . env('ADMIN_PASSWORD', 'admin123') . ':' . env('ADMIN_PASSWORD', 'admin123'));

        if (!$token || $token !== $expected) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        return $next($request);
    }
}

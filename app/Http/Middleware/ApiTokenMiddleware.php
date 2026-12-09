<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Pertemuan 12: Token-Based Authentication untuk REST API.
 *
 * Request harus membawa header:  Authorization: Bearer <API_TOKEN>
 * Token valid dibaca dari config('services.api.token') (bersumber dari .env),
 * BUKAN env() langsung, supaya tetap jalan saat `php artisan config:cache`.
 */
class ApiTokenMiddleware
{
    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $validToken = (string) config('services.api.token');
        $incoming   = (string) $request->bearerToken();

        // hash_equals() = perbandingan constant-time (tahan timing attack).
        // Jika API_TOKEN belum diisi di server, tolak semua request (fail closed).
        if ($validToken === '' || $incoming === '' || ! hash_equals($validToken, $incoming)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized: Invalid or missing API token',
            ], 401);
        }

        return $next($request);
    }
}

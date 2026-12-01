<?php

namespace App\Http\Middleware;

use App\Models\ApiKey;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class ApiAuthenticate
{
    /**
     * Handle an incoming request.
     * Supports both Dynamic Database API Keys (Header: X-API-KEY),
     * Environment Static Key (AVERROES_API_KEY),
     * and Laravel Sanctum Bearer Token.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Check Server-to-Server API Key (Header: X-API-KEY)
        $clientKey = $request->header('X-API-KEY') ?? $request->header('x-api-key');

        if (!empty($clientKey)) {
            $hashedClientKey = hash('sha256', (string) $clientKey);
            $apiKeyRecord = ApiKey::where('key', $hashedClientKey)->active()->first();

            if ($apiKeyRecord) {
                // Record last used time silently
                $apiKeyRecord->forceFill(['last_used_at' => now()])->saveQuietly();
                $request->attributes->set('api_key', $apiKeyRecord);
                return $next($request);
            }

            // Fallback: Check static .env key for development
            $envKey = config('services.averroes.api_key', env('AVERROES_API_KEY'));
            if ($envKey && hash_equals((string) $envKey, (string) $clientKey)) {
                return $next($request);
            }

            return response()->json([
                'success' => false,
                'message' => 'API Key yang diberikan tidak valid atau sudah dinonaktifkan.',
            ], Response::HTTP_UNAUTHORIZED);
        }

        // 2. Check Laravel Sanctum Bearer Token
        if (Auth::guard('sanctum')->check()) {
            Auth::shouldUse('sanctum');
            return $next($request);
        }

        // 3. Fallback: Unauthorized
        return response()->json([
            'success' => false,
            'message' => 'Akses ditolak. Harap sertakan header X-API-KEY yang valid atau Bearer Token.',
        ], Response::HTTP_UNAUTHORIZED);
    }
}

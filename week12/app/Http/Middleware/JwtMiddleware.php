<?php

namespace App\Http\Middleware;

use Closure;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;
use Tymon\JWTAuth\Facades\JWTAuth;

class JwtMiddleware
{
    /**
     * Memvalidasi JWT token dari header Authorization.
     *
     * Header yang diharapkan:
     *   Authorization: Bearer <token>
     *
     * Jika token tidak ada  → 401 "Unauthorized"
     * Jika token tidak valid → 401 "Token invalid"
     * Jika token kadaluarsa  → 401 "Token expired"
     */
    public function handle(Request $request, Closure $next): mixed
    {
        try {
            $user = JWTAuth::parseToken()->authenticate();

            if (! $user) {
                return $this->unauthorized('User tidak ditemukan.');
            }
        } catch (TokenExpiredException) {
            return $this->unauthorized('Token sudah kadaluarsa.');
        } catch (TokenInvalidException) {
            return $this->unauthorized('Token invalid.');
        } catch (JWTException) {
            return $this->unauthorized('Unauthorized');
        }

        return $next($request);
    }

    private function unauthorized(string $message): JsonResponse
    {
        return response()->json(['message' => $message], 401);
    }
}

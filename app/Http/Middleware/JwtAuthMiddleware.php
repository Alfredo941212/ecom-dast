<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class JwtAuthMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $header = $request->header('Authorization');

        if (!$header || !str_starts_with($header, 'Bearer ')) {
            return response()->json(['message' => 'Token requerido'], 401);
        }

        $token = substr($header, 7);

        try {
            $decoded = JWT::decode($token, new Key(env('JWT_SECRET'), 'HS256'));

            /** @var \App\Models\User|null $user */
            $user = User::find($decoded->sub);

            if (!$user) {
                return response()->json(['message' => 'Usuario no encontrado'], 401);
            }

            $request->attributes->set('auth_user', $user);

            return $next($request);
        } catch (\Throwable $e) {
            return response()->json(['message' => 'Token inválido o expirado'], 401);
        }
    }
}
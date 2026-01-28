<?php

namespace App\Http\Middleware;

use Closure;

use Illuminate\Support\Str;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class Jwtverifie
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if (!$request->header('Authorization') || !$request->header('username')) {
            return response()->json(['status' => 2, 'message' => 'Unauthorized'], 401);
        }

        $header = $request->header('Authorization');
        $username = $request->header('username');

        if (!Str::startsWith($header, 'Bearer ')) {
            return response()->json(['status' => 2, 'message' => 'Unauthorized'], 401);
        }

        $token = Str::substr($header, 7);

        try {
            $decoded = JWT::decode($token, new Key(config('jwt.key'), 'HS256'));
        } catch (\Exception $e) {
            return response()->json(['status' => 2, 'message' => 'Unauthorized'], 401);
        }

        $usertoken = $decoded->sub ?? null;
        $exptoken = $decoded->exp ?? 0;

        if (!$usertoken || $username !== $usertoken) {
            return response()->json(['status' => 2, 'message' => 'Unauthorized'], 401);
        }

        if ($exptoken < time()) {
            return response()->json(['status' => 2, 'message' => 'Unauthorized'], 401);
        }

        return $next($request);
    }
}

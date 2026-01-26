<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\HeaderBag;

class Cors
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        // Hanya tambahkan header jika method 'header' tersedia (bukan StreamedResponse)
        if (method_exists($response, 'header')) {
            $response->header('Access-Control-Allow-Origin', '*');
            $response->header('Access-Control-Allow-Methods', 'HEAD, GET, POST, PUT, DELETE, OPTIONS');
            $response->header('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With, username');
        }

        return $response;
    }
}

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
        if (!$request->header('Authorization')) {
            $response = [
                'status' => 2,
                'message' => 'Unauthorized',
            ];
            return response()->json($response, 413);
        } else if (!$request->header('username')) {
            $response = [
                'status' => 2,
                'message' => 'Unauthorized',
            ];
            return response()->json($response, 413);
        } else {
            $header = $request->header('Authorization');
            $username = $request->header('username');
            // dd($username);

            if ($header == null || $header == "") {
                //kosongan
                redirect('api/logout');
            } else {
                if (Str::startsWith($header, 'Bearer ')) {
                    $hasil = Str::substr($header, 7);
                    $decoded = JWT::decode($hasil, new Key(config('jwt.key'), 'HS256'));
                    $usertoken = $decoded->sub;
                    $exptoken = $decoded->exp;
                    if ($username == $usertoken) {
                        if ($exptoken >= time()) {
                            //aman
                            return $next($request);
                        } else {
                            //token exp
                            redirect('api/logout');
                            // $response = [
                            //     'status' => 2,
                            //     'message' => 'Unauthorized',
                            // ];
                            // return response()->json($response, 413);
                        }
                    } else {
                        //user berbeda
                        redirect('api/logout');
                        // $response = [
                        //     'status' => 2,
                        //     'message' => 'Unauthorized',
                        // ];
                        // return response()->json($response, 413);
                    }
                } else {
                    $response = [
                        'status' => 2,
                        'message' => 'Unauthorized',
                    ];
                    return response()->json($response, 413);
                }
            }
        }
    }
}

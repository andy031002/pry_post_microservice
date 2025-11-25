<?php

namespace App\Http\Middleware;

use Closure;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpFoundation\Response;

class CheckAuthToken
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();
        if (!$token) {
            return response()->json([
                'message' => 'No se ha proporcionado el Token'
            ], 401);
        }

        // Autenticacion del Token
        try {
            $response = Http::withToken($token)->get('http://127.0.0.1:8000/api/validate_token');
        } catch (Exception $e) {
            return response()->json(['message' => 'Error'], 401);
        }
        
        if ($response->failed()) {
            return response()->json([
                'message' => 'Token inválido'
            ], 401);
        }

        //Guardar Datos
        $request->merge(
            ['auth_user' => $response->json('user')]
        );

        // Request
        return $next($request);
    }
}

<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class User
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
    $user = auth()->user();

    if (!$user || $user->role_nom !== "user") {
        
        return response()->json([
            'message' => 'Accès refusé'
        ], 403);
    }

    return $next($request);
}
}
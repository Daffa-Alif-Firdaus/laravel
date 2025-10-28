<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsCustomer
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Cek apakah user sudah login DAN rolenya 'user' (customer)
        if (Auth::check() && Auth::user()->role == 'user') {
            return $next($request);
        }
        
        // Jika tidak, tolak
        return response()->json(['message' => 'Forbidden: Requires customer access.'], 403);
    }
}

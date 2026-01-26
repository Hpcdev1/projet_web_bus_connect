<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */

    protected function redirectTo(Request $request): ?string
    {
        return $request->expectsJson()
        ? null
        :route('login');
    }

    public function handle(Request $request, Closure $next): Response
    {
        if(!Auth::check()){
            return redirect()->route('login')->with('error', 'Veuillez vous connecter d\'abord');
        }

        if ($request->user()->role !== 'admin') {
            return response()->json(['message' => 'Accès refusé. Administrateur requis.'], 403);
        }
        return $next($request);
    }
}

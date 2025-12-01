<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, $role)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Si on veut accepter plusieurs rôles on pourrait gérer une liste, ici on compare simple
        if (Auth::user()->role !== $role) {
    abort(403, "Vous n'avez pas accès.");
}


        return $next($request);
    }
}

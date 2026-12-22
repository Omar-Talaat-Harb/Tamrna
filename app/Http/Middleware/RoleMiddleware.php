<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next):Response
    {
        $user = auth('api')->user();
        if(!$user->role?->permissions->contains('name', $request->route()?->getName()))
        {
            abort(403,'Unauthorized Action');
        }
        
        return $next($request);
    }
}

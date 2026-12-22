<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;


class CheckTokenVersion
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $payload = auth('api')->payload();
        $user = auth('api')->user();

        if (! $user || $payload->get('tv') !== $user->token_version) {
            auth('api')->invalidate();
            return response()->json(['message' => 'Session revoked'], 401);
        }

        return $next($request);
    }
}

<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Enums\socailmediaPlatforms;

class ValidatePlatform
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $platform = $request->route('platform');

        if (!socailmediaPlatforms::isValid($platform)) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Invalid platform'], 404);
            }

            return redirect('/')->with('error', 'Platform not supported');
        }
        return $next($request);
    }
}

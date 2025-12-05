<?php
namespace App\Http\Middleware;
use Closure;

class AdminOnly
{
    public function handle($request, Closure $next)
    {
        $user = $request->user();
        if (!$user || $user->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized. Admins only.'], 403);
        }
        return $next($request);
    }
}

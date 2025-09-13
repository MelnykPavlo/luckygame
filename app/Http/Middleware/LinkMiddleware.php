<?php

namespace App\Http\Middleware;

use App\Models\User;
use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LinkMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response) $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->input('token') ? : $request->route('token');
        $user = User::where('token', $token)->first();
        if (!$user) {
            abort(404, 'Link not found');
        }
        if (!$user->is_link_active || $user->link_expires_at < Carbon::now()) {
            abort(403, 'Link expired or deactivated');
        }
        $request->attributes->set('user', $user);
        return $next($request);
    }
}

<?php

namespace Modules\Notes\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DevLogin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        abort_unless(app()->environment('local'), 403);
        Auth::setUser(User::query()->firstOrFail());
        return $next($request);
    }
}

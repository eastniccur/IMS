<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTwoFactorEnabled
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (
            !$user->two_factor_secret ||
            !$user->two_factor_confirmed_at
        ) {
            return redirect()
                ->route('two-factor.setup')
                ->with(
                    'warning',
                    'Please complete two-factor authentication setup.'
                );
        }
        return $next($request);
    }
}

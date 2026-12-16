<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class ChitFundsAdminMiddleware
{
    /**
     * Ensure the user is authenticated specifically via the standalone Chit Funds portal.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (
            !Auth::check()
            || !Auth::user()->is_admin
            || $request->session()->get('chitfunds_portal_authenticated') !== true
        ) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Chit Funds portal authentication required.',
                ], 401);
            }

            return redirect()->route('chitfunds.login');
        }

        return $next($request);
    }
}


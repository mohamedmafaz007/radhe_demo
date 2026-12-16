<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AdminLoginController extends Controller
{
    /**
     * Show the admin login form
     */
    public function showLoginForm()
    {
        if (Auth::check() && Auth::user()->is_admin) {
            return redirect()->route('admin.dashboard');
        }

        return response()
            ->view('auth.admin-login')
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache');
    }

    /**
     * Show the standalone Chit Funds admin portal login form
     */
    public function showChitFundsLoginForm(Request $request)
    {
        if (Auth::check() && Auth::user()->is_admin && $request->session()->get('chitfunds_portal_authenticated') === true) {
            return redirect()->route('chitfunds.index');
        }

        return response()
            ->view('auth.chitfunds-login')
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache');
    }

    /**
     * Shared admin credential verification and session login
     */
    private function attemptAdminLogin(Request $request, string $redirectRoute, bool $markChitFundsPortal = false, array $redirectParams = [])
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::check() && !Auth::user()->is_admin) {
            Auth::logout();
        }

        $credentials = $request->only('email', 'password');
        $credentials['is_admin'] = true;
        $credentials['is_active'] = true;

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();

            if ($markChitFundsPortal) {
                $request->session()->put('chitfunds_portal_authenticated', true);
            }

            return redirect()->route($redirectRoute, $redirectParams);
        }

        throw ValidationException::withMessages([
            'email' => ['The provided credentials do not match our records or you do not have admin privileges.'],
        ]);
    }

    /**
     * Handle admin login
     */
    public function login(Request $request)
    {
        $request->session()->forget('chitfunds_portal_authenticated');
        return $this->attemptAdminLogin($request, 'admin.dashboard');
    }

    /**
     * Handle standalone Chit Funds portal login (uses dedicated Chit Funds credentials)
     */
    public function chitFundsLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $portalEmail = strtolower(trim((string) config('services.chitfunds.email', 'admin@radhecrackers.com')));
        $portalHash = (string) config('services.chitfunds.password_hash');

        if (
            strtolower(trim((string) $request->email)) === $portalEmail
            && !empty($portalHash)
            && Hash::check((string) $request->password, $portalHash)
        ) {
            $adminUser = User::where('email', $portalEmail)
                ->where('is_admin', true)
                ->where('is_active', true)
                ->first()
                ?? User::where('is_admin', true)->where('is_active', true)->orderBy('id')->first();

            if ($adminUser) {
                Auth::login($adminUser, $request->filled('remember'));
                $request->session()->regenerate();
                $request->session()->put('chitfunds_portal_authenticated', true);

                return redirect()->route('chitfunds.index', ['tab' => 'overview']);
            }
        }

        throw ValidationException::withMessages([
            'email' => ['The provided Chit Funds credentials do not match our records.'],
        ]);
    }

    /**
     * Handle admin logout
     */
    public function logout(Request $request)
    {
        return $this->performAdminLogout($request, 'admin.login');
    }

    /**
     * Handle standalone Chit Funds admin portal logout
     */
    public function chitFundsLogout(Request $request)
    {
        $request->session()->forget('chitfunds_portal_authenticated');
        return $this->performAdminLogout($request, 'chitfunds.login');
    }

    /**
     * Shared admin logout helper
     */
    private function performAdminLogout(Request $request, string $redirectRoute)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route($redirectRoute);
    }
} 
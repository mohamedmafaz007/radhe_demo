<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chit Funds Admin Login - Radhe Crackers</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center px-4 py-8">
    <div class="max-w-md w-full space-y-6">
        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 p-6 sm:p-8">
            <!-- Header -->
            <div class="text-center mb-7">
                <div class="mx-auto h-16 w-16 rounded-2xl flex items-center justify-center mb-4 shadow-lg" style="background: linear-gradient(135deg, #1E093B 0%, #3B156C 60%, #B67121 100%);">
                    <i class="fas fa-coins text-amber-300 text-2xl"></i>
                </div>
                <span class="inline-block text-[11px] font-black uppercase tracking-wider px-3 py-0.5 rounded-full bg-amber-100 text-amber-900 mb-2">
                    Chit Funds Portal
                </span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900">Chit Funds Login</h2>
                <p class="mt-1.5 text-xs sm:text-sm text-gray-600">Sign in with your dedicated Chit Funds Portal credentials</p>
            </div>

            @if(session('info'))
                <div class="mb-4 bg-amber-50 border border-amber-200 text-amber-800 px-4 py-2.5 rounded-xl text-xs font-medium">
                    <i class="fas fa-info-circle mr-1.5"></i>{{ session('info') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-2.5 rounded-xl text-xs font-medium">
                    <i class="fas fa-exclamation-circle mr-1.5"></i>{{ session('error') }}
                </div>
            @endif

            <!-- Login Form -->
            <form class="space-y-5" method="POST" action="{{ route('chitfunds.login') }}" autocomplete="off">
                @csrf

                <!-- Email -->
                <div>
                    <label for="email" class="block text-xs font-bold text-gray-700 uppercase tracking-wide mb-1">
                        Email Address
                    </label>
                    <div class="relative">
                        <input id="email" name="email" type="email" required
                               autocomplete="off" readonly
                               class="appearance-none block w-full px-3.5 py-2.5 pr-10 border border-gray-300 placeholder-gray-400 text-gray-900 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500 text-sm bg-white @error('email') border-red-500 @enderror"
                               placeholder="Enter Chit Funds email"
                               value="{{ old('email') }}">
                        <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none">
                            <i class="fas fa-envelope text-gray-500"></i>
                        </div>
                    </div>
                    @error('email')
                        <p class="mt-1 text-xs text-red-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-xs font-bold text-gray-700 uppercase tracking-wide mb-1">
                        Password
                    </label>
                    <div class="relative">
                        <input id="password" name="password" type="password" required
                               autocomplete="new-password" readonly
                               class="appearance-none block w-full px-3.5 py-2.5 pr-10 border border-gray-300 placeholder-gray-400 text-gray-900 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500 text-sm bg-white @error('password') border-red-500 @enderror"
                               placeholder="Enter your password">
                        <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none">
                            <i class="fas fa-lock text-gray-500"></i>
                        </div>
                    </div>
                    @error('password')
                        <p class="mt-1 text-xs text-red-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Remember Me -->
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input id="remember" name="remember" type="checkbox"
                               class="h-4 w-4 text-amber-600 focus:ring-amber-500 border-gray-300 rounded">
                        <label for="remember" class="ml-2 block text-xs sm:text-sm text-gray-700 font-medium">
                            Remember me
                        </label>
                    </div>
                </div>

                <!-- Submit Button -->
                <div>
                    <button type="submit"
                            class="w-full flex items-center justify-center gap-2 py-2.5 px-4 border border-transparent text-sm font-bold rounded-xl text-white shadow-lg hover:opacity-95 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-amber-500 transition"
                            style="background-color: #1E093B">
                        <i class="fas fa-sign-in-alt"></i>
                        <span>Sign in to Chit Funds</span>
                    </button>
                </div>
            </form>

            <!-- Footer -->
            <div class="mt-6 pt-5 border-t border-gray-100 flex items-center justify-center text-xs">
                <a href="{{ route('home') }}" class="text-gray-600 hover:text-gray-900 font-semibold">
                    <i class="fas fa-arrow-left mr-1"></i> Back to Website
                </a>
            </div>
        </div>

        <!-- Security Notice -->
        <div class="text-center">
            <p class="text-xs text-gray-500">
                <i class="fas fa-shield-alt mr-1"></i>
                Dedicated Chit Funds Administration Area
            </p>
        </div>
    </div>

    <script>
        // Prevent browser back/forward cache from holding a stale CSRF token
        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                window.location.reload();
            }
        });

        // Prevent browser password managers from pre-filling email/password before user interacts
        document.addEventListener('DOMContentLoaded', function () {
            let userInteracted = false;
            ['pointerdown', 'keydown', 'touchstart'].forEach(function (evt) {
                window.addEventListener(evt, function () {
                    userInteracted = true;
                }, { once: true, passive: true });
            });

            document.querySelectorAll('#email, #password').forEach(function (input) {
                const unlock = function () {
                    input.removeAttribute('readonly');
                };
                input.addEventListener('pointerdown', unlock);
                input.addEventListener('keydown', unlock);
                input.addEventListener('focus', function () {
                    if (userInteracted) {
                        unlock();
                    }
                });
            });
        });
    </script>
</body>
</html>


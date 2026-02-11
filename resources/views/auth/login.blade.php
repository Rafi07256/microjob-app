<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Work Up Job</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Montserrat', sans-serif; }
        .teal-section { background-color: #336a86; min-height: 600px; }
        .login-card { background-color: #e2f0f1; border-radius: 20px; overflow: hidden; }
        .card-header { background-color: #22af61; color: white; padding: 15px 25px; font-weight: bold; font-size: 18px; }
        .form-input { border: 1px solid #99c2d1; border-radius: 8px; background: #f0f9fa; }
    </style>
</head>
<body class="bg-white">
    @include('inc.menu')

    <!-- Navbar (Same as Landing Page) -->
    <header class="max-w-7xl mx-auto flex justify-between items-center py-5 px-6">
        <div class="flex items-center">
            <a href="{{ route('home') }}" class="flex items-center">
            <span class="text-2xl font-black text-blue-900 uppercase tracking-tighter">
                WORK<span class="text-green-500">HUB</span> 
            </span>
        </a>
        </div>
        <nav class="flex items-center space-x-6 text-[14px]">
            <a href="{{ route('contact') }}" class="text-green-500 hover:underline">Live Support</a>
            <a href="{{ route('referral') }}" class="text-green-500 hover:underline">Referral Program</a>
            <a href="{{ route('register') }}" class="text-green-500 hover:underline font-semibold">Register</a>
            <a href="{{ route('login') }}" class="text-green-500 hover:underline">Login</a>
            <!-- Navbar এ আপনার বাটনটি এমন হবে -->
<div onclick="toggleMenu()" class="bg-blue-950 p-2 rounded cursor-pointer hover:bg-blue-900 transition">
    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
    </svg>
</div>
        </nav>
    </header>

    <!-- Page Title Section -->
    <div class="py-16 bg-white text-center">
        <h1 class="text-4xl md:text-5xl font-black text-[#1e2d4d] uppercase tracking-wide">Welcome to Work Up Job</h1>
    </div>

    <!-- Blue/Teal Login Section -->
    <section class="teal-section py-20 relative overflow-hidden">
        <!-- Background Circles Decorations -->
        <div class="absolute -left-20 top-20 w-80 h-80 border-[40px] border-white/5 rounded-full"></div>
        <div class="absolute -right-20 bottom-10 w-60 h-60 border-[30px] border-white/5 rounded-full"></div>

        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-2 gap-10 items-center">
            
            <!-- Left Side: Text -->
            <div class="text-white space-y-4">
                <h3 class="text-xl font-bold">Login Account</h3>
                <p class="text-lg leading-relaxed opacity-90 max-w-lg">
                    → Work Up Job, the go-to website for remote job opportunities that can help you earn money quickly and easily. we have something for everyone.
                </p>
                <p class="text-xl font-semibold italic">Small Gigs. Big Results.</p>
            </div>

            <!-- Right Side: Login Card -->
            <div class="flex justify-center md:justify-end">
                <div class="login-card w-full max-w-md shadow-2xl">
                    <div class="card-header">
                        Sign in with your account
                    </div>
                    
                    <div class="p-8">
                        <form method="POST" action="{{ route('login') }}">
                            @csrf

                            <!-- Email Address -->
                            <div class="mb-6">
                                <label class="block text-gray-600 text-sm mb-2 font-semibold">Email Address</label>
                                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                                    class="w-full form-input p-3 focus:outline-none focus:ring-2 focus:ring-green-400"
                                    placeholder="Enter your email">
                                <x-input-error :messages="$errors->get('email')" class="mt-2" />
                            </div>

                            <!-- Password -->
                            <div class="mb-4">
                                <label class="block text-gray-600 text-sm mb-2 font-semibold">Password</label>
                                <input type="password" name="password" required
                                    class="w-full form-input p-3 focus:outline-none focus:ring-2 focus:ring-green-400"
                                    placeholder="Enter password">
                                <x-input-error :messages="$errors->get('password')" class="mt-2" />
                            </div>

                            <!-- Remember Me -->
                            <div class="flex items-center mb-6">
                                <input type="checkbox" name="remember" id="remember" class="rounded border-gray-300 text-green-600 shadow-sm">
                                <label for="remember" class="ml-2 text-sm text-gray-600 font-medium">Remember me</label>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex justify-end mb-6">
                                <button type="submit" class="bg-[#22af61] hover:bg-[#1d9653] text-white font-bold py-3 px-10 rounded-lg shadow-lg transition">
                                    Login
                                </button>
                            </div>

                            <!-- Footer Links -->
                            <div class="flex justify-between items-center text-xs font-bold text-gray-600 border-t border-gray-300 pt-6">
                                <div>
                                    New to Work Up Job? 
                                    <a href="{{ route('register') }}" class="text-blue-900 underline">Create new account</a>
                                </div>
                                @if (Route::has('password.request'))
                                    <a href="{{ route('password.request') }}" class="text-blue-900 underline">Forgot password?</a>
                                @endif
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer Include -->
    @include('inc.footer')

</body>
</html>
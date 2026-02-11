<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create An Account - Work Up Job</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Montserrat', sans-serif; }
        .teal-section { background-color: #336a86; min-height: 700px; }
        .register-card { background-color: #e2f0f1; border-radius: 20px; overflow: hidden; }
        .card-header { background-color: #22af61; color: white; padding: 15px 25px; font-weight: bold; font-size: 18px; }
        .form-input { border: 1px solid #99c2d1; border-radius: 8px; background: #ffffff; }
        .captcha-box { background: white; border: 1px solid #d1d5db; border-radius: 4px; padding: 10px; display: flex; align-items: center; justify-content: space-between; }
    </style>
</head>
<body class="bg-white">
    @include('inc.menu')

    <!-- Navbar -->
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

    <!-- Page Title -->
    <div class="py-16 bg-white text-center">
        <h1 class="text-4xl md:text-5xl font-black text-[#1e2d4d] uppercase tracking-wide">Create An Account</h1>
    </div>

    <!-- Main Registration Section -->
    <section class="teal-section py-20 relative overflow-hidden">
        <!-- Background Decorations -->
        <div class="absolute -left-20 top-20 w-80 h-80 border-[40px] border-white/5 rounded-full"></div>
        <div class="absolute -right-20 bottom-10 w-60 h-60 border-[30px] border-white/5 rounded-full"></div>

        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-2 gap-16 items-start">
            
            <!-- Left Side: Content -->
            <div class="text-white space-y-6 pt-10">
                <div class="flex items-center space-x-2">
                    <span class="text-2xl">→</span>
                    <h3 class="text-xl font-bold">Sign Up</h3>
                </div>
                <p class="text-[15px] leading-relaxed opacity-90 text-justify">
                    For a better experience, while using our Service, we may require you to provide us with certain personally identifiable information, including but not limited to Email, Full Name, Country, Age. The information that we request will be retained by us and used as described in this privacy policy. With our user-friendly platform and comprehensive job listings, finding the perfect remote gig has never been easier. And the best part? All payouts are made in money, so you can get paid quickly and securely. Start making money today and join the growing community of professionals working from home with Work Up Job.
                </p>
            </div>

            <!-- Right Side: Form Card -->
            <div class="flex justify-center md:justify-end">
                <div class="register-card w-full max-w-md shadow-2xl">
                    <div class="card-header">
                        Sign up with Your Real credentials
                    </div>
                    
                    <div class="p-8">
                        <form method="POST" action="{{ route('register') }}">
                            @csrf

                            <!-- Real Name -->
                            <div class="mb-5">
                                <label class="block text-gray-600 text-[13px] mb-2 font-semibold">Real name (for internal verific. only)</label>
                                <input type="text" name="name" :value="old('name')" required autofocus 
                                    class="w-full form-input p-3 focus:outline-none focus:ring-2 focus:ring-green-400 placeholder-gray-300"
                                    placeholder="Name">
                                <x-input-error :messages="$errors->get('name')" class="mt-2" />
                            </div>

                            <!-- Email Address -->
                            <div class="mb-5">
                                <label class="block text-gray-600 text-[13px] mb-2 font-semibold">Email Address</label>
                                <input type="email" name="email" :value="old('email')" required 
                                    class="w-full form-input p-3 focus:outline-none focus:ring-2 focus:ring-green-400 placeholder-gray-300"
                                    placeholder="Email Address">
                                <x-input-error :messages="$errors->get('email')" class="mt-2" />
                            </div>

                            <!-- Password -->
                            <div class="mb-5">
                                <label class="block text-gray-600 text-[13px] mb-2 font-semibold">Password</label>
                                <input type="password" name="password" required 
                                    class="w-full form-input p-3 focus:outline-none focus:ring-2 focus:ring-green-400 placeholder-gray-300"
                                    placeholder="Password">
                                <x-input-error :messages="$errors->get('password')" class="mt-2" />
                            </div>

                            <!-- Confirm Password (লারাভেলের জন্য প্রয়োজন) -->
                            <div class="mb-5">
                                <label class="block text-gray-600 text-[13px] mb-2 font-semibold">Confirm Password</label>
                                <input type="password" name="password_confirmation" required 
                                    class="w-full form-input p-3 focus:outline-none focus:ring-2 focus:ring-green-400 placeholder-gray-300"
                                    placeholder="Confirm Password">
                            </div>

                            <!-- CAPTCHA Placeholder -->
                            <div class="mb-5">
                                <div class="captcha-box">
                                    <div class="flex items-center space-x-3">
                                        <input type="checkbox" class="w-6 h-6 border-gray-300 rounded">
                                        <span class="text-sm font-medium text-gray-600">I'm not a robot</span>
                                    </div>
                                    <img src="https://www.gstatic.com/recaptcha/api2/logo_48.png" class="w-8" alt="recaptcha">
                                </div>
                            </div>

                            <!-- Terms and Conditions -->
                            <div class="flex items-start mb-6">
                                <input type="checkbox" name="terms" id="terms" required class="mt-1 rounded border-gray-300 text-green-600 shadow-sm">
                                <label for="terms" class="ml-2 text-[12px] text-gray-600 font-medium leading-tight">
                                    I agree to workupjobs <a href="#" class="text-blue-500">Terms of Service</a> and <a href="#" class="text-blue-500">Privacy Policy.</a>
                                </label>
                            </div>

                            <!-- Action Button -->
                            <div class="flex justify-end mb-6">
                                <button type="submit" class="bg-[#22af61] hover:bg-[#1d9653] text-white font-bold py-3 px-10 rounded-lg shadow-lg transition">
                                    Create Account
                                </button>
                            </div>

                            <!-- Footer Link -->
                            <div class="text-[13px] font-bold text-gray-600 pt-4 border-t border-gray-300">
                                Already have an account? <a href="{{ route('login') }}" class="text-blue-900 underline">Log in</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    @include('inc.footer')

</body>
</html>
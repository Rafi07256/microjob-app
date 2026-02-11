<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Work Up Job</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Montserrat', sans-serif; }
        .outlined-text {
            font-size: 100px;
            font-weight: 800;
            color: transparent;
            -webkit-text-stroke: 1px #cbd5e1;
            line-height: 1;
        }
        .support-card {
            background: linear-gradient(135deg, #3b82f6 0%, #60a5fa 100%);
            border-radius: 30px;
            box-shadow: 0 20px 50px rgba(59, 130, 246, 0.2);
        }
        .cta-yellow { color: #FFB800; font-weight: bold; }
    </style>
</head>
<body class="bg-white">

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
            <!-- Hamburger Menu Icon -->
            <div class="bg-blue-950 p-2 rounded cursor-pointer" onclick="toggleMenu()">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
            </div>
        </nav>
    </header>

    <!-- Header Section -->
    <section class="max-w-7xl mx-auto px-6 pt-16 pb-10">
        <h3 class="text-3xl font-bold text-[#1e2d4d] mb-2">Reach Out Anytime</h3>
        <h1 class="outlined-text uppercase">Contact Us</h1>
    </section>

    <!-- Main Mail Support Card -->
    <section class="max-w-7xl mx-auto px-6 mb-20">
        <div class="support-card relative overflow-hidden py-24 text-center">
            <!-- Background Decorative Circles -->
            <div class="absolute -left-10 -top-10 w-40 h-40 border-[20px] border-white/10 rounded-full"></div>
            <div class="absolute -right-20 -bottom-20 w-80 h-80 border-[40px] border-white/10 rounded-full"></div>

            <div class="relative z-10">
                <h2 class="text-white text-4xl font-extrabold mb-4">Mail Support (24/7)</h2>
                <p class="text-white text-lg font-medium mb-10">support@workupjob.com</p>
                <a href="{{ route('login') }}" class="cta-yellow hover:underline text-sm uppercase">
                    * Log in for Live Chat
                </a>
            </div>
        </div>
    </section>

    <!-- Social Support Card & Footer Section -->
    <div class="mt-20">
        <!-- Overlapping Social Card -->
        <div class="max-w-7xl mx-auto px-6 relative z-20 -mb-28">
            <div class="md:w-[450px] support-card p-10 shadow-2xl overflow-hidden relative">
                 <!-- Decorative circle -->
                <div class="absolute -right-10 -bottom-10 w-32 h-32 bg-white/10 rounded-full"></div>
                
                <div class="relative z-10">
                    <h4 class="text-white text-xl font-bold mb-6">Social Support</h4>
                    <div class="space-y-4">
                        <a href="#" class="block cta-yellow hover:underline">YouTube</a>
                        <a href="#" class="block cta-yellow hover:underline">Join Telegram</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Dark Footer -->
        <footer class="bg-[#1A2D4C] pt-40 pb-10 text-white">
            <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row justify-between items-center">
                <div class="mb-6 md:mb-0">
                    <!-- Footer Logo or Text can go here -->
                </div>

                <div class="text-center md:text-right">
                    <h4 class="font-bold mb-4">Follow us on</h4>
                    <div class="flex justify-center md:justify-end space-x-4">
                        <div class="w-10 h-10 border border-white/20 rounded flex items-center justify-center hover:bg-white/10 cursor-pointer">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z"></path></svg>
                        </div>
                        <div class="w-10 h-10 border border-white/20 rounded flex items-center justify-center hover:bg-white/10 cursor-pointer">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3V2z"></path></svg>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    <!-- Include Menu Component -->
    @include('inc.menu')

</body>
</html>
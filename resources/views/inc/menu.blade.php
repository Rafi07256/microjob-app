<!-- Full Screen Overlay Menu with Blur Effect -->
<div id="sideMenu" class="fixed inset-0 bg-[#111c30]/90 backdrop-blur-xl z-[100] opacity-0 pointer-events-none transition-all duration-500 ease-in-out">
    
    <!-- Top Header inside Menu -->
    <div class="flex justify-between items-center p-10 transform translate-y-[-20px] transition-all duration-700 opacity-0 menu-content">
        <!-- Logo Icon -->
        <div class="w-10 h-10 border-2 border-white rounded-full flex items-center justify-center">
            <span class="text-white font-bold text-xl italic">W</span>
        </div>
        
        <!-- Close Button (X) -->
        <button onclick="toggleMenu()" class="text-white hover:rotate-90 transition-transform duration-300">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
    </div>

    <!-- Menu Links -->
    <div class="flex flex-col justify-center h-full px-10 md:px-32 space-y-4 -mt-20">
        @php
            $links = [
                ['name' => 'Home', 'url' => url('/')],
                ['name' => 'Referral <br> Program', 'url' => '#'],
                ['name' => 'Live Support', 'url' => '#'],
                ['name' => 'Register', 'url' => route('register')],
                ['name' => 'Login', 'url' => route('login')],
                ['name' => 'Reset <br> Password', 'url' => route('password.request')],
            ];
        @endphp

        @foreach($links as $index => $link)
            <div class="overflow-hidden">
                <a href="{!! $link['url'] !!}" 
                   class="menu-link block text-white text-5xl md:text-7xl font-extrabold hover:text-green-400 transition-colors duration-300 transform translate-y-[100%] opacity-0"
                   style="transition-delay: {{ ($index + 1) * 80 }}ms">
                    {!! $link['name'] !!}
                </a>
            </div>
        @endforeach
        
        <!-- Bottom Copyright -->
        <div class="pt-10 opacity-0 transform translate-y-10 transition-all duration-700 delay-500 menu-footer">
            <p class="text-gray-400 text-xs font-bold uppercase tracking-widest">© 2025 WORK HUB</p>
        </div>
    </div>
</div>

<style>
    /* যখন মেনু একটিভ হবে */
    #sideMenu.active {
        opacity: 1;
        pointer-events: auto;
    }

    #sideMenu.active .menu-content {
        transform: translateY(0);
        opacity: 1;
    }

    #sideMenu.active .menu-link {
        transform: translateY(0);
        opacity: 1;
        /* স্লাইড আপ অ্যানিমেশন */
        transition: all 0.7s cubic-bezier(0.16, 1, 0.3, 1);
    }

    #sideMenu.active .menu-footer {
        transform: translateY(0);
        opacity: 1;
    }

    /* মেনু লিংকে হোভার করলে হালকা গ্লো ইফেক্ট */
    .menu-link:hover {
        text-shadow: 0 0 20px rgba(74, 222, 128, 0.5);
        padding-left: 10px;
    }
    .menu-link {
        transition: all 0.3s ease;
    }
</style>

<script>
    function toggleMenu() {
        const menu = document.getElementById('sideMenu');
        menu.classList.toggle('active');
        
        if (menu.classList.contains('active')) {
            document.body.style.overflow = 'hidden'; // পেছনের পেজ স্ক্রল হবে না
        } else {
            document.body.style.overflow = 'auto';
        }
    }
</script>
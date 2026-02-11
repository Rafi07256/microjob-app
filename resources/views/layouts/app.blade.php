<!DOCTYPE html>
<html lang="en" x-data="{ 
    darkMode: localStorage.getItem('dark') === 'true', 
    mobileSidebar: false, 
    myWorkOpen: false, 
    transactionOpen: false,
    userMenu: false,
    notifyMenu: false
}" :class="{ 'dark': darkMode }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Work Up Job - Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        [x-cloak] { display: none !important; }
        body { font-family: 'Montserrat', sans-serif; }
        .sidebar-item { transition: 0.2s; color: #64748b; font-weight: 500; font-size: 13px; border-left: 3px solid transparent; }
        .sidebar-item:hover, .active-nav { color: #ef4444; background: #f8fafc; border-left: 3px solid #ef4444; }
        .active-find-jobs { background-color: #2563eb; color: white !important; border-radius: 4px; border-left: none !important; }
        .dark .bg-white { background-color: #1e293b; color: white; border-color: #334155; }
        .dark body { background-color: #0f172a; }
    </style>
</head>
<body class="bg-slate-100 min-h-screen relative overflow-x-hidden">

    <!-- নীল ব্যাকগ্রাউন্ড (সবার পিছনে) -->
    <div class="absolute top-0 left-0 w-full h-[220px] bg-[#3b82f6] z-0 shadow-inner"></div>

    <div class="flex relative z-10">
        <!-- মোবাইল ওভারলে -->
        <div x-show="mobileSidebar" x-cloak @click="mobileSidebar = false" class="fixed inset-0 bg-black/50 z-[55] md:hidden"></div>

        <!-- সাইডবার (পূর্ণাঙ্গ মেনুসহ) -->
        <aside :class="mobileSidebar ? 'translate-x-0' : '-translate-x-full'" 
               class="w-[240px] bg-white shadow-md h-screen fixed md:sticky top-0 left-0 z-[60] overflow-y-auto border-r transition-transform duration-300 md:translate-x-0">
            
            <div class="p-4 flex items-center justify-between border-b dark:border-slate-700">
                <div class="flex items-center space-x-2">
                    <div class="w-8 h-8 border-2 border-green-500 rounded-full flex items-center justify-center font-bold text-green-500 italic text-sm">W</div>
                    <span class="text-[#1e293b] dark:text-white font-extrabold text-[15px] uppercase tracking-tighter">Work Hub</span>
                </div>
                <button @click="mobileSidebar = false" class="md:hidden text-gray-500 text-xl">✕</button>
            </div>
            
            <nav class="mt-4 px-2 space-y-1">
                <a href="{{ route('dashboard') }}" class="sidebar-item active-find-jobs flex items-center px-4 py-2.5"> <span class="mr-3">🔍</span> Find Jobs </a>
                <a href="#" class="sidebar-item flex items-center px-4 py-2.5"> <span class="mr-3 text-orange-500">★</span> Premium </a>
                <a href="{{ route('job.create') }}" class="sidebar-item flex items-center px-4 py-2.5"> <span class="mr-3">⊕</span> Post New Job </a>
                
                <!-- My Work -->
                <div>
                    <button @click="myWorkOpen = !myWorkOpen" class="w-full sidebar-item flex items-center justify-between px-4 py-2.5 focus:outline-none">
                        <span class="flex items-center"><span class="mr-3">📑</span> My Work</span>
                        <span class="text-[10px]" :class="myWorkOpen ? 'rotate-180' : ''">▼</span>
                    </button>
                    <div x-show="myWorkOpen" x-cloak class="bg-gray-50 dark:bg-slate-800/50 py-1 space-y-1">
                        <a href="{{ route('user.tasks') }}" class="block pl-12 py-2 text-[12px] text-gray-500 hover:text-red-500">My Task</a>
                        <a href="#" class="block pl-12 py-2 text-[12px] text-gray-500 hover:text-red-500">Accepted Task</a>
                    </div>
                </div>

                <a href="{{ route('user.my-jobs') }}" class="sidebar-item flex items-center px-4 py-2.5 hover:text-red-500 transition {{ request()->routeIs('user.my-jobs') ? 'active-nav' : '' }}">
    <span class="mr-3">💼</span> My Jobs
</a>
                <a href="{{ route('notifications.index') }}" class="sidebar-item flex items-center px-4 py-2.5 hover:text-red-500 transition {{ request()->routeIs('notifications.index') ? 'active-nav' : '' }}">
    <span class="mr-3">🔔</span> Notifications
</a>
                <a href="{{ route('deposit.index') }}" class="sidebar-item flex items-center px-4 py-2.5"> <span class="mr-3">💳</span> Deposit </a>
                <a href="{{ route('referral.share') }}" class="sidebar-item flex items-center px-4 py-2.5 hover:text-red-500 transition {{ request()->routeIs('referral.share') ? 'active-nav' : '' }}">
    <span class="mr-3">👥</span> Share & Earn
</a>

                <!-- Transactions History -->
                <div>
                    <button @click="transactionOpen = !transactionOpen" class="w-full sidebar-item flex items-center justify-between px-4 py-2.5 focus:outline-none">
                        <span class="flex items-center"><span class="mr-3">💰</span> Transactions History</span>
                        <span class="text-[10px]" :class="transactionOpen ? 'rotate-180' : ''">▼</span>
                    </button>
                    <div x-show="transactionOpen" x-cloak class="bg-gray-50 dark:bg-slate-800/50 py-1 space-y-1">
                        <a href="{{ route('deposit.history') }}" class="block pl-12 py-2 text-[12px] text-gray-500 hover:text-red-500 transition {{ request()->routeIs('deposit.history') ? 'text-red-500' : '' }}">
    Deposit History
</a>
                        <a href="{{ route('withdraw.history') }}" class="block pl-12 py-2 text-[12px] text-gray-500 hover:text-red-500 transition {{ request()->routeIs('withdraw.history') ? 'text-red-500' : '' }}">
    Withdraw History
</a>
                    </div>
                </div>

                <a href="#" class="sidebar-item flex items-center px-4 py-2.5"> <span class="mr-3">🎫</span> Ticket </a>
                <a href="{{ route('play.index') }}" class="sidebar-item flex items-center px-4 py-2.5"> <span class="mr-3">🎮</span> Play & Earn </a>
            </nav>
        </aside>

        <!-- মূল কন্টেন্ট -->
        <main class="flex-1 relative min-h-screen">
            
            <!-- টপ হেডার -->
            <header class="h-[70px] md:h-[80px] px-4 md:px-8 flex items-center justify-between text-white relative z-[100]">
                
                <button @click="mobileSidebar = true" class="md:hidden p-2 bg-white/20 rounded shadow-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
                </button>

                <div class="flex items-center space-x-2 md:space-x-3 ml-auto">
                    <!-- ব্যালেন্স বক্স (মোবাইলে কিছুটা ছোট করা হয়েছে) -->
                    <div class="bg-[#000033] px-3 md:px-5 py-1.5 rounded text-[10px] md:text-[12px] font-bold border border-white/10 shadow-sm">Earning: {{ number_format(Auth::user()->earnings ?? 0, 3) }}</div>
                    <div class="bg-[#008000] px-3 md:px-5 py-1.5 rounded text-[10px] md:text-[12px] font-bold border border-white/10 shadow-sm">Deposit: {{ number_format(Auth::user()->deposit ?? 0, 3) }}</div>
                    
                    <!-- নোটিফিকেশন পপআপ -->
                    <div class="relative">
                        <button @click="notifyMenu = !notifyMenu" @click.away="notifyMenu = false" class="text-xl px-2 pt-1">🔔</button>
                        <div x-show="notifyMenu" x-cloak class="absolute right-0 mt-3 w-72 bg-white rounded shadow-2xl text-gray-800 z-[9999] border">
                            <div class="p-4 text-xs text-gray-400">You have <span class="text-blue-600 font-bold">0</span> new notifications.</div>
                            <div class="border-t p-2 text-center"><a href="#" class="text-blue-500 font-bold text-[10px] uppercase hover:underline">Read All</a></div>
                        </div>
                    </div>

                    <div class="hidden sm:inline text-[12px] font-bold pt-0.5">ID: {{ Auth::user()->id }}</div>
                    
                    <!-- প্রোফাইল ড্রপডাউন (১ম ছবির মতো হুবহু ক্লোন) -->
                    <div class="relative flex items-center space-x-2 cursor-pointer" @click="userMenu = !userMenu">
                        <div class="w-8 h-8 md:w-9 md:h-9 border-2 border-green-400 rounded-full overflow-hidden bg-white">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=random" alt="User">
                        </div>
                        <span class="hidden sm:inline text-[11px] md:text-[12px] font-bold">{{ Auth::user()->name }} ▾</span>
                        
                        <!-- প্রোফাইল মেনু আইটেমগুলো -->
                        <div x-show="userMenu" x-cloak @click.away="userMenu = false" class="absolute right-0 top-full mt-2 w-56 bg-white rounded shadow-2xl py-2 z-[9999] border border-gray-100 text-gray-700">
                            <div class="px-5 py-2 text-[10px] font-bold text-gray-400 border-b mb-1 uppercase tracking-tight">Hello, {{ Auth::user()->name }}</div>
                            <a href="{{ route('profile.summary') }}" class="flex items-center px-5 py-2.5 hover:bg-gray-50 text-[13px]"> <span class="mr-3">👤</span> My profile</a>
                            <a href="{{ route('user.top-workers') }}" class="flex items-center px-5 py-2.5 hover:bg-gray-50 text-[13px] text-green-600"> <span class="mr-3">📊</span> Top Worker</a>
                            <a href="{{ route('user.top-posters') }}" class="flex items-center px-5 py-2.5 hover:bg-gray-50 text-[13px]"> <span class="mr-3">📉</span> Top Job Poster</a>
                            <a href="{{ route('user.top-refer') }}" class="flex items-center px-5 py-2.5 hover:bg-gray-50 text-[13px]"> <span class="mr-3">🔗</span> Top Refer</a>
                            <a href="{{ route('user.top-best') }}" class="flex items-center px-5 py-2.5 hover:bg-gray-50 text-[13px]"> <span class="mr-3">👥</span> Top Users</a>
                            <a href="{{ route('wallet.index') }}" class="flex items-center px-5 py-2.5 hover:bg-gray-50 text-[13px] border-b pb-3"> <span class="mr-3">👛</span> Wallet</a>
                            <a href="#" class="flex items-center px-5 py-2.5 hover:bg-gray-50 text-[13px]"> <span class="mr-3">✈</span> Join Telegram</a>
                            <a href="#" class="flex items-center px-5 py-2.5 hover:bg-gray-50 text-[13px] border-b pb-2"> <span class="mr-3">🎧</span> Live Support</a>
                            
                            <button @click="darkMode = !darkMode; localStorage.setItem('dark', darkMode)" class="w-full flex items-center px-5 py-2.5 hover:bg-gray-50 text-[13px]">
                                <span class="mr-3">🌙</span> Dark Mode
                            </button>

                            <form action="{{ route('logout') }}" method="POST"> @csrf
                                <button class="w-full text-left px-5 py-2.5 hover:bg-gray-50 text-red-500 font-bold flex items-center text-[13px]"> <span class="mr-3">🏃</span> Logout</button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <!-- মেইন জব লিস্ট বা কন্টেন্ট -->
            <div class="px-4 md:px-8 mt-2 md:mt-4 relative z-10">
                @yield('content')
            </div>
        </main>
    </div>

</body>
</html>
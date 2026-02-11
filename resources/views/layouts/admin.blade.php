<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel - Master Control</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f8fafc; }
        .admin-sidebar { background: #0f172a; color: #94a3b8; }
        .nav-link:hover { background: #1e293b; color: #fff; }
        .active-nav { background: #3b82f6; color: #fff; }
    </style>
</head>
<body class="flex">
    <!-- Sidebar -->
    <aside class="w-64 h-screen sticky top-0 admin-sidebar p-6 shadow-2xl">
        <div class="mb-10 flex items-center space-x-2">
            <div class="w-8 h-8 bg-blue-500 rounded-lg"></div>
            <span class="text-white font-bold text-xl">AdminPro</span>
        </div>
        <nav class="space-y-2">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center p-3 rounded-lg nav-link active-nav">📊 Dashboard</a>
            <a href="{{ route('admin.users.index') }}" class="flex items-center p-3 rounded-lg nav-link">👥 Manage Users</a>
            <a href="{{ route('admin.jobs.pending') }}" 
   class="flex items-center space-x-3 p-3 rounded-lg nav-link {{ request()->routeIs('admin.jobs.pending') ? 'active-nav' : '' }}">
    <span>💼</span> 
    <span class="font-semibold">Job Approval</span>
    <!-- পেন্ডিং জবের সংখ্যা দেখানোর জন্য একটি ছোট ব্যাজ (Optional) -->
    @php $pendingCount = \App\Models\Job::where('status', 'pending')->count(); @endphp
    @if($pendingCount > 0)
        <span class="bg-red-500 text-white text-[10px] px-2 py-0.5 rounded-full ml-auto">{{ $pendingCount }}</span>
    @endif
</a>
            <a href="{{ route('admin.jobs.index') }}" 
   class="flex items-center space-x-3 p-3 rounded-lg nav-link {{ request()->routeIs('admin.jobs.index') ? 'active-nav' : '' }}">
    <span>💼</span> 
    <span class="font-semibold">All Jobs</span>
</a>
            <a href="{{ route('admin.categories.index') }}" 
   class="flex items-center space-x-3 p-3 rounded-lg nav-link {{ request()->routeIs('admin.categories.index') ? 'active-nav' : '' }}">
    <span>📂</span> 
    <span class="font-semibold">Manage Categories</span>
</a>
            <a href="{{ route('admin.deposits.pending') }}" 
   class="flex items-center space-x-3 p-3 rounded-lg nav-link {{ request()->routeIs('admin.deposits.pending') ? 'active-nav' : '' }}">
    <span>💳</span> 
    <span class="font-semibold">Approve Deposit</span>
    <!-- পেন্ডিং ডিপোজিট সংখ্যা দেখানোর ব্যাজ -->
    @php $depCount = \App\Models\Deposit::where('status', 'pending')->count(); @endphp
    @if($depCount > 0)
        <span class="bg-orange-500 text-white text-[10px] px-2 py-0.5 rounded-full ml-auto">{{ $depCount }}</span>
    @endif
</a>
            <a href="{{ route('admin.withdrawals.pending') }}" class="nav-link flex items-center p-3 rounded-lg">
    <span>💳</span> <span class="ml-3">Approve Withdrawals</span>
</a>
            <a href="{{ route('admin.settings.index') }}" class="flex items-center p-3 rounded-lg nav-link border-t border-gray-700 pt-5">⚙️ Site Settings</a>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-10">
        <header class="flex justify-between items-center mb-10">
            <h1 class="text-2xl font-bold text-slate-800">System Overview</h1>
            <div class="flex items-center space-x-4">
                <span class="text-sm font-medium text-slate-500">{{ auth()->user()->name }} (Admin)</span>
                <img src="https://ui-avatars.com/api/?name=Admin" class="w-10 h-10 rounded-full border-2 border-blue-500">
            </div>
        </header>

        @yield('admin_content')
    </main>
</body>
</html>
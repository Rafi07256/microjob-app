@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8 space-y-6">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        
        <!-- বাম পাশের অংশ (Tables + Charts + History) -->
        <div class="lg:col-span-8 space-y-6">
            
            <!-- OVERVIEW: Total Working -->
            <div class="bg-white rounded-md shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-6 py-3 bg-white border-b border-gray-100">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">OVERVIEW</p>
                    <h3 class="font-bold text-slate-800 text-sm">Total Working</h3>
                </div>
                <div class="divide-y divide-gray-100 text-[13px] font-medium text-slate-600">
                    <div class="flex justify-between py-3 px-6"><span>Task Attend</span> <span class="text-blue-600 font-bold">{{ $workingStats['task_attend'] }}</span></div>
                    <div class="flex justify-between py-3 px-6">
                        <div>Satisfied <p class="text-[9px] text-gray-400 italic font-normal">Approved in task</p></div>
                        <span class="text-green-600 font-bold">{{ $workingStats['satisfied'] }}</span>
                    </div>
                    <div class="flex justify-between py-3 px-6">
                        <div>Not Satisfied <p class="text-[9px] text-gray-400 italic font-normal">Rejected in task prove</p></div>
                        <span class="text-red-500 font-bold">{{ $workingStats['not_satisfied'] }}</span>
                    </div>
                    <div class="flex justify-between py-3 px-6">
                        <div>Pending <p class="text-[9px] text-gray-400 italic font-normal">In review for rating</p></div>
                        <span class="text-cyan-500 font-bold">{{ $workingStats['pending'] }}</span>
                    </div>
                    <div class="flex justify-between py-3 px-6"><span>Payment Received</span> <span class="text-orange-400 font-bold">${{ number_format($workingStats['payment_received'], 3) }}</span></div>
                    <div class="flex justify-between py-3 px-6"><span>Last Task</span> <span class="text-cyan-600 font-bold">{{ $workingStats['last_task'] }}</span></div>
                </div>
            </div>

            <!-- OVERVIEW: Total Job -->
            <div class="bg-white rounded-md shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-6 py-3 bg-white border-b border-gray-100">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">OVERVIEW</p>
                    <h3 class="font-bold text-slate-800 text-sm">Total Job</h3>
                </div>
                <div class="divide-y divide-gray-100 text-[13px] font-medium text-slate-600">
                    <div class="flex justify-between py-3 px-6"><span>Valid Jobs Posted</span> <span class="text-green-600 font-bold">{{ $jobStats['valid_jobs'] }}</span></div>
                    <div class="flex justify-between py-3 px-6"><span>Total Deposit</span> <span class="text-green-600 font-bold">${{ number_format($jobStats['total_deposit'], 3) }}</span></div>
                    <div class="flex justify-between py-3 px-6"><span>Paid</span> <span class="text-orange-400 font-bold">${{ number_format($jobStats['paid'], 3) }}</span></div>
                    <div class="flex justify-between py-3 px-6"><span>Job Over</span> <span class="text-red-500 font-bold">{{ $jobStats['job_over'] }}</span></div>
                </div>
            </div>

            <!-- Charts (Doughnut) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white p-8 rounded-md border border-gray-200 shadow-sm text-center">
                    <h4 class="font-bold text-gray-400 text-[11px] uppercase mb-6 tracking-widest">Working Status</h4>
                    <div class="w-48 h-48 mx-auto relative">
                        <canvas id="workingChart"></canvas>
                    </div>
                    <div class="flex justify-center space-x-4 mt-4 text-[10px] font-bold uppercase">
                        <span class="text-cyan-500">● Satisfied</span>
                        <span class="text-pink-500">● Unsatisfied</span>
                        <span class="text-orange-400">● Pending</span>
                    </div>
                </div>
                <div class="bg-white p-8 rounded-md border border-gray-200 shadow-sm text-center">
                    <h4 class="font-bold text-gray-400 text-[11px] uppercase mb-6 tracking-widest">Job Status</h4>
                    <div class="w-48 h-48 mx-auto">
                        <canvas id="jobChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- LOGIN HISTORY -->
            <div class="bg-white p-8 rounded-md border border-gray-200 shadow-sm">
                <p class="text-[10px] font-bold text-gray-400 uppercase border-b pb-2 mb-6 tracking-widest">LOGIN HISTORY</p>
                <h4 class="text-slate-800 font-bold text-sm mb-6">Current IP: {{ request()->ip() }}</h4>
                <div class="space-y-4">
                    @foreach($loginHistories as $log)
                    <div class="text-[12px] text-gray-500 font-medium border-l-4 border-slate-100 pl-4">
                        IP: {{ $log->ip_address }} at {{ $log->created_at->format('Y-m-d H:i:s') }}
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- ডান পাশের অংশ (Profile Card + Health) -->
        <div class="lg:col-span-4 space-y-6">
            <!-- Profile Main Card -->
            <div class="bg-white rounded-md shadow-sm border border-gray-200 p-8 text-center relative overflow-hidden">
                <!-- Top Graphics (Same as screenshot) -->
                <div class="flex justify-between items-start mb-6">
                    <div class="flex items-center space-x-1">
                        <div class="w-8 h-8 border-2 border-green-500 rounded-full flex items-center justify-center font-bold text-green-500 text-xs italic">W</div>
                    </div>
                    <div class="flex flex-col items-end">
                        <div class="bg-blue-900 w-10 h-10 rounded-sm flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20"><path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"></path></svg>
                        </div>
                    </div>
                </div>
                
                <div class="mb-4">
                    <h1 class="text-blue-900 font-black text-2xl uppercase tracking-tighter">Work Up <span class="text-green-500">Job</span></h1>
                    <p class="text-[10px] text-green-500 font-bold flex items-center justify-center mt-1">
                        <span class="mr-1 text-base">👤</span> Small Gigs. Big Results.
                    </p>
                </div>

                <div class="relative inline-block mt-4">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=0D8ABC&color=fff&size=128" class="w-24 h-24 rounded-full mx-auto border-4 border-white shadow-md">
                </div>

                <h2 class="mt-4 font-bold text-lg text-slate-800">{{ $user->name }}</h2>
                <p class="text-[10px] text-gray-400 border border-gray-200 rounded-full px-4 py-0.5 inline-block mt-1 font-bold">1 Reviews (0)</p>
                
                <div class="text-[11px] text-gray-400 mt-6 font-semibold uppercase space-y-1">
                    <p>Since {{ $user->created_at->format('d M, y') }}</p>
                    <p class="text-green-500 lowercase font-bold tracking-normal italic">I'm online</p>
                    <p class="text-slate-700 font-black mt-2">User ID: {{ $user->id }}</p>
                </div>

                <div class="mt-4 text-xs font-bold text-gray-400 flex items-center justify-center">
                    🌐 bd
                </div>
                <p class="text-[11px] text-gray-400 mt-2 font-bold uppercase tracking-widest">Default</p>
                
                <button class="mt-8 w-full bg-[#2563eb] text-white py-2.5 rounded-md font-bold text-xs uppercase shadow-sm hover:bg-blue-700 transition">Manage Profile</button>
            </div>

            <!-- Account Health Card -->
            <div class="bg-white rounded-md shadow-sm border border-gray-200 p-6">
                <p class="text-[10px] font-bold text-gray-400 uppercase mb-1 tracking-widest">ACCOUNT HEALTH</p>
                <h3 class="font-bold text-xl text-slate-800 mb-4">100%</h3>
                <div class="w-full bg-gray-100 h-2 rounded-full mb-6">
                    <div class="bg-teal-400 h-2 rounded-full" style="width: 100%"></div>
                </div>
                <div class="text-[10px] text-gray-400 space-y-3 font-medium leading-relaxed px-2">
                    <p>• If the Account Health reaches 70% then you get a warning</p>
                    <p>• If the status percent not increase within 72 Hours then again get warnings</p>
                    <p>• If the account gets total 3 warnings, then the account will be permanently banned</p>
                </div>
                <p class="text-center text-[10px] text-gray-400 mt-10 font-bold italic">You have no warnings :)</p>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js Script -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctxW = document.getElementById('workingChart');
    new Chart(ctxW, {
        type: 'doughnut',
        data: {
            labels: ['Satisfied', 'Unsatisfied', 'Pending'],
            datasets: [{
                data: [{{ $workingStats['satisfied'] }}, {{ $workingStats['not_satisfied'] }}, {{ $workingStats['pending'] }}],
                backgroundColor: ['#49c5b6', '#ff6b81', '#ffa502'],
                borderWidth: 0,
                cutout: '80%'
            }]
        },
        options: { plugins: { legend: { display: false } } }
    });

    const ctxJ = document.getElementById('jobChart');
    new Chart(ctxJ, {
        type: 'doughnut',
        data: {
            labels: ['Satisfied', 'Not Satisfied', 'Not Rated'],
            datasets: [{
                data: [1, 0, 100], // Placeholder
                backgroundColor: ['#49c5b6', '#ff6b81', '#e2e8f0'],
                borderWidth: 0,
                cutout: '80%'
            }]
        },
        options: { plugins: { legend: { display: false } } }
    });
</script>
@endsection
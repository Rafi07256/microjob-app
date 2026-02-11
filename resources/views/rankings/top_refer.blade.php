@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-6 px-4">
    
    <!-- মেইন হোয়াইট কার্ড -->
    <div class="bg-white rounded shadow-sm border border-gray-100 overflow-hidden min-h-screen pb-20">
        
        <!-- টাইটেল এবং সাবটাইটেল -->
        <div class="p-8 text-center">
            <h1 class="text-3xl font-bold text-[#10b981]">Top 20 Refer</h1>
            <p class="text-gray-400 text-sm mt-1 font-medium">Calculated by current month refer joined</p>
        </div>

        <!-- ডার্ক ব্লু স্ট্যাটিক ব্যানার -->
        <div class="max-w-6xl mx-auto px-6 mb-8">
            <div class="bg-[#000080] text-white text-center py-2.5 rounded shadow-sm font-bold text-[14px] uppercase tracking-wider">
                New Offer Coming soon !
            </div>
        </div>

        <!-- টপ রেফার টেবিল -->
        <div class="max-w-6xl mx-auto border border-gray-50 overflow-hidden px-6">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50/50 border-b border-gray-100">
                    <tr class="text-[10px] font-black text-gray-400 uppercase tracking-widest">
                        <th class="p-4 px-10">Rank</th>
                        <th class="p-4">User Name</th>
                        <th class="p-4 text-right px-10">Joined</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($topReferrers as $index => $user)
                    <tr class="text-[13px] text-gray-600 hover:bg-gray-50 transition">
                        <!-- র‍্যাঙ্ক কলাম -->
                        <td class="p-4 px-10 font-bold text-gray-400">{{ $index + 1 }}</td>
                        
                        <!-- ইউজার নেম কলাম -->
                        <td class="p-4 font-bold text-slate-700 uppercase tracking-tight">
                            {{ $user->name }}
                        </td>
                        
                        <!-- জয়েনড সংখ্যা কলাম -->
                        <td class="p-4 text-right px-10">
                            <span class="text-slate-600 font-bold">{{ $user->referrals_count }}</span>
                            <span class="text-gray-400 text-[10px] font-medium lowercase">user</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="p-10 text-center text-gray-400 uppercase text-xs font-bold">No referrals found yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>

<style>
    /* বডি ব্যাকগ্রাউন্ড এবং ফন্ট স্টাইল */
    body { background-color: #f1f5f9; }
</style>
@endsection
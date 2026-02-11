@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-6 px-4">
    
    <!-- মেইন হোয়াইট কার্ড -->
    <div class="bg-white rounded shadow-sm border border-gray-100 overflow-hidden min-h-screen pb-20">
        
        <!-- টাইটেল এবং সাবটাইটেল -->
        <div class="p-10 text-center">
            <h1 class="text-3xl font-bold text-[#10b981]">Top 50 Best User</h1>
            <p class="text-gray-400 text-sm mt-1 font-medium tracking-tight">Calculated by total withdraw approved</p>
        </div>

        <hr class="border-gray-50 mb-4">

        <!-- টপ ইউজার টেবিল -->
        <div class="max-w-6xl mx-auto border border-gray-50 overflow-hidden px-6">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50/50 border-b border-gray-100">
                    <tr class="text-[10px] font-black text-gray-400 uppercase tracking-widest">
                        <th class="p-4 px-10">Rank</th>
                        <th class="p-4">User Name</th>
                        <th class="p-4 text-right px-10">Amount</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($topUsers as $index => $user)
                    <tr class="text-[13px] text-gray-600 hover:bg-gray-50 transition">
                        <!-- র‍্যাঙ্ক কলাম -->
                        <td class="p-4 px-10 font-bold text-gray-400">{{ $index + 1 }}</td>
                        
                        <!-- ইউজার নেম কলাম -->
                        <td class="p-4 font-bold text-slate-700 tracking-tight">
                            {{ $user->name }}
                        </td>
                        
                        <!-- উইথড্রয়াল এমাউন্ট কলাম -->
                        <td class="p-4 text-right px-10">
                            <span class="text-slate-600 font-bold">
                                $ {{ number_format($user->withdrawals_sum_amount ?? 0, 2) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="p-20 text-center text-gray-400 uppercase text-xs font-bold">No data found yet.</td>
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
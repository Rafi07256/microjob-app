@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-6 px-4">
    
    <!-- মেইন কার্ড কন্টেইনার -->
    <div class="bg-white rounded shadow-sm border border-gray-100 overflow-hidden min-h-screen pb-20">
        
        <!-- টাইটেল সেকশন -->
        <div class="p-8 text-center">
            <h1 class="text-3xl font-bold text-[#10b981]">Top 15 Job Poster</h1>
            <p class="text-gray-400 text-sm mt-1 font-medium tracking-tight">Calculated by total job posted</p>
        </div>

        <!-- ডার্ক ব্লু ইনফো বার -->
        <div class="max-w-6xl mx-auto px-6 mb-8 overflow-hidden">
            <div class="bg-[#000080] text-white py-2 px-6 rounded shadow-sm font-bold text-[13px] whitespace-nowrap overflow-hidden relative">
                <div class="animate-marquee-slow">
                    Event Close . New Event coming soon . Now Follow our Telegram for New Offers!
                </div>
            </div>
        </div>

        <!-- টপ পোস্টার টেবিল -->
        <div class="max-w-6xl mx-auto border border-gray-50 overflow-hidden px-6">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50/50 border-b border-gray-100">
                    <tr class="text-[10px] font-black text-gray-400 uppercase tracking-widest">
                        <th class="p-4 px-10">Rank</th>
                        <th class="p-4">User Name</th>
                        <th class="p-4 text-right px-10">Post</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($topPosters as $index => $poster)
                    <tr class="text-[13px] text-gray-600 hover:bg-gray-50 transition">
                        <td class="p-4 px-10 font-bold text-gray-400">{{ $index + 1 }}</td>
                        <td class="p-4 font-bold text-slate-700 uppercase tracking-tight">{{ $poster->name }}</td>
                        <td class="p-4 text-right px-10">
                            <span class="text-slate-600 font-bold">{{ $poster->jobs_count }}</span>
                            <span class="text-gray-400 text-[10px] font-medium lowercase">Post</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="p-10 text-center text-gray-400">No data found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>

<style>
    body { background-color: #f1f5f9; }
    
    /* স্লো স্ক্রলিং এনিমেশন */
    .animate-marquee-slow {
        display: inline-block;
        animation: marquee 20s linear infinite;
        padding-left: 100%;
    }
    @keyframes marquee {
        0% { transform: translateX(0); }
        100% { transform: translateX(-100%); }
    }
</style>
@endsection
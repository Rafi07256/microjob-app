@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-6 px-4">
    
    <!-- ১. মেইন কার্ড কন্টেইনার -->
    <div class="bg-white rounded shadow-sm border border-gray-100 overflow-hidden min-h-screen pb-20">
        
        <!-- টাইটেল সেকশন -->
        <div class="p-8 text-center">
            <h1 class="text-3xl font-bold text-[#10b981]">Top 500 Worker</h1>
            <p class="text-gray-400 text-sm mt-1">Calculated by current month total work satisfied/approved</p>
        </div>

        <!-- ২. গ্রিন টেলিগ্রাম বার -->
        <div class="max-w-5xl mx-auto px-6 mb-8">
            <div class="bg-[#008000] text-white text-center py-2.5 rounded shadow-sm font-bold text-[14px]">
                For New Offer please join our Telegram Channel
            </div>
        </div>

        <!-- ৩. ডিজিটাল কাউন্টডাউন টাইমার (Screenshot Style) -->
        <div class="flex justify-center space-x-4 mb-12" x-data="timer()">
            <div class="text-center">
                <p class="text-[11px] font-bold text-gray-500 uppercase mb-2">Days</p>
                <div class="flex space-x-1">
                    <div class="bg-[#008000] text-white text-4xl font-black p-3 rounded shadow-inner" x-text="days[0]">0</div>
                    <div class="bg-[#008000] text-white text-4xl font-black p-3 rounded shadow-inner" x-text="days[1]">0</div>
                </div>
            </div>
            <div class="pt-8 text-4xl font-black text-gray-700">:</div>
            <div class="text-center">
                <p class="text-[11px] font-bold text-gray-500 uppercase mb-2">Hours</p>
                <div class="flex space-x-1">
                    <div class="bg-[#008000] text-white text-4xl font-black p-3 rounded shadow-inner" x-text="hours[0]">1</div>
                    <div class="bg-[#008000] text-white text-4xl font-black p-3 rounded shadow-inner" x-text="hours[1]">3</div>
                </div>
            </div>
            <div class="pt-8 text-4xl font-black text-gray-700">:</div>
            <div class="text-center">
                <p class="text-[11px] font-bold text-gray-500 uppercase mb-2">Minutes</p>
                <div class="flex space-x-1">
                    <div class="bg-[#008000] text-white text-4xl font-black p-3 rounded shadow-inner" x-text="minutes[0]">1</div>
                    <div class="bg-[#008000] text-white text-4xl font-black p-3 rounded shadow-inner" x-text="minutes[1]">4</div>
                </div>
            </div>
            <div class="pt-8 text-4xl font-black text-gray-700">:</div>
            <div class="text-center">
                <p class="text-[11px] font-bold text-gray-500 uppercase mb-2">Seconds</p>
                <div class="flex space-x-1">
                    <div class="bg-[#008000] text-white text-4xl font-black p-3 rounded shadow-inner" x-text="seconds[0]">5</div>
                    <div class="bg-[#008000] text-white text-4xl font-black p-3 rounded shadow-inner" x-text="seconds[1]">2</div>
                </div>
            </div>
        </div>

        <!-- ৪. টপ ওয়ার্কার টেবিল -->
        <div class="max-w-6xl mx-auto border border-gray-50 overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50/50 border-b border-gray-100">
                    <tr class="text-[10px] font-black text-gray-400 uppercase tracking-widest">
                        <th class="p-4 px-10">Rank</th>
                        <th class="p-4">User Name</th>
                        <th class="p-4 text-right px-10">Work</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($topWorkers as $index => $worker)
                    <tr class="text-[13px] text-gray-600 hover:bg-gray-50 transition">
                        <td class="p-4 px-10 font-bold text-gray-400">{{ $index + 1 }}</td>
                        <td class="p-4 font-bold text-slate-700 uppercase tracking-tight">{{ $worker->name }}</td>
                        <td class="p-4 text-right px-10">
                            <span class="text-[#10b981] font-bold">Satisfied {{ $worker->satisfied_count }}</span>
                            <span class="text-gray-400 text-[10px] font-medium lowercase">task</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
</div>

<!-- টাইমার স্ক্রিপ্ট -->
<script>
    function timer() {
        return {
            days: '00', hours: '00', minutes: '00', seconds: '00',
            init() {
                setInterval(() => {
                    // এটি একটি সিম্পল ডেমো টাইমার, আপনি চাইলে নির্দিষ্ট ডেট দিতে পারেন
                    let now = new Date();
                    this.days = '00';
                    this.hours = String(23 - now.getHours()).padStart(2, '0');
                    this.minutes = String(59 - now.getMinutes()).padStart(2, '0');
                    this.seconds = String(59 - now.getSeconds()).padStart(2, '0');
                }, 1000);
            }
        }
    }
</script>

<style>
    body { background-color: #f1f5f9; }
</style>
@endsection
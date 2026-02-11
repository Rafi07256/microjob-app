@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-6 px-4">
    
    <!-- মেইন নোটিফিকেশন কার্ড -->
    <div class="bg-white rounded shadow-sm border border-gray-100 overflow-hidden min-h-[300px] flex flex-col">
        
        <!-- কার্ড হেডার -->
        <div class="p-4 border-b">
            <h2 class="text-[15px] font-bold text-slate-700">Latest notifications</h2>
        </div>

        <!-- নোটিফিকেশন বডি -->
        <div class="flex-1 p-8">
            @forelse($notifications as $notify)
                <div class="p-4 border-b border-gray-50 flex justify-between items-center hover:bg-gray-50 transition">
                    <p class="text-[13px] text-gray-600 font-medium">{{ $notify->message }}</p>
                    <span class="text-[10px] text-gray-400 font-bold uppercase">{{ $notify->created_at->diffForHumans() }}</span>
                </div>
            @empty
                <!-- স্ক্রিনশটের মতো খালি অবস্থা -->
                <div class="py-10">
                    <p class="text-[14px] text-gray-400 font-medium">You Have No Notifications</p>
                </div>
            @endforelse
        </div>

        <!-- নিচে থাকা বিশেষ নোট (Screenshot style) -->
        <div class="p-6">
            <p class="text-[11px] text-gray-400 font-medium">
                Note: 60 Day older Notifications will get deleted
            </p>
        </div>
    </div>
</div>

<style>
    /* বডি ব্যাকগ্রাউন্ড ঠিক রাখা */
    body { background-color: #f1f5f9; }
</style>
@endsection
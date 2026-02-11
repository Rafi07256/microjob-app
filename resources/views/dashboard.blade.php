@extends('layouts.app')

@section('content')
<!-- Alpine.js দিয়ে ফিল্টার, মোডাল এবং সিলেকশন স্টেট হ্যান্ডেল করা হচ্ছে -->
<div x-data="{ 
    catModal: false, 
    locModal: false, 
    tempCatId: '{{ request('category') }}',
    tempLoc: '{{ request('location') }}'
}" class="relative">

    <!-- ১. জবের মেইন কন্টেইনার (WorkUpJob Style) -->
    <div class="bg-white rounded shadow-sm border border-gray-200 overflow-hidden">
        
        <!-- ফিল্টার বার (Blue Header Bar) -->
        <div class="bg-[#dcf0fb] p-3 flex justify-between items-center border-b border-gray-200">
            <div class="flex space-x-2">
                <!-- Select Category Button -->
                <button type="button" @click="catModal = true" class="bg-[#1ca2f1] text-white px-5 py-1.5 rounded text-[11px] font-bold shadow-sm hover:bg-[#1589cc] transition uppercase">
                    {{ $selectedCategoryName ?? 'Select Category' }}
                </button>

                <!-- Select Location Button -->
                <button type="button" @click="locModal = true" class="bg-[#1ca2f1] text-white px-5 py-1.5 rounded text-[11px] font-bold shadow-sm hover:bg-[#1589cc] transition uppercase">
                    {{ $selectedLocationName ?? 'Select Location' }}
                </button>
            </div>

            <!-- Sorting Dropdown -->
            <div class="text-[11px] font-bold text-[#1a5a2d] cursor-pointer">
                <a href="{{ route('dashboard', ['sort' => request('sort') == 'highest' ? 'recent' : 'highest']) }}" class="flex items-center">
                    {{ request('sort') == 'highest' ? 'Highest Paying' : 'Recent Job' }} <span class="ml-1 text-[10px]">▼</span>
                </a>
            </div>
        </div>

        <!-- ২. জব লিস্ট (Job Table List) -->
        <div class="divide-y divide-gray-100">
            @forelse($jobs as $job)
                <!-- প্রতিটি জব একটি আলাদা ডিভ। ওভারল্যাপিং এড়াতে এখানে সরাসরি লিঙ্ক না দিয়ে জাভাস্ক্রিপ্ট ক্লিক ব্যবহার করা হয়েছে -->
                <div class="p-4 flex items-center justify-between hover:bg-gray-50 transition border-b border-gray-50 cursor-pointer" 
                     onclick="window.location='{{ route('job.show', $job->id) }}'">
                    
                    <!-- Left: Thumbnail & Title -->
                    <div class="flex items-center space-x-4 w-full md:w-2/5">
                        @if($job->thumbnail)
                            <img src="{{ asset('storage/' . $job->thumbnail) }}" class="w-12 h-10 rounded shadow-sm object-cover border border-gray-100">
                        @else
                            <div class="w-12 h-10 bg-blue-100 flex items-center justify-center rounded text-blue-500 font-bold text-[10px] border border-blue-200 uppercase tracking-tighter">Job</div>
                        @endif
                        
                        <div>
                            <h4 class="font-bold text-[13px] text-gray-800 uppercase leading-tight tracking-tight">
                                {{ $job->title }}
                                <span class="ml-1 bg-[#d1fae5] text-[#10b981] text-[8px] px-1.5 py-0.5 rounded-sm font-black uppercase">TOP JOB</span>
                            </h4>
                        </div>
                    </div>

                    <!-- Center: Progress Bar (Dynamic) -->
                    <div class="hidden md:flex flex-1 px-10 flex-col">
                        <div class="flex justify-between text-[9px] font-bold text-gray-400 mb-1">
                            <span>{{ $job->submissions_count ?? 0 }} OF {{ $job->worker_limit }}</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-[3px]">
                            @php 
                                $percent = ($job->worker_limit > 0) ? ($job->submissions_count / $job->worker_limit) * 100 : 0;
                            @endphp
                            <div class="bg-[#10b981] h-[3px] rounded-full shadow-sm" style="width: {{ $percent }}%"></div>
                        </div>
                    </div>

                    <!-- Right: Reward Amount -->
                    <div class="w-[120px] text-right">
                        <span class="text-[#10b981] font-bold text-[20px] tracking-tighter">{{ number_format($job->reward, 3) }}</span>
                        <span class="text-[#3b82f6] font-bold text-[13px] ml-0.5 uppercase">S</span>
                    </div>
                </div> <!-- প্রতিটি জব এখানে শেষ (Div Closed) -->
            @empty
                <div class="p-20 text-center text-gray-400 font-bold uppercase text-xs">
                    No active jobs found. <a href="{{ route('dashboard') }}" class="text-blue-500 underline ml-2">Clear Filter</a>
                </div>
            @endforelse
        </div>
    </div>

    <!-- ৩. ক্যাটাগরি পপআপ মোডাল (Highlight selection) -->
    <div x-show="catModal" x-cloak class="fixed inset-0 z-[2000] flex items-center justify-center bg-black/50 backdrop-blur-[1px] p-4">
        <div @click.away="catModal = false" class="bg-white rounded-lg shadow-2xl w-full max-w-2xl overflow-hidden animate-fade-in">
            <!-- Modal Header -->
            <div class="p-4 border-b flex justify-between items-center text-gray-400 bg-gray-50 font-bold uppercase tracking-widest text-[12px]">
                <span>Select Category</span>
                <button @click="catModal = false" class="text-2xl hover:text-black">&times;</button>
            </div>
            
            <!-- Modal Body (Highlight logic added) -->
            <div class="p-8 grid grid-cols-2 md:grid-cols-4 gap-2.5 max-h-[450px] overflow-y-auto">
                @foreach($categories as $cat)
                    <button type="button" 
                        @click="tempCatId = '{{ $cat->id }}'"
                        :class="tempCatId == '{{ $cat->id }}' ? 'bg-[#1ca2f1] text-white border-[#1ca2f1]' : 'bg-white text-gray-500 border-gray-200'"
                        class="border p-2 rounded text-[11px] text-center font-bold transition uppercase">
                        {{ $cat->name }}
                    </button>
                @endforeach
            </div>

            <!-- Modal Footer -->
            <div class="p-3 bg-gray-50 border-t flex justify-end space-x-2">
                <a href="{{ route('dashboard') }}" class="bg-[#1c2d44] text-white px-8 py-2 rounded text-[11px] font-bold uppercase">Clear</a>
                <button type="button" 
                    @click="window.location.href = '{{ route('dashboard') }}?category=' + tempCatId" 
                    class="bg-[#1ca2f1] text-white px-10 py-2 rounded text-[12px] font-bold uppercase shadow-sm active:scale-95 transition">
                    Apply
                </button>
            </div>
        </div>
    </div>

    <!-- ৪. লোকেশন পপআপ মোডাল -->
    <div x-show="locModal" x-cloak class="fixed inset-0 z-[2000] flex items-center justify-center bg-black/50 backdrop-blur-[1px] p-4">
        <div @click.away="locModal = false" class="bg-white rounded-lg shadow-2xl w-full max-w-lg overflow-hidden animate-fade-in">
            <div class="p-4 border-b flex justify-between items-center text-gray-400 bg-gray-50 font-bold uppercase tracking-widest text-[12px]">
                <span>Select Location</span>
                <button @click="locModal = false" class="text-2xl hover:text-black">&times;</button>
            </div>
            <div class="p-8 flex flex-wrap gap-3">
                @php $locs = ['International', 'Asia', 'USA & Western', 'Africa', 'Europe West', 'Muslim Countries', 'Latin America']; @endphp
                @foreach($locs as $loc)
                    <button type="button"
                        @click="tempLoc = '{{ $loc }}'"
                        :class="tempLoc == '{{ $loc }}' ? 'bg-[#1ca2f1] text-white border-[#1ca2f1]' : 'bg-white text-gray-500 border-gray-200'"
                        class="border px-5 py-2 rounded text-[12px] font-bold transition uppercase">
                        {{ $loc }}
                    </button>
                @endforeach
            </div>
            <div class="p-3 bg-gray-50 border-t flex justify-end space-x-2">
                <a href="{{ route('dashboard') }}" class="bg-[#1c2d44] text-white px-8 py-2 rounded text-[11px] font-bold uppercase">Clear</a>
                <button type="button"
                    @click="window.location.href = '{{ route('dashboard') }}?location=' + tempLoc"
                    class="bg-[#1ca2f1] text-white px-10 py-2 rounded text-[12px] font-bold uppercase shadow-sm">
                    Apply
                </button>
            </div>
        </div>
    </div>
</div>

<style>
    [x-cloak] { display: none !important; }
    .animate-fade-in { animation: fadeIn 0.2s ease-out; }
    @keyframes fadeIn { from { opacity: 0; transform: scale(0.95); } to { opacity: 1; transform: scale(1); } }
</style>
@endsection
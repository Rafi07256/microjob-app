@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-6 px-4 space-y-6" x-data="{ imgModal: false, imgSrc: '' }">
    
    <!-- জব হেডার ইনফো -->
    <div class="bg-white p-6 rounded shadow-sm border border-gray-100 flex justify-between items-center">
        <div>
            <h2 class="text-lg font-bold text-slate-700 uppercase">{{ $job->title }}</h2>
            <p class="text-xs text-gray-400 font-bold mt-1 uppercase tracking-widest">Job ID: #{{ $job->id }} | Reward: ${{ $job->reward }}</p>
        </div>
        <a href="{{ route('user.my-jobs') }}" class="bg-gray-100 text-gray-500 px-4 py-1.5 rounded text-[11px] font-bold uppercase">Back to List</a>
    </div>

    @if(session('success')) <div class="bg-green-500 text-white p-3 rounded font-bold text-xs uppercase">{{ session('success') }}</div> @endif
    @if(session('error')) <div class="bg-red-500 text-white p-3 rounded font-bold text-xs uppercase">{{ session('error') }}</div> @endif

    <!-- ওয়ার্কার সাবমিশন লিস্ট -->
    <div class="bg-white rounded shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-4 bg-gray-50/50 border-b font-bold text-xs uppercase text-gray-500 tracking-wider">
            All Submissions for this task
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-white border-b">
                    <tr class="text-[10px] font-black text-gray-400 uppercase tracking-widest">
                        <th class="p-4">Worker Info</th>
                        <th class="p-4">Submitted Proof</th>
                        <th class="p-4 text-center">Screenshot</th>
                        <th class="p-4 text-center">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($submissions as $sub)
                    <tr class="text-[13px] text-gray-600 hover:bg-gray-50 transition">
                        <td class="p-4">
                            <div class="font-bold text-blue-600 uppercase">{{ $sub->user->name }}</div>
                            <div class="text-[10px] text-gray-400">ID: #{{ $sub->user->id }}</div>
                            <div class="text-[9px] text-gray-300 mt-1 uppercase">{{ $sub->created_at->diffForHumans() }}</div>
                        </td>
                        <td class="p-4 max-w-md">
                            <p class="leading-relaxed bg-blue-50/30 p-2 rounded border border-blue-50 italic">
                                {{ $sub->proof_text }}
                            </p>
                        </td>
                        <td class="p-4 text-center">
                            @if($sub->proof_image)
                                <img src="{{ asset('storage/' . $sub->proof_image) }}" 
                                     @click="imgModal = true; imgSrc = '{{ asset('storage/' . $sub->proof_image) }}'"
                                     class="w-16 h-10 object-cover rounded shadow-sm border cursor-zoom-in mx-auto hover:scale-105 transition">
                            @else
                                <span class="text-[10px] text-gray-300 uppercase font-bold tracking-tighter">No Image</span>
                            @endif
                        </td>
                        <td class="p-4">
                            @if($sub->status == 'pending')
                            <div class="flex flex-col space-y-2 items-center">
                                <form action="{{ route('submission.approve', $sub->id) }}" method="POST">
                                    @csrf
                                    <button class="bg-[#10b981] text-white px-6 py-1.5 rounded text-[11px] font-black uppercase shadow-sm hover:bg-green-600 transition">Satisfied</button>
                                </form>
                                <form action="{{ route('submission.reject', $sub->id) }}" method="POST">
                                    @csrf
                                    <button class="bg-[#f43f5e] text-white px-6 py-1.5 rounded text-[11px] font-black uppercase shadow-sm hover:bg-red-600 transition">Unsatisfied</button>
                                </form>
                            </div>
                            @else
                                <div class="text-center">
                                    <span class="px-3 py-1 rounded text-[10px] font-bold uppercase {{ $sub->status == 'approved' ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600' }}">
                                        {{ $sub->status }}
                                    </span>
                                </div>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="p-20 text-center text-gray-400 font-bold uppercase text-xs tracking-widest">No submissions yet for this job.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- ইমেজ প্রিভিউ পপআপ (Modal) -->
    <div x-show="imgModal" x-cloak class="fixed inset-0 z-[9999] flex items-center justify-center bg-black/80 backdrop-blur-sm p-4">
        <div @click.away="imgModal = false" class="relative max-w-4xl w-full">
            <button @click="imgModal = false" class="absolute -top-10 right-0 text-white text-3xl font-bold">&times;</button>
            <img :src="imgSrc" class="w-full h-auto rounded-lg shadow-2xl">
        </div>
    </div>
</div>
@endsection
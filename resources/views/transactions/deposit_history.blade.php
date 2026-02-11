@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-6 px-4">
    
    <!-- মেইন কার্ড কন্টেইনার -->
    <div class="bg-white rounded shadow-sm border border-gray-100 overflow-hidden min-h-[250px] flex flex-col">
        
        <!-- কার্ড হেডার -->
        <div class="p-4 border-b">
            <h2 class="text-[15px] font-bold text-[#1e2d4d]">Deposit History</h2>
        </div>

        <!-- কন্টেন্ট এরিয়া (ডাটা থাকলে টেবিল, না থাকলে মেসেজ) -->
        <div class="flex-1 flex flex-col items-center justify-center p-8">
            @if($deposits->count() > 0)
                <div class="w-full overflow-x-auto">
                    <table class="w-full text-left text-[12px] font-bold uppercase tracking-tight">
                        <thead class="bg-gray-50 border-b">
                            <tr class="text-gray-400">
                                <th class="p-4">Method</th>
                                <th class="p-4">Amount</th>
                                <th class="p-4">Transaction ID</th>
                                <th class="p-4">Status</th>
                                <th class="p-4">Date</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y text-gray-600">
                            @foreach($deposits as $dep)
                            <tr class="hover:bg-gray-50 transition border-b border-gray-50">
                                <td class="p-4 uppercase text-blue-600">{{ $dep->method }}</td>
                                <td class="p-4 font-black text-slate-800">
                                    ${{ number_format($dep->amount, 3) }}
                                </td>
                                <td class="p-4 font-mono text-gray-500">{{ $dep->transaction_id }}</td>
                                <td class="p-4">
                                    <span class="px-2 py-1 rounded text-[10px] uppercase font-bold 
                                        {{ $dep->status == 'approved' ? 'bg-green-100 text-green-600' : ($dep->status == 'pending' ? 'bg-orange-100 text-orange-500' : 'bg-red-100 text-red-500') }}">
                                        {{ $dep->status }}
                                    </span>
                                </td>
                                <td class="p-4 text-gray-400 font-medium">
                                    {{ $dep->created_at->format('Y-m-d') }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <!-- স্ক্রিনশটের মতো খালি অবস্থা -->
                <div class="text-center py-10">
                    <p class="text-[14px] text-gray-400 font-medium">You Have No History</p>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
    /* বডি ব্যাকগ্রাউন্ড ছবির মতো হালকা গ্রে রাখতে */
    body { background-color: #f1f5f9; }
</style>
@endsection
@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-6 px-4">
    
    <!-- মেইন কার্ড কন্টেইনার -->
    <div class="bg-white rounded shadow-sm border border-gray-100 overflow-hidden min-h-[250px] flex flex-col">
        
        <!-- কার্ড হেডার -->
        <div class="p-4 border-b">
            <h2 class="text-[15px] font-bold text-[#1e2d4d]">Withdraw History</h2>
        </div>

        <!-- কন্টেন্ট এরিয়া -->
        <div class="flex-1 flex flex-col items-center justify-center p-8">
            @if($withdrawals->count() > 0)
                <div class="w-full overflow-x-auto">
                    <table class="w-full text-left text-xs uppercase font-bold">
                        <thead class="bg-gray-50 border-b">
                            <tr>
                                <th class="p-4">Method</th>
                                <th class="p-4">Amount</th>
                                <th class="p-4">A/C No</th>
                                <th class="p-4">Status</th>
                                <th class="p-4">Date</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y text-gray-600">
                            @foreach($withdrawals as $wd)
                            <tr>
                                <td class="p-4">{{ $wd->method }}</td>
                                <td class="p-4 font-black">${{ number_format($wd->amount, 3) }}</td>
                                <td class="p-4">{{ $wd->account_no }}</td>
                                <td class="p-4">
                                    <span class="{{ $wd->status == 'approved' ? 'text-green-500' : ($wd->status == 'pending' ? 'text-orange-400' : 'text-red-500') }}">
                                        {{ $wd->status }}
                                    </span>
                                </td>
                                <td class="p-4 text-gray-400">{{ $wd->created_at->format('Y-m-d') }}</td>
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
    /* বডি ব্যাকগ্রাউন্ড ঠিক রাখা */
    body { background-color: #f1f5f9; }
</style>
@endsection
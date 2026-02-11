@extends('layouts.admin')

@section('admin_content')
<div class="mb-8">
    <h1 class="text-2xl font-bold text-slate-800 tracking-tight">Deposit Requests</h1>
    <p class="text-slate-500 text-sm">Verify transaction IDs and approve user deposits.</p>
</div>

<!-- সাকসেস/এরর মেসেজ -->
@if(session('success'))
    <div class="bg-green-500 text-white p-4 rounded-lg mb-6 shadow-lg animate-pulse font-bold">
        ✅ {{ session('success') }}
    </div>
@endif

<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    <table class="w-full text-left">
        <thead class="bg-slate-50 border-b border-slate-100">
            <tr>
                <th class="p-4 text-xs font-bold text-slate-500 uppercase tracking-widest">User Info</th>
                <th class="p-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Method</th>
                <th class="p-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Amount ($)</th>
                <th class="p-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Transaction Details</th>
                <th class="p-4 text-xs font-bold text-slate-500 uppercase tracking-widest text-center">Action</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($deposits as $dep)
            <tr class="hover:bg-slate-50 transition">
                <td class="p-4">
                    <div class="text-sm font-bold text-slate-700">{{ $dep->user->name }}</div>
                    <div class="text-[10px] text-blue-500 font-bold">ID: #{{ $dep->user->id }}</div>
                </td>
                <td class="p-4">
                    <span class="bg-blue-50 text-blue-600 px-3 py-1 rounded-full text-[10px] font-black uppercase border border-blue-100">
                        {{ $dep->method }}
                    </span>
                </td>
                <td class="p-4 font-black text-slate-700 text-lg">
                    ${{ number_format($dep->amount, 3) }}
                </td>
                <td class="p-4">
                    <div class="text-[11px] text-gray-500 font-bold uppercase">A/C: {{ $dep->account_no }}</div>
                    <div class="text-[11px] text-green-600 font-bold mt-1">TRX: {{ $dep->transaction_id }}</div>
                </td>
                <td class="p-4">
                    <div class="flex items-center justify-center space-x-2">
                        <!-- Approve Form -->
                        <form action="{{ route('admin.deposit.approve', $dep->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-4 py-1.5 rounded-lg text-xs font-bold transition shadow-sm">
                                Approve
                            </button>
                        </form>
                        <!-- Reject Form -->
                        <form action="{{ route('admin.deposit.reject', $dep->id) }}" method="POST" onsubmit="return confirm('Reject this deposit?')">
                            @csrf
                            <button type="submit" class="bg-red-100 hover:bg-red-500 hover:text-white text-red-600 px-4 py-1.5 rounded-lg text-xs font-bold transition">
                                Reject
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="p-20 text-center text-slate-400 font-bold uppercase text-xs">No pending deposits.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $deposits->links() }}
</div>
@endsection
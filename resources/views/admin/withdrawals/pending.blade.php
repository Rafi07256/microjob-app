@extends('layouts.admin')

@section('admin_content')
<div class="mb-8">
    <h1 class="text-2xl font-bold text-slate-800">Pending Withdrawals</h1>
    <p class="text-slate-500 text-sm">Send money to these accounts and then click approve.</p>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    <table class="w-full text-left">
        <thead class="bg-slate-50 border-b">
            <tr class="text-xs font-bold text-slate-500 uppercase tracking-widest">
                <th class="p-4">User</th>
                <th class="p-4">Method</th>
                <th class="p-4">Amount</th>
                <th class="p-4">Account No</th>
                <th class="p-4">Priority</th>
                <th class="p-4 text-center">Action</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($withdrawals as $wd)
            <tr class="hover:bg-slate-50 transition text-sm">
                <td class="p-4 font-bold text-slate-700">{{ $wd->user->name }}</td>
                <td class="p-4"><span class="bg-blue-100 text-blue-600 px-2 py-1 rounded text-[10px] font-black uppercase">{{ $wd->method }}</span></td>
                <td class="p-4 font-black text-slate-800">${{ number_format($wd->amount, 3) }}</td>
                <td class="p-4 font-mono text-blue-500">{{ $wd->account_no }}</td>
                <td class="p-4">
                    <span class="text-[10px] font-bold {{ $wd->priority == 'High' ? 'text-red-500' : 'text-gray-400' }}">
                        {{ $wd->priority }}
                    </span>
                </td>
                <td class="p-4 flex justify-center space-x-2">
                    <form action="{{ route('admin.withdrawal.approve', $wd->id) }}" method="POST">
                        @csrf
                        <button class="bg-green-500 text-white px-3 py-1 rounded text-xs font-bold">Approve</button>
                    </form>
                    <form action="{{ route('admin.withdrawal.reject', $wd->id) }}" method="POST">
                        @csrf
                        <button class="bg-red-500 text-white px-3 py-1 rounded text-xs font-bold">Reject</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="p-10 text-center text-gray-400">No pending withdrawals.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
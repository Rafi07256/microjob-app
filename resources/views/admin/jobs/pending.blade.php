@extends('layouts.admin')

@section('admin_content')
<div class="mb-8">
    <h1 class="text-2xl font-bold text-slate-800">Job Approval Queue</h1>
    <p class="text-slate-500 text-sm">Review and approve microjobs submitted by buyers.</p>
</div>

<!-- সাকসেস/এরর টোস্ট মেসেজ -->
@if(session('success'))
    <div class="fixed top-24 right-5 z-[9999] bg-green-500 text-white px-6 py-3 rounded-lg shadow-2xl animate-bounce">
        ✅ {{ session('success') }}
    </div>
@endif

<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    <table class="w-full text-left border-collapse">
        <thead class="bg-slate-50 border-b border-slate-100">
            <tr>
                <th class="p-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Job Info</th>
                <th class="p-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Buyer</th>
                <th class="p-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Category</th>
                <th class="p-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Budget</th>
                <th class="p-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-center">Action</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-50">
            @forelse($jobs as $job)
            <tr class="hover:bg-slate-50/50 transition">
                <td class="p-4">
                    <div class="flex items-center space-x-3">
                        @if($job->thumbnail)
                            <img src="{{ asset('storage/' . $job->thumbnail) }}" class="w-12 h-10 rounded object-cover shadow-sm">
                        @else
                            <div class="w-12 h-10 bg-slate-100 rounded flex items-center justify-center text-[10px] font-bold text-slate-400">NO IMG</div>
                        @endif
                        <div>
                            <p class="text-sm font-bold text-slate-700 leading-tight">{{ $job->title }}</p>
                            <p class="text-[10px] text-slate-400 mt-1 uppercase">{{ $job->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                </td>
                <td class="p-4">
                    <div class="text-sm font-medium text-slate-600">{{ $job->user->name }}</div>
                    <div class="text-[10px] text-blue-500 font-bold uppercase">ID: #{{ $job->user->id }}</div>
                </td>
                <td class="p-4">
                    <span class="bg-blue-50 text-blue-600 px-2 py-1 rounded text-[10px] font-bold uppercase border border-blue-100">
                        {{ $job->category->name ?? 'N/A' }}
                    </span>
                </td>
                <td class="p-4">
                    <div class="text-sm font-black text-slate-700">${{ number_format($job->reward * $job->worker_limit, 2) }}</div>
                    <div class="text-[10px] text-slate-400">{{ $job->worker_limit }} Workers x ${{ number_format($job->reward, 3) }}</div>
                </td>
                <td class="p-4">
                    <div class="flex items-center justify-center space-x-2">
                        <!-- Approve -->
                        <form action="{{ route('admin.job.approve', $job->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-4 py-1.5 rounded-lg text-xs font-bold transition shadow-sm">
                                Approve
                            </button>
                        </form>
                        <!-- Reject -->
                        <form action="{{ route('admin.job.reject', $job->id) }}" method="POST" onsubmit="return confirm('Refund money to buyer and delete this job?')">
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
                <td colspan="5" class="p-20 text-center text-slate-400 font-medium">
                    <div class="text-4xl mb-2">🎉</div>
                    No pending jobs found. All caught up!
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Pagination Link -->
<div class="mt-6">
    {{ $jobs->links() }}
</div>
@endsection
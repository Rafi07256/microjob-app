@extends('layouts.admin')

@section('admin_content')
<div class="mb-8 flex flex-col md:flex-row justify-between items-center gap-4">
    <div>
        <h1 class="text-2xl font-bold text-slate-800 uppercase tracking-tight">Manage All Jobs</h1>
        <p class="text-slate-500 text-sm">Monitor, review, and delete any job posted on the platform.</p>
    </div>
    
    <!-- সার্চ বার -->
    <form action="{{ route('admin.jobs.index') }}" method="GET" class="flex items-center w-full md:w-auto">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by job title..." 
               class="border border-slate-200 rounded-l-lg p-2 text-sm focus:ring-0 outline-none w-full md:w-64">
        <button class="bg-blue-600 text-white px-5 py-2 rounded-r-lg font-bold text-sm transition hover:bg-blue-700">Search</button>
    </form>
</div>

<!-- সাকসেস মেসেজ -->
@if(session('success'))
    <div class="bg-green-500 text-white p-3 rounded-lg mb-6 shadow-md font-bold text-xs uppercase tracking-widest animate-pulse">
        ✅ {{ session('success') }}
    </div>
@endif

<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-slate-50 border-b border-slate-100">
                <tr class="text-[10px] font-black text-slate-500 uppercase tracking-widest">
                    <th class="p-4 px-6">ID</th>
                    <th class="p-4">Job Details</th>
                    <th class="p-4">Category</th>
                    <th class="p-4">Buyer</th>
                    <th class="p-4">Cost</th>
                    <th class="p-4">Status</th>
                    <th class="p-4 text-center">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50 text-[13px]">
                @forelse($jobs as $job)
                <tr class="hover:bg-slate-50 transition">
                    <td class="p-4 px-6 font-bold text-slate-400">#{{ $job->id }}</td>
                    <td class="p-4">
                        <p class="font-bold text-slate-700 uppercase leading-tight tracking-tighter">{{ $job->title }}</p>
                        <p class="text-[10px] text-slate-400 mt-1 italic">Posted: {{ $job->created_at->format('d M, Y') }}</p>
                    </td>
                    <td class="p-4">
                        <span class="bg-blue-50 text-blue-600 px-2.5 py-0.5 rounded text-[10px] font-bold uppercase border border-blue-100">
                            {{ $job->category->name ?? 'N/A' }}
                        </span>
                    </td>
                    <td class="p-4">
                        <div class="font-bold text-slate-600">{{ $job->user->name }}</div>
                        <div class="text-[10px] text-gray-400">ID: #{{ $job->user_id }}</div>
                    </td>
                    <td class="p-4 font-black text-slate-700">
                        ${{ number_format($job->reward * $job->worker_limit, 2) }}
                    </td>
                    <td class="p-4">
                        @if($job->status == 'active')
                            <span class="text-green-500 font-black text-[10px] uppercase">● Active</span>
                        @elseif($job->status == 'pending')
                            <span class="text-orange-500 font-black text-[10px] uppercase">● Pending</span>
                        @else
                            <span class="text-red-500 font-black text-[10px] uppercase">● {{ $job->status }}</span>
                        @endif
                    </td>
                    <td class="p-4 text-center">
                        <!-- ডিলিট বাটন -->
                        <form action="{{ route('admin.job.delete', $job->id) }}" method="POST" onsubmit="return confirm('Warning: This will permanently delete the job. Continue?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-50 text-red-600 p-2 rounded-md hover:bg-red-600 hover:text-white transition shadow-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="p-20 text-center text-slate-400 font-bold uppercase text-xs">No jobs found in database.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Pagination -->
<div class="mt-6">
    {{ $jobs->links() }}
</div>
@endsection
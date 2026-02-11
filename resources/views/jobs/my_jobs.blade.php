@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-6 px-4">
    
    <!-- মেইন কার্ড কন্টেইনার -->
    <div class="bg-white rounded shadow-sm border border-gray-100 overflow-hidden">
        <!-- কার্ড হেডার -->
        <div class="p-4 border-b">
            <h2 class="text-lg font-bold text-slate-700">My Jobs</h2>
        </div>

        <!-- টেবিল সেকশন -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr class="text-[10px] font-black text-gray-400 uppercase tracking-widest">
                        <th class="p-4">Job ID ↕</th>
                        <th class="p-4">Job Name ↕</th>
                        <th class="p-4">Progress ↕</th>
                        <th class="p-4">Cost ↕</th>
                        <th class="p-4">Status ↕</th>
                        <th class="p-4 text-center">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($jobs as $job)
                    <tr class="text-[12px] text-gray-600 hover:bg-gray-50 transition">
                        <td class="p-4 font-bold text-blue-600">#{{ $job->id }}</td>
                        <td class="p-4 font-medium uppercase">{{ $job->title }}</td>
                        <td class="p-4 w-48">
                            <div class="flex flex-col">
                                <span class="text-[10px] mb-1 font-bold">{{ $job->submissions_count }} OF {{ $job->worker_limit }}</span>
                                <div class="w-full bg-gray-100 h-1.5 rounded-full overflow-hidden">
                                    <div class="bg-green-500 h-full" style="width: {{ ($job->submissions_count / $job->worker_limit) * 100 }}%"></div>
                                </div>
                            </div>
                        </td>
                        <td class="p-4 font-bold text-slate-700">
                            ${{ number_format($job->reward * $job->worker_limit, 2) }}
                        </td>
                        <td class="p-4">
                            @if($job->status == 'active')
                                <span class="bg-green-100 text-green-600 px-2 py-1 rounded text-[10px] font-bold uppercase">Active</span>
                            @elseif($job->status == 'pending')
                                <span class="bg-orange-100 text-orange-600 px-2 py-1 rounded text-[10px] font-bold uppercase">Pending</span>
                            @else
                                <span class="bg-red-100 text-red-600 px-2 py-1 rounded text-[10px] font-bold uppercase">{{ $job->status }}</span>
                            @endif
                        </td>
                        <td class="p-4 text-center">
                            <td class="p-4 text-center">
    <a href="{{ route('job.proofs', $job->id) }}" class="bg-blue-500 text-white px-4 py-1.5 rounded text-[11px] font-bold shadow-sm hover:bg-blue-600 transition uppercase tracking-tighter">
        View Proofs
    </a>
</td>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="p-10 text-center text-gray-400 font-bold uppercase text-xs tracking-widest">
                            You Have No Job
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- স্ক্রিনশটে থাকা নিচের লাল এবং গ্রে নোটস -->
        <div class="p-6 bg-white border-t border-gray-50 space-y-1">
            <ul class="text-[11px] font-medium space-y-1">
                <li class="text-red-500">• Jobs in the YouTube category must be exclusive to our platform. Posting them on other platforms at the same time may lead to rejection and account ban.</li>
                <li class="text-gray-400">• Jobs marked as Completed for over 30 days will be automatically deleted, including all proofs and related data.</li>
                <li class="text-gray-400">• Any Top Job that is not updated within 7 days will be removed from the Top Job section.</li>
            </ul>
        </div>
    </div>
</div>

<style>
    body { background-color: #f1f5f9; }
</style>
@endsection
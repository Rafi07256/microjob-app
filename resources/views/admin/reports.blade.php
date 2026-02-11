@extends('layouts.admin')

@section('admin_content')
<div class="mb-8">
    <h1 class="text-2xl font-bold text-slate-800 uppercase tracking-tight">User Reports</h1>
    <p class="text-slate-500 text-sm">Review issues reported by workers.</p>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    <table class="w-full text-left">
        <thead class="bg-slate-50 border-b">
            <tr class="text-xs font-bold text-slate-500 uppercase">
                <th class="p-4">Reported By</th>
                <th class="p-4">Job Title</th>
                <th class="p-4">Reason</th>
                <th class="p-4">Date</th>
            </tr>
        </thead>
        <tbody class="divide-y text-sm">
            @foreach($reports as $report)
            <tr class="hover:bg-slate-50 transition">
                <td class="p-4 font-bold text-blue-600">{{ $report->user->name }}</td>
                <td class="p-4 font-medium text-slate-700">{{ $report->job->title }}</td>
                <td class="p-4 text-gray-500">{{ $report->reason }}</td>
                <td class="p-4 text-gray-400">{{ $report->created_at->diffForHumans() }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
@extends('layouts.admin')

@section('admin_content')
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
    <!-- Stat Card -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 transition hover:shadow-md">
        <p class="text-slate-500 text-sm font-semibold uppercase">Total Users</p>
        <h2 class="text-3xl font-bold text-slate-800 mt-2">{{ $stats['total_users'] }}</h2>
        <p class="text-green-500 text-xs mt-2">↑ 12% increase</p>
    </div>
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
        <p class="text-slate-500 text-sm font-semibold uppercase">Total Jobs</p>
        <h2 class="text-3xl font-bold text-slate-800 mt-2">{{ $stats['total_jobs'] }}</h2>
    </div>
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
        <p class="text-slate-500 text-sm font-semibold uppercase">Pending Jobs</p>
        <h2 class="text-3xl font-bold text-orange-500 mt-2">{{ $stats['pending_jobs'] }}</h2>
    </div>
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
        <p class="text-slate-500 text-sm font-semibold uppercase">Total Paid</p>
        <h2 class="text-3xl font-bold text-blue-600 mt-2">${{ number_format($stats['total_earnings'], 2) }}</h2>
    </div>
</div>

<!-- Recent Jobs Table -->
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="p-6 border-b border-slate-50 flex justify-between items-center">
        <h3 class="font-bold text-slate-800">Recent Job Requests</h3>
        <button class="text-blue-500 text-sm font-bold">View All</button>
    </div>
    <table class="w-full text-left">
        <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
            <tr>
                <th class="p-4">Job Title</th>
                <th class="p-4">User</th>
                <th class="p-4">Budget</th>
                <th class="p-4">Status</th>
                <th class="p-4">Action</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-50">
            <!-- Loop will go here -->
            <tr class="hover:bg-slate-50 transition">
                <td class="p-4 font-medium text-slate-700">Subscribe YouTube</td>
                <td class="p-4 text-slate-500 text-sm">Hasan Ali</td>
                <td class="p-4 font-bold text-slate-700">$0.50</td>
                <td class="p-4"><span class="bg-orange-100 text-orange-600 px-3 py-1 rounded-full text-[10px] font-bold">PENDING</span></td>
                <td class="p-4 flex space-x-2">
                    <button class="bg-green-500 text-white p-1.5 rounded-lg text-xs">Approve</button>
                    <button class="bg-red-500 text-white p-1.5 rounded-lg text-xs">Reject</button>
                </td>
            </tr>
        </tbody>
    </table>
</div>
@endsection
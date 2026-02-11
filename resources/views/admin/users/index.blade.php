@extends('layouts.admin')

@section('admin_content')
<div x-data="{ balanceModal: false, editUser: {} }">
    <div class="mb-8 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 uppercase tracking-tight">Manage Users</h1>
            <p class="text-slate-500 text-sm">Control and monitor all registered members of {{ config('app.name') }}.</p>
        </div>
        
        <!-- সার্চ বার -->
        <form action="{{ route('admin.users.index') }}" method="GET" class="flex items-center">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Name, Email or ID..." 
                   class="border border-slate-200 rounded-l-lg p-2 text-sm focus:ring-0 outline-none w-64">
            <button class="bg-blue-600 text-white px-4 py-2 rounded-r-lg font-bold text-sm">Search</button>
        </form>
    </div>

    @if(session('success'))
        <div class="bg-green-500 text-white p-3 rounded-lg mb-6 shadow-md font-bold text-xs uppercase tracking-widest">
            ✅ {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-slate-50 border-b border-slate-100">
                <tr class="text-[10px] font-black text-slate-500 uppercase tracking-widest">
                    <th class="p-4 px-6">User Details</th>
                    <th class="p-4">Balance Info</th>
                    <th class="p-4">Role/Status</th>
                    <th class="p-4">Joined At</th>
                    <th class="p-4 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50 text-sm">
                @foreach($users as $user)
                <tr class="hover:bg-slate-50 transition">
                    <td class="p-4 px-6">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center font-bold text-blue-600 border border-blue-200">
                                {{ substr($user->name, 0, 1) }}
                            </div>
                            <div>
                                <p class="font-bold text-slate-700 leading-tight">{{ $user->name }}</p>
                                <p class="text-[11px] text-slate-400">ID: #{{ $user->id }} | {{ $user->email }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="p-4 font-bold text-slate-600">
                        <p class="text-green-600">Earn: ${{ number_format($user->earnings, 3) }}</p>
                        <p class="text-blue-500">Deposit: ${{ number_format($user->deposit, 3) }}</p>
                    </td>
                    <td class="p-4">
                        @if($user->is_admin)
                            <span class="bg-purple-100 text-purple-600 px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-tighter">Admin</span>
                        @else
                            <span class="bg-green-100 text-green-600 px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-tighter">User</span>
                        @endif
                    </td>
                    <td class="p-4 text-slate-400 font-medium text-xs">
                        {{ $user->created_at->format('d M, Y') }}
                    </td>
                    <td class="p-4 text-center">
                        <div class="flex justify-center space-x-2">
                            <!-- ব্যালেন্স এডিট বাটন -->
                            <button @click="balanceModal = true; editUser = { id: {{ $user->id }}, name: '{{ $user->name }}', earnings: {{ $user->earnings }}, deposit: {{ $user->deposit }} }" 
                                    class="bg-blue-50 text-blue-600 px-3 py-1.5 rounded-md font-bold text-[10px] uppercase hover:bg-blue-600 hover:text-white transition">
                                Edit Balance
                            </button>
                            
                            <!-- ব্যান/আনব্যান (সিম্পল টগল) -->
                            <form action="{{ route('admin.users.toggle', $user->id) }}" method="POST">
                                @csrf
                                <button class="bg-red-50 text-red-600 px-3 py-1.5 rounded-md font-bold text-[10px] uppercase hover:bg-red-600 hover:text-white transition">
                                    {{ $user->is_admin ? 'Make User' : 'Make Admin' }}
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $users->links() }}
    </div>

    <!-- ==========================================
         MODAL: Edit Balance (Alpine.js)
    =========================================== -->
    <div x-show="balanceModal" x-cloak class="fixed inset-0 z-[1000] flex items-center justify-center bg-black/60 backdrop-blur-sm p-4">
        <div @click.away="balanceModal = false" class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden">
            <div class="p-5 border-b bg-gray-50 flex justify-between items-center">
                <h3 class="font-bold text-slate-700 uppercase text-xs tracking-widest">Edit Balance: <span x-text="editUser.name" class="text-blue-600"></span></h3>
                <button @click="balanceModal = false" class="text-2xl text-gray-400 hover:text-black">&times;</button>
            </div>
            
            <form :action="'/admin/users/update-balance/' + editUser.id" method="POST" class="p-8 space-y-6">
                @csrf
                <div>
                    <label class="text-[11px] font-bold text-gray-500 uppercase block mb-2">Earning Balance ($)</label>
                    <input type="number" step="0.001" name="earnings" x-model="editUser.earnings" class="w-full border-slate-200 rounded-lg p-2.5 text-sm font-bold text-slate-700 focus:ring-1 focus:ring-blue-400">
                </div>
                <div>
                    <label class="text-[11px] font-bold text-gray-500 uppercase block mb-2">Deposit Balance ($)</label>
                    <input type="number" step="0.001" name="deposit" x-model="editUser.deposit" class="w-full border-slate-200 rounded-lg p-2.5 text-sm font-bold text-slate-700 focus:ring-1 focus:ring-blue-400">
                </div>

                <div class="flex space-x-3 pt-4">
                    <button type="submit" class="flex-1 bg-blue-600 text-white py-2 rounded-lg font-bold text-xs uppercase shadow-md">Update Balance</button>
                    <button type="button" @click="balanceModal = false" class="px-6 bg-slate-100 text-slate-500 py-2 rounded-lg font-bold text-xs uppercase">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    [x-cloak] { display: none !important; }
</style>
@endsection
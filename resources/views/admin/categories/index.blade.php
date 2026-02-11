@extends('layouts.admin')

@section('admin_content')
<div class="mb-8">
    <h1 class="text-2xl font-bold text-slate-800 uppercase tracking-tight">Manage Categories</h1>
    <p class="text-slate-500 text-sm">Create or remove job categories for your marketplace.</p>
</div>

<!-- সাকসেস মেসেজ -->
@if(session('success'))
    <div class="bg-green-500 text-white p-3 rounded-lg mb-6 shadow-md font-bold text-xs uppercase tracking-widest">
        ✅ {{ session('success') }}
    </div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
    
    <!-- বাম পাশ: ক্যাটাগরি লিস্ট (Table) -->
    <div class="lg:col-span-8 bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-slate-50 border-b">
                <tr class="text-[10px] font-black text-slate-500 uppercase tracking-widest">
                    <th class="p-4 px-8">ID</th>
                    <th class="p-4">Category Name</th>
                    <th class="p-4">Created At</th>
                    <th class="p-4 text-center">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50 text-sm">
                @forelse($categories as $cat)
                <tr class="hover:bg-slate-50 transition">
                    <td class="p-4 px-8 font-bold text-slate-400">#{{ $cat->id }}</td>
                    <td class="p-4 font-bold text-slate-700 uppercase tracking-tighter">{{ $cat->name }}</td>
                    <td class="p-4 text-slate-400 text-xs">{{ $cat->created_at->format('d M, Y') }}</td>
                    <td class="p-4 text-center">
                        <form action="{{ route('admin.categories.delete', $cat->id) }}" method="POST" onsubmit="return confirm('Delete this category?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-50 text-red-500 p-2 rounded-md hover:bg-red-500 hover:text-white transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="p-10 text-center text-slate-400 font-bold uppercase text-xs">No categories found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- ডান পাশ: নতুন ক্যাটাগরি অ্যাড করার ফর্ম -->
    <div class="lg:col-span-4">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 sticky top-10">
            <h3 class="font-bold text-slate-700 text-sm uppercase tracking-widest mb-6 border-b pb-3">Add New Category</h3>
            
            <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-[11px] font-bold text-gray-500 uppercase mb-2">Category Name</label>
                    <input type="text" name="name" placeholder="e.g. TikTok" required 
                           class="w-full border-slate-200 rounded-lg p-3 text-sm font-bold focus:ring-1 focus:ring-blue-400 outline-none">
                    @error('name') <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p> @enderror
                </div>
                
                <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-lg font-bold text-xs uppercase shadow-md hover:bg-blue-700 transition">
                    Save Category
                </button>
            </form>
        </div>
    </div>

</div>
@endsection
@extends('layouts.admin')

@section('admin_content')
<div class="mb-8">
    <h1 class="text-2xl font-bold text-slate-800 uppercase tracking-tight">System Settings</h1>
    <p class="text-slate-500 text-sm">Configure your website's global parameters and limits.</p>
</div>

@if(session('success'))
    <div class="bg-green-500 text-white p-3 rounded-lg mb-6 shadow-md font-bold text-xs uppercase tracking-widest">✅ {{ session('success') }}</div>
@endif

<form action="{{ route('admin.settings.update') }}" method="POST">
    @csrf
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        
        <!-- ১. General Configuration -->
        <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-200">
            <h3 class="font-bold text-blue-600 text-sm uppercase mb-6 border-b pb-2">General Config</h3>
            <div class="space-y-4">
                <div>
                    <label class="block text-[11px] font-bold text-gray-500 uppercase mb-1">Website Name</label>
                    <input type="text" name="site_name" value="{{ $settings['site_name'] ?? '' }}" class="w-full border-slate-200 rounded-lg p-2.5 text-sm font-semibold">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-gray-500 uppercase mb-1">Support Email</label>
                    <input type="email" name="site_email" value="{{ $settings['site_email'] ?? '' }}" class="w-full border-slate-200 rounded-lg p-2.5 text-sm font-semibold">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-gray-500 uppercase mb-1">Address</label>
                    <textarea name="site_address" class="w-full border-slate-200 rounded-lg p-2.5 text-sm">{{ $settings['site_address'] ?? '' }}</textarea>
                </div>
            </div>
        </div>

        <!-- ২. Financial Limits (খুবই জরুরি) -->
        <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-200">
            <h3 class="font-bold text-blue-600 text-sm uppercase mb-6 border-b pb-2">Financial & Limits</h3>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-[11px] font-bold text-gray-500 uppercase mb-1">Withdraw Fee (%)</label>
                    <input type="number" name="withdraw_fee" value="{{ $settings['withdraw_fee'] ?? '8' }}" class="w-full border-slate-200 rounded-lg p-2.5 text-sm font-bold text-red-500">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-gray-500 uppercase mb-1">Min. Withdraw ($)</label>
                    <input type="number" step="0.001" name="min_withdraw" value="{{ $settings['min_withdraw'] ?? '4.545' }}" class="w-full border-slate-200 rounded-lg p-2.5 text-sm font-bold">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-gray-500 uppercase mb-1">Min. Deposit ($)</label>
                    <input type="number" step="0.001" name="min_deposit" value="{{ $settings['min_deposit'] ?? '1.000' }}" class="w-full border-slate-200 rounded-lg p-2.5 text-sm font-bold">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-gray-500 uppercase mb-1">Min. Job Budget ($)</label>
                    <input type="number" step="0.001" name="min_job_budget" value="{{ $settings['min_job_budget'] ?? '0.80' }}" class="w-full border-slate-200 rounded-lg p-2.5 text-sm font-bold">
                </div>
            </div>
        </div>

        <!-- ৩. Social Links -->
        <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-200">
            <h3 class="font-bold text-blue-600 text-sm uppercase mb-6 border-b pb-2">Social & Support</h3>
            <div class="space-y-4">
                <div>
                    <label class="block text-[11px] font-bold text-gray-500 uppercase mb-1">Telegram Link</label>
                    <input type="text" name="telegram_link" value="{{ $settings['telegram_link'] ?? '' }}" class="w-full border-slate-200 rounded-lg p-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-gray-500 uppercase mb-1">YouTube Link</label>
                    <input type="text" name="youtube_link" value="{{ $settings['youtube_link'] ?? '' }}" class="w-full border-slate-200 rounded-lg p-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-gray-500 uppercase mb-1">Facebook Page</label>
                    <input type="text" name="facebook_link" value="{{ $settings['facebook_link'] ?? '' }}" class="w-full border-slate-200 rounded-lg p-2.5 text-sm">
                </div>
            </div>
        </div>

        <!-- ৪. SEO & Footer -->
        <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-200">
            <h3 class="font-bold text-blue-600 text-sm uppercase mb-6 border-b pb-2">SEO & Footer</h3>
            <div class="space-y-4">
                <div>
                    <label class="block text-[11px] font-bold text-gray-500 uppercase mb-1">Meta Keywords</label>
                    <input type="text" name="meta_keywords" value="{{ $settings['meta_keywords'] ?? '' }}" class="w-full border-slate-200 rounded-lg p-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-gray-500 uppercase mb-1">Footer Copyright</label>
                    <input type="text" name="footer_text" value="{{ $settings['footer_text'] ?? '' }}" class="w-full border-slate-200 rounded-lg p-2.5 text-sm">
                </div>
            </div>
        </div>
    </div>

    <!-- Submit Button -->
    <div class="mt-8">
        <button type="submit" class="bg-blue-600 text-white px-12 py-3 rounded-xl font-bold uppercase text-xs shadow-lg hover:bg-blue-700 transition active:scale-95">
            Save All Settings
        </button>
    </div>
</form>
@endsection
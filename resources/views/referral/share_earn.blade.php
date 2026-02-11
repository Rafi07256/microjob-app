@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-6 px-4" x-data="{ 
    link: '{{ $affiliateLink }}',
    copyStatus: false,
    copyToClipboard() {
        navigator.clipboard.writeText(this.link);
        this.copyStatus = true;
        setTimeout(() => this.copyStatus = false, 2000);
    }
}">
    
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        
        <!-- বাম পাশের কার্ড: Your Affiliate Link -->
        <div class="lg:col-span-7 bg-white rounded shadow-sm border border-gray-100 p-6 space-y-6">
            <h3 class="text-[14px] font-bold text-slate-700 uppercase tracking-tight">Your Affiliate Link</h3>
            
            <!-- লিঙ্ক ইনপুট এবং কপি বাটন -->
            <div class="flex items-center">
                <input type="text" x-model="link" readonly 
                       class="flex-1 bg-gray-100 border-none rounded-l p-2.5 text-[13px] text-gray-500 font-medium focus:ring-0">
                <button @click="copyToClipboard()" class="bg-gray-200 p-2.5 rounded-r border-l border-gray-300 hover:bg-gray-300 transition relative">
                    <span x-show="!copyStatus">📋</span>
                    <span x-show="copyStatus" class="text-[10px] font-bold text-green-600">COPIED!</span>
                </button>
            </div>

            <!-- নীল রঙের তথ্য বক্স -->
            <div class="bg-[#5d78ff] rounded-lg p-8 text-white space-y-4 shadow-inner">
                <h4 class="text-[15px] font-bold">
                    <span class="mr-1">{{ $referCount }}</span> User joined by your reffer link.
                </h4>
                <p class="text-yellow-300 font-bold text-[14px] leading-tight">
                    If you activate the account at your referral then you will get instant 0.10$ bonus in your earning balance.
                </p>
                <p class="text-gray-100 text-[13px] leading-relaxed opacity-90">
                    Hello sir, you can now earn more by referring your friends. You will Get 1% referral's commission for each DEPOSIT & you will get 1% TASK commission from your referrals each completed task.
                </p>
            </div>
        </div>

        <!-- ডান পাশের কার্ড: Affiliate Program Status -->
        <div class="lg:col-span-5 bg-white rounded shadow-sm border border-gray-100 p-6">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-lg font-bold text-slate-700">Affiliate Program</h3>
                <span class="bg-[#dcfce7] text-[#16a34a] text-[9px] px-3 py-1 rounded font-black uppercase tracking-widest">Activated</span>
            </div>
            <p class="text-[13px] text-gray-400 leading-relaxed font-medium">
                Post your affiliate link on blogs, websites, forums, social media or write Workupjob review - Refer new members (Freelancers & Business Owner) and earn commission revenue!
            </p>
        </div>

    </div>
</div>

<style>
    /* ড্যাশবোর্ডের মেইন ব্যাকগ্রাউন্ড নীল রাখতে */
    body { background-color: #f1f5f9; }
    [x-cloak] { display: none !important; }
</style>
@endsection
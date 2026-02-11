@extends('layouts.app')

@section('content')
<div x-data="{ 
    method: 'bkash', 
    amount: '',
    earningError: false,
    accounts: {
        bkash: { no: '01897677353', text: 'BKASH PERSONAL NUMBER - 01897677353 Send Money To This Number.' },
        nagad: { no: '017XXXXXXXX', text: 'NAGAD PERSONAL NUMBER - 017XXXXXXXX Send Money To This Number.' },
        rocket: { no: '019XXXXXXXX', text: 'ROCKET PERSONAL NUMBER - 019XXXXXXXX Send Money To This Number.' },
        payeer: { no: 'P105XXXXXX', text: 'PAYEER ACCOUNT - P105XXXXXX Transfer USD to this account.' },
        binance: { no: 'BINANCE_ID', text: 'BINANCE PAY ID - BINANCE_ID Transfer USDT.' }
    }
}" class="max-w-5xl mx-auto pb-20">

    <!-- ১. সাকসেস বা এরর মেসেজ পপআপ -->
    <div class="fixed top-24 right-5 z-[9999] flex flex-col gap-3">
        @if(session('success'))
            <div class="bg-green-500 text-white px-6 py-3 rounded-lg shadow-2xl animate-bounce">
                ✅ {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-500 text-white px-6 py-3 rounded-lg shadow-2xl">
                @foreach ($errors->all() as $error)
                    <p>❌ {{ $error }}</p>
                @endforeach
            </div>
        @endif
    </div>

    <!-- ২. অরেঞ্জ নোটিফিকেশন বার -->
    <div class="bg-[#ff6b45] text-white text-center py-4 rounded-lg font-bold text-xl shadow-lg mb-4 w-full md:w-[85%] mx-auto">
        New Offer Coming Soon
    </div>

    <!-- ৩. মেইন ডিপোজিট বক্স -->
    <div class="bg-white rounded shadow-sm border border-gray-100 w-full md:w-[85%] mx-auto overflow-hidden">
        <div class="p-5 border-b border-gray-100">
            <h2 class="text-gray-600 font-bold text-[13px]">Select Account For Balance Deposit</h2>
        </div>

        <div class="p-8">
            <!-- Earning to Deposit Button -->
            <button type="button" @click="earningError = true" class="bg-[#29d2f1] text-white px-5 py-1.5 rounded text-[11px] font-bold uppercase shadow-sm">
                Earning To Deposit
            </button>
            
            <p x-show="earningError" x-cloak class="text-red-500 text-[11px] font-bold mt-2">
                Earning amount should be minimum 1$
            </p>

            <!-- ৪. পেমেন্ট আইকনসমূহ -->
            <div class="flex flex-wrap gap-4 mt-8 mb-6">
                <!-- bKash -->
                <div @click="method = 'bkash'" :class="method === 'bkash' ? 'border-2 border-blue-400' : 'opacity-60'" class="cursor-pointer transition p-0.5 rounded-lg">
                    <img src="https://itshm.notion.site/image/https%3A%2F%2Fprod-files-secure.s3.us-west-2.amazonaws.com%2Fe6581452-f155-468b-8012-706f3630f9d9%2F787e974e-5e35-4d2d-88f2-8495037d0f98%2Fbkash.png?table=block&id=20a32e2c-3532-473f-8566-6b2258837e24&spaceId=e6581452-f155-468b-8012-706f3630f9d9&width=250&userId=&cache=v2" class="w-14 h-14 rounded-lg shadow-sm">
                </div>
                <!-- Nagad -->
                <div @click="method = 'nagad'" :class="method === 'nagad' ? 'border-2 border-blue-400' : 'opacity-60'" class="cursor-pointer transition p-0.5 rounded-lg">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/8/8e/Nagad_Logo.svg/1200px-Nagad_Logo.svg.png" class="w-14 h-14 rounded-lg shadow-sm bg-orange-500 p-1 object-contain">
                </div>
                <!-- Rocket -->
                <div @click="method = 'rocket'" :class="method === 'rocket' ? 'border-2 border-blue-400' : 'opacity-60'" class="cursor-pointer transition p-0.5 rounded-lg">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRzM7v6Y-eH_yV-K_R77Y3S895jYlYF0S6X6Q&s" class="w-14 h-14 rounded-lg shadow-sm">
                </div>
                <!-- Payeer -->
                <div @click="method = 'payeer'" :class="method === 'payeer' ? 'border-2 border-blue-400' : 'opacity-60'" class="cursor-pointer transition p-0.5 rounded-lg">
                    <div class="w-14 h-14 bg-[#00AEEF] text-white flex items-center justify-center font-bold text-3xl rounded-lg shadow-sm">P</div>
                </div>
            </div>

            <!-- ৫. ডাইনামিক ইন্সট্রাকশন -->
            <div class="mb-10">
                <h3 class="font-bold text-slate-700 text-[13px] mb-2 uppercase">Account No: <span x-text="accounts[method].no"></span></h3>
                <p class="text-[11px] text-gray-500 leading-relaxed max-w-3xl">
                    <span x-text="accounts[method].text"></span> 
                    NOTICE : Minimum deposit amount: (100 BDT= $1). Any deposits less than the minimum will not be credited or refunded. 
                </p>
            </div>

            <hr class="mb-10 opacity-30">

            <!-- ৬. ডিপোজিট ফর্ম -->
            <form action="{{ route('deposit.store') }}" method="POST" class="max-w-full space-y-6">
                @csrf
                <!-- Alpine এর মেথড হিডেন ইনপুটে রাখা হয়েছে -->
                <input type="hidden" name="method" :value="method">

                <div class="space-y-2">
                    <label class="text-[12px] font-bold text-gray-600 uppercase tracking-tight">Amount ($)<span class="text-red-500">*</span></label>
                    <input type="number" name="amount" step="0.001" min="0.1" required class="w-full border-gray-200 rounded p-2.5 text-sm focus:ring-0 focus:border-blue-300">
                </div>

                <div class="space-y-2">
                    <label class="text-[12px] font-bold text-gray-600 uppercase tracking-tight">Account No <span class="text-red-500">*</span></label>
                    <input type="text" name="account_no" placeholder="Account No" required class="w-full border-gray-200 rounded p-2.5 text-sm focus:ring-0 focus:border-blue-300">
                </div>

                <div class="space-y-2">
                    <label class="text-[12px] font-bold text-gray-600 uppercase tracking-tight">Transaction ID <span class="text-red-500">*</span></label>
                    <input type="text" name="transaction_id" placeholder="Transaction ID" required class="w-full border-gray-200 rounded p-2.5 text-sm focus:ring-0 focus:border-blue-300">
                </div>

                <div class="pt-4 text-center md:text-left">
                    <button type="submit" class="bg-[#2563eb] text-white px-10 py-2.5 rounded font-bold text-xs shadow hover:bg-blue-700 transition uppercase tracking-widest">
                        Submit
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
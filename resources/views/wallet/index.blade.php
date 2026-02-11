@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-6 px-4" x-data="{ 
    method: 'bkash', 
    selectedAmount: 0,
    priority: 'Normal',
    priorityFees: { 'Normal': 0, 'Medium': 0.50, 'High': 1.00 },
    adminFeePercent: 0.08,
    userEarnings: {{ auth()->user()->earnings }},
    
    totalNeeded() {
        if(this.selectedAmount == 0) return 0;
        let amount = parseFloat(this.selectedAmount);
        let fee = amount * this.adminFeePercent;
        let pFee = this.priorityFees[this.priority];
        return (amount + fee + pFee).toFixed(4);
    },

    amounts: [
        {usd: 4.545, tk: 500},   // এই নতুন ৫০০ টাকার সেটটি যোগ করা হলো
        {usd: 9.091, tk: 1000}, 
        {usd: 13.636, tk: 1500}, 
        {usd: 18.182, tk: 2000},
        {usd: 27.273, tk: 3000}, 
        {usd: 45.455, tk: 5000}
    ]
}">
    <!-- সাকসেস/এরর মেসেজ পপআপ -->
    @if(session('success'))
        <div class="fixed top-24 right-5 z-[9999] bg-green-500 text-white px-6 py-3 rounded-lg shadow-2xl animate-bounce font-bold">
            ✅ {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="fixed top-24 right-5 z-[9999] bg-red-500 text-white px-6 py-3 rounded-lg shadow-2xl font-bold">
            ❌ {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-8 bg-white rounded shadow-sm border border-gray-100 p-8 space-y-6">
            <h2 class="text-lg font-bold text-slate-700">Withdraw</h2>

            <!-- মেথড সিলেকশন -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div @click="method = 'bkash'" :class="method === 'bkash' ? 'bg-[#1ca2f1] text-white' : 'border text-gray-500'" class="cursor-pointer p-3 rounded flex items-center font-bold text-xs transition">
                    <span class="bg-white text-blue-500 px-1 rounded mr-2 uppercase">BKASH</span> bKash
                </div>
                <div @click="method = 'nagad'" :class="method === 'nagad' ? 'bg-[#1ca2f1] text-white' : 'border text-gray-500'" class="cursor-pointer p-3 rounded flex items-center font-bold text-xs transition">
                    <span class="bg-white text-orange-500 px-1 rounded mr-2 uppercase">NAGAD</span> Nagad
                </div>
                <div @click="method = 'rocket'" :class="method === 'rocket' ? 'bg-[#1ca2f1] text-white' : 'border text-gray-500'" class="cursor-pointer p-3 rounded flex items-center font-bold text-xs transition">
                    <span class="bg-white text-purple-500 px-1 rounded mr-2 uppercase">ROCKET</span> Rocket
                </div>
            </div>
            
            <p class="text-[11px] text-blue-500 font-bold italic">Minimum $4.545 (৳500) & Admin Fee 8%</p>

            <form action="{{ route('withdraw.store') }}" method="POST" class="space-y-6">
                @csrf
                <input type="hidden" name="method" :value="method">

                <div>
                    <label class="text-[11px] font-bold text-gray-400 uppercase block mb-2">Withdrawal Priority</label>
                    <select name="priority" x-model="priority" class="w-full border-gray-200 rounded p-2.5 text-sm text-gray-600 outline-none">
                        <option value="Normal">Normal - Free (24-48h)</option>
                        <option value="Medium">Medium Priority - $0.50 (10-18h)</option>
                        <option value="High">High Priority - $1.00 (1-6h)</option>
                    </select>
                </div>

                <div>
                    <label class="text-[11px] font-bold text-gray-400 uppercase block mb-2">Receive Account Number</label>
                    <div class="relative">
                        <span class="absolute left-3 top-3"><svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg></span>
                        <input type="text" name="account_no" placeholder="Wallet Number / ID" class="w-full pl-10 border-gray-200 rounded p-2.5 text-sm outline-none" required>
                    </div>
                </div>

                <div>
                    <label class="text-[11px] font-bold text-gray-400 uppercase block mb-2">Select Amount</label>
                    <select @change="selectedAmount = $event.target.value" name="amount" class="w-full border-gray-200 rounded p-2.5 text-sm text-gray-600 outline-none">
                        <option value="0">Select Amount</option>
                        <template x-for="item in amounts">
                            <option :value="item.usd" x-text="'$ ' + item.usd + ' = ' + item.tk + ' Tk'"></option>
                        </template>
                    </select>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="bg-gray-50 border p-2.5 rounded text-sm font-bold text-gray-400 flex items-center">
                        $ <span x-text="selectedAmount"></span>
                    </div>
                    <div class="flex">
                        <div :class="userEarnings < totalNeeded() ? 'bg-red-500' : 'bg-[#10b981]'" class="text-white px-3 flex items-center text-[10px] font-black rounded-l uppercase">
                            <span x-text="userEarnings < totalNeeded() ? 'INSUFFICIENT' : 'TOTAL COST'"></span>
                        </div>
                        <div class="flex-1 bg-gray-100 border border-gray-200 p-2.5 rounded-r text-sm font-bold text-slate-700">
                            $ <span x-text="totalNeeded()"></span>
                        </div>
                    </div>
                </div>

                <button type="submit" :disabled="selectedAmount == 0 || userEarnings < totalNeeded()" 
                        class="border-2 border-blue-500 text-blue-500 px-12 py-2 rounded font-bold text-xs uppercase hover:bg-blue-500 hover:text-white transition disabled:opacity-30">
                    Withdraw
                </button>
            </form>
        </div>

        <div class="lg:col-span-4 bg-white rounded shadow-sm border border-gray-100 p-8 text-center h-fit">
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-4">Earning Balance</p>
            <h3 class="font-bold text-slate-800">{{ auth()->user()->name }}</h3>
            <p class="text-2xl font-black text-blue-600 mt-2">$ {{ number_format(auth()->user()->earnings, 3) }}</p>
        </div>
    </div>
</div>
@endsection
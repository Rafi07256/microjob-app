@extends('layouts.app')

@section('content')
<div x-data="{ 
    step: 1, 
    titleText: '', 
    workerNeed: 5, 
    workerEarn: 0.028, 
    selectedReg: 'International', 
    selectedCatId: '', 
    showToast: true,
    calcCost() { return (this.workerNeed * this.workerEarn).toFixed(3); } 
}" class="max-w-5xl mx-auto mb-20 relative">

    <!-- TOP RIGHT POPUP MESSAGE (Toast) - পজিশন কিছুটা নিচে নামানো হয়েছে (top-24) -->
    <template x-if="showToast">
        <div class="fixed top-24 right-5 z-[9999] space-y-3 pointer-events-none">
            @if(session('success'))
                <div x-init="setTimeout(() => showToast = false, 5000)" class="bg-green-500 text-white px-6 py-4 rounded-lg shadow-2xl flex items-center border-l-8 border-green-700 animate-slide-in pointer-events-auto">
                    <span class="mr-3 text-xl">✅</span> 
                    <span class="font-bold text-sm">{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error') || $errors->any())
                <div x-init="setTimeout(() => showToast = false, 5000)" class="bg-red-500 text-white px-6 py-4 rounded-lg shadow-2xl flex items-center border-l-8 border-red-700 animate-slide-in pointer-events-auto">
                    <span class="mr-3 text-xl">❌</span> 
                    <span class="font-bold text-sm">
                        @if(session('error')) {{ session('error') }} @else Validation failed! @endif
                    </span>
                </div>
            @endif
        </div>
    </template>

    <!-- FORM BOX -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden relative z-10">
        
        <!-- STEPPER HEADER -->
        <div class="p-8 border-b bg-gray-50/50">
            <div class="flex items-center justify-between max-w-4xl mx-auto relative">
                <div class="absolute top-5 left-0 w-full h-0.5 bg-gray-200 z-0"></div>
                <div class="absolute top-5 left-0 h-0.5 bg-blue-500 z-0 transition-all duration-500" :style="'width: ' + ((step-1)*33.33) + '%'"></div>

                @foreach([1=>'Select Location', 2=>'Select Category', 3=>'Job Information', 4=>'Budget & Setting'] as $i => $label)
                <div class="relative z-10 text-center">
                    <div :class="step >= {{ $i }} ? 'bg-blue-500 text-white' : 'bg-white text-gray-400 border-2'" 
                         class="w-10 h-10 rounded-full mx-auto flex items-center justify-center font-bold text-sm transition-all duration-300 shadow-sm">
                        {{ $i }}
                    </div>
                    <p :class="step >= {{ $i }} ? 'text-blue-500 font-bold' : 'text-gray-400'" class="text-[10px] mt-2 uppercase tracking-tighter">{{ $label }}</p>
                </div>
                @endforeach
            </div>
        </div>

        <form action="{{ route('job.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <!-- Hidden inputs to carry Alpine data to Controller -->
            <input type="hidden" name="location" :value="selectedReg">
            <input type="hidden" name="category_id" :value="selectedCatId">

            <!-- STEP 1: LOCATION -->
            <div x-show="step === 1" class="p-10 animate-fade-in">
                <div class="flex flex-wrap gap-2 mb-8">
                    @foreach(['International', 'Asia', 'USA & Western', 'Africa', 'Europe West', 'Muslim Countries'] as $r)
                    <button type="button" @click="selectedReg = '{{ $r }}'"
                        :class="selectedReg === '{{ $r }}' ? 'bg-[#10b981] text-white shadow-md' : 'bg-white text-gray-600 border'"
                        class="px-4 py-1.5 rounded text-[12px] font-bold transition uppercase active:scale-95">{{ $r }}</button>
                    @endforeach
                </div>
                <div class="bg-orange-50 border border-orange-100 p-3 text-[11px] text-orange-600 font-bold rounded mb-6 italic shadow-sm">*Select countries you want to hide (optional)</div>
                <div class="grid grid-cols-3 md:grid-cols-6 gap-2">
                    @foreach(['Albania', 'Pakistan', 'India', 'USA', 'China', 'Vietnam', 'Canada', 'Egypt'] as $c)
                    <div class="border border-gray-100 bg-gray-50 p-2 text-[10px] text-gray-400 text-center rounded uppercase font-medium">{{ $c }}</div>
                    @endforeach
                </div>
            </div>

            <!-- STEP 2: CATEGORY -->
            <div x-show="step === 2" class="p-10 animate-fade-in" x-cloak>
                <div class="grid grid-cols-2 md:grid-cols-5 gap-3 mb-10">
                    @foreach($categories as $cat)
                    <button type="button" @click="selectedCatId = '{{ $cat->id }}'"
                        :class="selectedCatId == '{{ $cat->id }}' ? 'bg-[#10b981] text-white shadow-md' : 'bg-white text-gray-600 border'"
                        class="p-2.5 rounded text-[11px] font-bold transition uppercase active:scale-95 hover:border-green-400">{{ $cat->name }}</button>
                    @endforeach
                </div>
                <div class="border-t-2 border-red-500 pt-6">
                    <p class="text-[#10b981] font-bold text-xs uppercase mb-4 tracking-tighter">Select subcategory</p>
                    <button type="button" class="border border-blue-400 bg-blue-50 text-blue-600 px-4 py-2 rounded text-[11px] font-bold shadow-sm">Default Subcategory</button>
                </div>
            </div>

            <!-- STEP 3: JOB INFO -->
            <div x-show="step === 3" class="p-10 space-y-6 animate-fade-in" x-cloak>
                <div>
                    <label class="text-[#10b981] font-bold text-[13px] block mb-2 uppercase tracking-tight">• Write an accurate job Title</label>
                    <input type="text" name="title" x-model="titleText" maxlength="90" placeholder="Only English" class="w-full border-gray-200 rounded p-3 text-sm focus:ring-1 focus:ring-blue-400 outline-none">
                    <p class="text-right text-[10px] mt-1" :class="titleText.length < 10 ? 'text-red-500' : 'text-green-600'"><span x-text="titleText.length"></span> / 90 (Min 10)</p>
                </div>
                <div>
                    <label class="text-[#10b981] font-bold text-[13px] block mb-2 uppercase tracking-tight">• Task Description</label>
                    <textarea name="description" rows="5" placeholder="Step 1: Go to...&#10;Step 2: Click on..." class="w-full border-gray-200 rounded p-3 text-sm focus:ring-1 focus:ring-blue-400 outline-none"></textarea>
                </div>
                <div>
                    <label class="text-purple-700 font-bold text-[13px] block mb-2 uppercase tracking-tight">• Required proof</label>
                    <textarea name="proof" rows="3" placeholder="What should workers submit?" class="w-full border-gray-200 bg-gray-50 rounded p-3 text-sm focus:ring-1 focus:ring-purple-400 outline-none"></textarea>
                </div>
                <div>
                    <label class="text-gray-500 font-bold text-[12px] block mb-2 uppercase tracking-tight">• Thumbnail Image (Optional)</label>
                    <input type="file" name="thumbnail" class="text-xs border p-2 rounded w-full bg-gray-50 cursor-pointer">
                </div>
            </div>

            <!-- STEP 4: BUDGET -->
            <div x-show="step === 4" class="p-10 animate-fade-in" x-cloak>
                <div class="grid md:grid-cols-2 gap-10 items-start">
                    <div class="space-y-6">
                        <div class="flex justify-between items-center bg-gray-50 p-3 rounded-lg border border-gray-100">
                            <label class="text-[#10b981] font-bold text-xs uppercase tracking-tighter">Worker Need</label>
                            <input type="number" x-model="workerNeed" name="worker_limit" class="border-gray-300 rounded p-1 w-32 text-sm text-center font-bold">
                        </div>
                        <div class="flex justify-between items-center bg-gray-50 p-3 rounded-lg border border-gray-100">
                            <label class="text-[#10b981] font-bold text-xs uppercase tracking-tighter">Each worker Earn (USD)</label>
                            <input type="number" x-model="workerEarn" step="0.001" name="reward" class="border-gray-300 rounded p-1 w-32 text-sm text-center font-bold">
                        </div>
                    </div>
                    
                    <div class="bg-white border-2 border-gray-100 rounded-2xl p-8 text-center shadow-lg">
                        <h4 class="font-bold text-xs text-gray-500 uppercase mb-4 tracking-tighter">Estimated Job Cost</h4>
                        <div class="bg-red-50 border border-red-100 p-6 rounded-xl flex items-center justify-center">
                            <span class="text-gray-400 mr-1 text-lg">$</span>
                            <span class="text-4xl font-black text-red-500 tracking-tighter" x-text="calcCost()"></span>
                        </div>
                        <p class="text-red-500 text-[10px] font-bold mt-4 uppercase tracking-widest">Minimum spend is $0.80</p>
                    </div>
                </div>
            </div>

            <!-- NAVIGATION BUTTONS -->
            <div class="p-6 border-t bg-gray-50/50 flex justify-end gap-3">
                <button type="button" x-show="step > 1" @click="step--" class="bg-gray-500 text-white px-8 py-2 rounded text-[11px] font-bold uppercase transition hover:bg-gray-600 shadow-sm">Back</button>
                <button type="button" x-show="step < 4" @click="step++" class="bg-blue-500 text-white px-8 py-2 rounded text-[11px] font-bold uppercase transition hover:bg-blue-600 shadow-sm">Next</button>
                <button type="submit" x-show="step === 4" 
                    :disabled="calcCost() < 0.80 || !selectedCatId || titleText.length < 10"
                    :class="calcCost() >= 0.80 && selectedCatId && titleText.length >= 10 ? 'bg-[#10b981] hover:bg-green-600 cursor-pointer' : 'bg-gray-300 cursor-not-allowed'"
                    class="text-white px-12 py-2 rounded text-[11px] font-bold uppercase transition shadow-md">Submit Job</button>
            </div>
        </form>
    </div>
</div>

<style>
    [x-cloak] { display: none !important; }
    .animate-fade-in { animation: fadeIn 0.3s ease-out; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(5px); } to { opacity: 1; transform: translateY(0); } }
    
    /* Toast Slide-In Animation */
    .animate-slide-in { animation: slideIn 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); }
    @keyframes slideIn { 
        from { transform: translateX(120%); opacity: 0; } 
        to { transform: translateX(0); opacity: 1; } 
    }
</style>
@endsection
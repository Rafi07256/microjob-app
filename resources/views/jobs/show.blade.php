@extends('layouts.app')

@section('content')
<div x-data="{ reportModal: false, imageUrl: null }" class="max-w-7xl mx-auto py-6 px-4 space-y-6 font-sans">
    
    <!-- গ্রিড লেআউট: বামে মেইন কন্টেন্ট, ডানে বায়ার প্রোফাইল -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
        
        <!-- বাম পাশের অংশ -->
        <div class="lg:col-span-8 space-y-4">
            
            <!-- ১. প্রগ্রেস এবং আর্নিং বার -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="bg-white p-4 rounded-md shadow-sm border border-gray-100 flex items-center justify-between">
                    <div class="flex-1">
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-tighter">DONE</p>
                        <h3 class="text-[18px] font-bold text-slate-700 leading-none mt-1">
                            {{ $job->submissions_count }} of {{ $job->worker_limit }}
                        </h3>
                        <div class="w-full bg-gray-100 h-[4px] mt-3 rounded-full overflow-hidden">
                            <div class="bg-green-500 h-full transition-all duration-500" 
                                 style="width: {{ ($job->worker_limit > 0) ? ($job->submissions_count / $job->worker_limit) * 100 : 0 }}%"></div>
                        </div>
                    </div>
                    <div class="ml-4 bg-[#2ecc71] text-white w-10 h-10 rounded-full flex items-center justify-center shadow-sm font-bold text-xl">✓</div>
                </div>

                <div class="bg-white p-4 rounded-md shadow-sm border border-gray-100 flex flex-col items-center justify-center">
                    <h2 class="text-blue-600 font-bold text-[16px] uppercase tracking-tight">
                        YOU CAN EARN <span class="text-green-600 ml-1 text-xl font-black">{{ number_format($job->reward, 3) }}</span>
                    </h2>
                </div>
            </div>

            <!-- ২. সতর্ক বার্তা (Bengali Warning) -->
            <div class="bg-white p-5 rounded-md border border-gray-100 shadow-sm leading-relaxed">
                <p class="text-[12.5px] text-gray-600 text-justify">
                    <span class="text-red-500 font-bold border-b border-red-500 pb-0.5">সতর্ক বার্তা : :</span> 
                    ওয়ার্ক আপ জব জুয়া/বাজি সমর্থন করে না। এতে আপনার সম্পত্তির ক্ষতি হতে পারে। বাজি প্রতিযোগিতায় আপনার টাকা খরচ করবেন না দয়া করে এবং ধর্মীয় দৃষ্টিকোণ থেকে এটা নিষিদ্ধ। তাই একটি বিনীত অনুরোধ অনুগ্রহ করে বেটিং সাইট ব্যবহার করার থেকে দূরত্ব বজায় রাখুন।
                </p>
            </div>

            <!-- ৩. স্ক্রলিং সতর্কবাণী (Marquee) -->
            <div class="bg-white p-2 rounded border border-gray-100 shadow-sm overflow-hidden">
                <div class="whitespace-nowrap animate-marquee">
                    <span class="text-red-600 font-bold text-[10px] uppercase tracking-wider">
                        Warning : Do not submit Fake prove or Group Work . If you Submit Fake Proof or Group Work then your Account will be permanently Ban. ——— 
                        Warning : Do not submit Fake prove or Group Work . If you Submit Fake Proof or Group Work then your Account will be permanently Ban.
                    </span>
                </div>
            </div>

            <!-- ৪. জব টাইটেল এবং হাইড বাটন -->
            <div class="bg-white p-5 rounded-md border border-gray-100 shadow-sm flex justify-between items-center">
                <h2 class="font-bold text-slate-800 text-[16px] flex items-center uppercase tracking-tight">
                    <span class="text-green-500 mr-2 text-xl">🔰</span> {{ $job->title }}
                </h2>
                <form action="{{ route('job.hide', $job->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="border border-pink-500 text-pink-500 text-[10px] font-bold px-4 py-1.5 rounded hover:bg-pink-50 transition">Hide</button>
                </form>
            </div>

            <!-- ৫. মেটা ইনফো (ID, Location, Category, Date) -->
            <div class="bg-white p-5 rounded-md border border-gray-100 shadow-sm grid grid-cols-2 gap-y-4 text-[11px] font-bold text-gray-500">
                <div class="flex items-center space-x-2 uppercase"> <span class="text-green-500 text-sm">💰</span> Job ID: {{ $job->id }}</div>
                <div class="flex items-center space-x-2 uppercase"> 🌐 Location: {{ $job->location }}</div>
                <div class="flex items-center space-x-2 uppercase"> ⚙️ Category: {{ $job->category->name ?? 'N/A' }}</div>
                <div class="flex items-center space-x-2 lowercase font-normal italic">Last Updated: {{ $job->updated_at->format('Y-m-d H:i:s') }}</div>
            </div>

            <!-- ৬. জব পিকচার (Thumbnail) -->
            <div class="bg-white rounded-md border border-gray-100 shadow-sm overflow-hidden p-2">
                @if($job->thumbnail)
                    <img src="{{ asset('storage/' . $job->thumbnail) }}" class="w-full h-auto rounded border shadow-inner">
                @else
                    <div class="py-24 text-center bg-gray-50 text-gray-300 font-bold uppercase text-[10px] tracking-widest italic">Work Screenshot Not Provided</div>
                @endif
            </div>

            <!-- ৭. কাজের বর্ণনা (What is expected from workers?) -->
            <div class="bg-white rounded-md border border-gray-100 shadow-sm overflow-hidden">
                <div class="p-4 bg-gray-50/50 border-b flex items-center">
                    <h3 class="text-blue-600 font-bold text-xs uppercase tracking-tight flex items-center">
                        <span class="mr-2 text-sm">☰</span> What is expected from workers?
                    </h3>
                </div>
                <div class="p-8 text-[14px] text-gray-700 leading-relaxed bg-white">
                    <!-- জবের ডেসক্রিপশন এখানে সুন্দরভাবে লাইন ব্রেকসহ দেখাবে -->
                    <div class="whitespace-pre-line">{{ $job->description }}</div>
                </div>
                <div class="p-4 border-t flex justify-end">
                    <button @click="reportModal = true" class="border border-red-500 text-red-500 text-[10px] px-5 py-1 rounded font-bold hover:bg-red-50 transition">Report</button>
                </div>
            </div>

            <!-- ৮. কাজের প্রুফ (Required proof) -->
            <div class="bg-white rounded-md border border-gray-100 shadow-sm overflow-hidden">
                <div class="p-4 bg-white border-b">
                    <h3 class="text-purple-700 font-bold text-xs uppercase tracking-tight">REQUIRED PROOF THAT TASK WAS FINISHED?</h3>
                </div>
                <div class="p-8 text-[14px] text-gray-700 leading-relaxed font-semibold italic">
                    {{ $job->proof }}
                </div>
            </div>

            <!-- ৯. সাবমিশন ফর্ম -->
            <form action="{{ route('job.submit', $job->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4 pb-10">
                @csrf
                <div class="bg-white rounded-md border border-gray-100 shadow-sm overflow-hidden">
                    <div class="p-4 flex justify-between items-center border-b">
                        <h3 class="text-blue-600 font-bold text-xs uppercase tracking-tight">SUBMIT REQUIRED WORK PROVE ↓</h3>
                    </div>
                    <div class="p-4">
                        <textarea name="proof_text" rows="8" placeholder="Enter proof text details here..." 
                                  class="w-full border-gray-200 rounded p-4 text-[13px] focus:ring-0 focus:border-blue-400 outline-none resize-none"></textarea>
                    </div>
                </div>

                <div class="bg-white rounded-md border border-gray-100 shadow-sm overflow-hidden">
                    <div class="p-4 border-b">
                        <h3 class="text-blue-600 font-bold text-xs uppercase tracking-tight flex items-center">
                            <span class="bg-slate-500 text-white w-5 h-5 rounded flex items-center justify-center text-[10px] mr-2 font-bold">#1</span>
                            UPLOAD SCREENSHOT PROVE 📄
                        </h3>
                    </div>
                    <div class="p-6">
                        <!-- ইমেজ প্রিভিউ -->
                        <template x-if="imageUrl">
                            <img :src="imageUrl" class="w-48 h-auto mb-4 rounded border-2 border-blue-100 shadow-md mx-auto object-cover">
                        </template>

                        <div class="flex items-center border border-gray-200 rounded overflow-hidden">
                            <input type="file" name="proof_image" class="hidden" id="proof_image" 
                                   @change="const file = $event.target.files[0]; imageUrl = URL.createObjectURL(file);">
                            <label for="proof_image" class="bg-gray-100 px-6 py-2.5 text-gray-500 text-xs font-bold cursor-pointer hover:bg-gray-200 flex-1 text-center transition">Browse Screenshot</label>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="bg-[#28a745] text-white px-12 py-3 rounded shadow-md hover:bg-green-600 transition flex items-center text-sm font-black uppercase tracking-wider">
                        <span class="mr-2">✓</span> Submit
                    </button>
                </div>
            </form>
        </div>

        <!-- ডান পাশের প্রোফাইল কার্ড -->
        <div class="lg:col-span-4">
            <div class="bg-white rounded-md shadow-sm border border-gray-200 p-8 text-center relative overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-[2px] bg-[#3b82f6]"></div>
                
                <div class="flex justify-center mb-6">
                    <div class="w-12 h-12 border-2 border-[#10b981] rounded-full flex items-center justify-center font-bold text-[#10b981] italic text-xl shadow-sm">W</div>
                </div>
                
                <div class="mb-8">
                    <h1 class="text-blue-950 font-black text-2xl uppercase tracking-tighter leading-none">WORK UP <span class="text-[#10b981]">JOB</span></h1>
                    <p class="text-[10px] text-[#10b981] font-bold flex items-center justify-center mt-2 uppercase tracking-tight">
                        <span class="text-base mr-1">👤</span> Small Gigs. Big Results.
                    </p>
                </div>

                <div class="relative inline-block">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($job->user->name) }}&background=0D8ABC&color=fff&size=128" 
                         class="w-24 h-24 rounded-full mx-auto border-4 border-white shadow-md">
                </div>

                <h2 class="mt-4 font-bold text-[17px] text-slate-800 leading-tight uppercase tracking-tight">{{ $job->user->name }}</h2>
                <div class="mt-1 space-y-1">
                    <p class="text-blue-600 text-[11px] font-bold italic">View Profile <span class="text-gray-400 font-normal ml-1">I am offline</span></p>
                    <p class="text-[9px] text-gray-400 bg-gray-50 rounded-full px-4 py-0.5 inline-block font-bold border border-gray-100">0 Reviews (0)</p>
                </div>
                
                <div class="mt-6 space-y-2 pt-6 border-t">
                    <p class="text-[11px] text-gray-400 font-bold uppercase">Since {{ $job->user->created_at->format('d M y') }}</p>
                    <p class="text-slate-800 font-black text-xs uppercase italic tracking-tight">User ID: {{ $job->user->id }}</p>
                    <p class="text-xs text-gray-500 font-bold flex items-center justify-center uppercase tracking-widest font-mono">🌐 BD</p>
                </div>
                
                <button class="mt-8 w-full bg-[#2563eb] text-white py-2.5 rounded-md font-bold text-[11px] uppercase shadow-sm hover:bg-blue-700 transition">Manage Profile</button>
            </div>
        </div>

    </div>

    <!-- ১০. রিপোর্ট মোডাল (Popup Form) -->
    <div x-show="reportModal" x-cloak class="fixed inset-0 z-[10000] flex items-center justify-center bg-black/60 backdrop-blur-sm p-4">
        <div class="bg-white rounded-lg shadow-2xl w-full max-w-2xl overflow-hidden animate-fade-in">
            <div class="p-4 border-b flex justify-between items-center bg-white">
                <h3 class="font-bold text-slate-800 text-sm">Report This Job</h3>
                <button @click="reportModal = false" class="text-gray-400 text-2xl">&times;</button>
            </div>
            <form action="{{ route('job.report', $job->id) }}" method="POST" class="p-8 space-y-4">
                @csrf
                <p class="text-gray-400 text-xs font-medium">Do you have any issue/problem with this job? Write down below about your problem/reason</p>
                <div>
                    <label class="text-[#1e2d4d] font-bold text-xs block mb-2 uppercase tracking-tight">Describe your issue/reason</label>
                    <textarea name="reason" rows="4" placeholder="Write your reason here..." class="w-full border-gray-200 rounded p-4 text-sm focus:ring-1 focus:ring-blue-400 outline-none" required></textarea>
                </div>
                <div class="flex space-x-2 pt-4">
                    <button type="submit" class="bg-[#2563eb] text-white px-8 py-2 rounded font-bold text-xs shadow-md">Submit Report</button>
                    <button type="button" @click="reportModal = false" class="bg-[#ff4757] text-white px-8 py-2 rounded font-bold text-xs shadow-md">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    /* Marquee Scrolling Warning */
    .animate-marquee {
        display: inline-block;
        animation: marquee 20s linear infinite;
    }
    @keyframes marquee {
        from { transform: translateX(100%); }
        to { transform: translateX(-100%); }
    }
    
    [x-cloak] { display: none !important; }
    
    .animate-fade-in { animation: fadeIn 0.3s ease-out; }
    @keyframes fadeIn { from { opacity: 0; transform: scale(0.95); } to { opacity: 1; transform: scale(1); } }
    
    body { background-color: #f8fafc; }
</style>
@endsection
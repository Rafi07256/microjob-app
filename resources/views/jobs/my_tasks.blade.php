@extends('layouts.app')

@section('content')
<div x-data="{ reportModal: false, reportJobId: null }" class="max-w-7xl mx-auto py-6 px-4 relative">
    
    <!-- ১. টপ ব্লু বর্ডার স্ক্রলিং বক্স -->
    <div class="bg-white border border-blue-600 rounded-md p-2 mb-6 overflow-hidden">
        <div class="whitespace-nowrap animate-marquee">
            <span class="text-green-600 font-bold text-[13px]">
                Hello, each task may take up to 72 hours for rating, so please be patient. Use appropriate and respectful language in job reports. If payment is not received within 96 hours, you may file a report. Any use of offensive language or premature reporting will result in a ban. Thank you.
            </span>
        </div>
    </div>

    <!-- ২. মেইন টেবিল কার্ড -->
    <div class="bg-white rounded shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-4 border-b">
            <h2 class="text-lg font-bold text-slate-700">My Works</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr class="text-[10px] font-black text-gray-400 uppercase tracking-widest">
                        <th class="p-4">Task Name ↕</th>
                        <th class="p-4">Status ↕</th>
                        <th class="p-4">Earned ↕</th>
                        <th class="p-4">Action</th>
                        <th class="p-4">Date ↕</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($submissions as $sub)
                    <tr class="text-[13px] text-gray-600 hover:bg-gray-50 transition">
                        <!-- কলাম ১: টাস্ক নেম -->
                        <td class="p-4 font-semibold text-slate-700">{{ $sub->job->title }}</td>
                        
                        <!-- কলাম ২: স্ট্যাটাস -->
                        <td class="p-4">
                            @if($sub->status == 'approved')
                                <span class="text-green-500 font-bold flex items-center">
                                    <span class="w-1.5 h-1.5 bg-green-500 rounded-full mr-2"></span> Approved
                                </span>
                            @elseif($sub->status == 'pending')
                                <span class="text-orange-400 font-bold flex items-center">
                                    <span class="w-1.5 h-1.5 bg-orange-400 rounded-full mr-2"></span> Pending
                                </span>
                            @else
                                <span class="text-red-500 font-bold flex items-center">
                                    <span class="w-1.5 h-1.5 bg-red-500 rounded-full mr-2"></span> Rejected
                                </span>
                            @endif
                        </td>

                        <!-- কলাম ৩: আর্নড -->
                        <td class="p-4 font-bold text-slate-800">
                            ${{ number_format($sub->job->reward, 3) }}
                        </td>

                        <!-- কলাম ৪: অ্যাকশন (রিপোর্ট বাটন) -->
                        <td class="p-4">
                            <button @click="reportModal = true; reportJobId = {{ $sub->job->id }}" 
                                    class="bg-[#f43f5e] text-white px-5 py-1.5 rounded-md font-bold text-[11px] shadow-sm hover:bg-red-600 transition">
                                Report
                            </button>
                        </td>

                        <!-- কলাম ৫: ডেট -->
                        <td class="p-4 text-gray-400 font-medium">
                            {{ $sub->created_at->format('Y-m-d H:i:s') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="p-10 text-center text-gray-400 italic">No tasks found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- ৩. রিপোর্ট পপআপ (Report This Job Modal) -->
    <div x-show="reportModal" x-cloak class="fixed inset-0 z-[10000] flex items-center justify-center bg-black/50 backdrop-blur-sm p-4">
        <div @click.away="reportModal = false" class="bg-white rounded-lg shadow-2xl w-full max-w-2xl overflow-hidden animate-fade-in">
            <!-- Modal Header -->
            <div class="p-4 border-b bg-white">
                <h3 class="font-bold text-[#1e2d4d] text-base font-sans uppercase tracking-tight">Report This Job</h3>
            </div>
            
            <!-- Modal Body -->
            <div class="p-8">
                <p class="text-gray-400 text-[13px] mb-6 leading-relaxed">
                    Do you have any issue/problem with this job? <br> Write down below about your problem/reason
                </p>

                <form :action="'/report-task/' + reportJobId" method="POST" class="space-y-6">
                    @csrf
                    <div>
                        <label class="text-[#1e2d4d] font-bold text-[13px] block mb-2 uppercase tracking-tighter">Describe your issue/reason</label>
                        <textarea name="reason" rows="4" placeholder="Write your reason here..." 
                                  class="w-full border-gray-200 rounded p-4 text-sm focus:ring-1 focus:ring-blue-400 outline-none resize-none" required></textarea>
                    </div>

                    <div class="flex space-x-3">
                        <button type="submit" class="bg-[#2563eb] text-white px-8 py-2.5 rounded font-bold text-xs shadow hover:bg-blue-700 transition">
                            Submit Report
                        </button>
                        <button type="button" @click="reportModal = false" class="bg-[#ff4757] text-white px-8 py-2.5 rounded font-bold text-xs shadow hover:bg-red-600 transition">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <p class="text-[11px] text-gray-400 mt-6 font-medium italic">
        Note: 30 Day older Completed Job will get deleted. So your submitted work also delete with that job.
    </p>
</div>

<style>
    /* Marquee Animation */
    .animate-marquee {
        display: inline-block;
        animation: marquee 25s linear infinite;
        padding-left: 100%;
    }
    @keyframes marquee {
        0% { transform: translateX(0); }
        100% { transform: translateX(-100%); }
    }
    
    [x-cloak] { display: none !important; }
    
    .animate-fade-in { animation: fadeIn 0.3s ease-out; }
    @keyframes fadeIn { from { opacity: 0; transform: scale(0.95); } to { opacity: 1; transform: scale(1); } }
</style>
@endsection
@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto py-6 px-4" x-data="spinWheel()">
    
    <!-- ১. টপ গ্রিন বার -->
    <div class="bg-[#dcfce7] text-[#16a34a] text-center py-3 rounded-t-lg font-bold text-xl border border-green-200 shadow-sm uppercase tracking-wider">
        Your today's spin <span x-text="spinsDone"></span>
    </div>

    <!-- ২. মেইন গেম এরিয়া -->
    <div class="bg-white rounded-b-lg shadow-md border border-gray-100 p-10 flex flex-col items-center min-h-[550px] relative overflow-hidden">
        
        <!-- চাকার উপরের লাল নির্দেশক (Pointer) -->
        <div class="relative z-50 mb-[-10px]">
            <div class="w-0 h-0 border-l-[15px] border-l-transparent border-r-[15px] border-r-transparent border-t-[25px] border-t-red-600 drop-shadow-md"></div>
        </div>

        <!-- স্পিন হুইল কন্টেইনার -->
        <div class="relative w-72 h-72 md:w-80 md:h-80 mt-4">
            <!-- চাকা (৬টি স্লাইস) -->
            <div id="wheel" class="w-full h-full rounded-full border-[10px] border-white shadow-2xl relative transition-all overflow-hidden"
                 style="background: conic-gradient(
                    #ff2e63 0deg 60deg, 
                    #d35400 60deg 120deg, 
                    #ff2e63 120deg 180deg, 
                    #ff8c00 180deg 240deg, 
                    #ff2e63 240deg 300deg, 
                    #4caf50 300deg 360deg
                 );">
                
                <!-- চাকার ভেতরের টেক্সট (SVG - এখন পরিষ্কার দেখা যাবে) -->
                <svg class="absolute inset-0 w-full h-full" viewBox="0 0 100 100">
                    <!-- স্লাইস ০: $0.001 -->
                    <text x="50" y="20" fill="white" font-size="4" font-weight="900" text-anchor="middle" transform="rotate(30, 50, 50)">0.001</text>
                    <!-- স্লাইস ১: $0.002 -->
                    <text x="50" y="20" fill="white" font-size="4" font-weight="900" text-anchor="middle" transform="rotate(90, 50, 50)">0.002</text>
                    <!-- স্লাইস ২: $0.001 -->
                    <text x="50" y="20" fill="white" font-size="4" font-weight="900" text-anchor="middle" transform="rotate(150, 50, 50)">0.001</text>
                    <!-- স্লাইস ৩: $0.003 -->
                    <text x="50" y="20" fill="white" font-size="4" font-weight="900" text-anchor="middle" transform="rotate(210, 50, 50)">0.003</text>
                    <!-- স্লাইস ৪: $0.001 -->
                    <text x="50" y="20" fill="white" font-size="4" font-weight="900" text-anchor="middle" transform="rotate(270, 50, 50)">0.001</text>
                    <!-- স্লাইস ৫: $0.001 -->
                    <text x="50" y="20" fill="white" font-size="4" font-weight="900" text-anchor="middle" transform="rotate(330, 50, 50)">0.001</text>
                </svg>
            </div>

            <!-- মাঝখানের SPIN বাটন (স্থির) -->
            <div class="absolute inset-0 flex items-center justify-center pointer-events-none z-40">
                <div class="w-16 h-16 md:w-20 md:h-20 bg-white rounded-full shadow-2xl flex items-center justify-center border-4 border-[#d35400]">
                    <span class="text-[#d35400] font-black text-sm md:text-lg tracking-tighter">SPIN</span>
                </div>
            </div>
        </div>

        <!-- ৩. স্টার্ট বাটন -->
        <div class="mt-12">
            <button @click="startPlay()" :disabled="spinning"
                    :class="spinning ? 'bg-gray-400 cursor-not-allowed' : 'bg-[#10b981] hover:bg-green-600 active:scale-95 shadow-lg'"
                    class="text-white px-20 py-3 rounded-md font-bold text-sm uppercase tracking-widest transition-all duration-300">
                <span x-show="!spinning">Start Play</span>
                <span x-show="spinning" class="flex items-center">
                    Spinning...
                </span>
            </button>
        </div>

    </div>
</div>

<script>
function spinWheel() {
    return {
        spinsDone: {{ $spins_done }},
        spinning: false,
        currentRotation: 0,
        async startPlay() {
            if (this.spinning) return;
            
            try {
                // ১. সার্ভার থেকে Rigged রেজাল্ট আনা
                const response = await fetch('{{ route('play.spin') }}', {
                    method: 'POST',
                    headers: { 
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json'
                    }
                });
                const data = await response.json();

                if (!data.success) {
                    alert(data.message);
                    return;
                }

                this.spinning = true;
                
                // ২. চাকা ঘোরানোর লজিক ( stop at index 0, 2, or 4 )
                // চাকা অন্তত ১৫ বার ঘুরবে (৩৬০*১৫ = ৫৪০০)
                // প্রতিটি স্লাইস ৬০ ডিগ্রি।
                const extraDegree = (360 - (data.index * 60)); 
                const totalRotate = this.currentRotation + 5400 + extraDegree;
                
                const wheel = document.getElementById('wheel');
                
                // ৭ সেকেন্ড প্রফেশনাল এনিমেশন
                wheel.style.transition = "transform 7s cubic-bezier(0.15, 0, 0.15, 1)";
                wheel.style.transform = `rotate(${totalRotate}deg)`;
                
                this.currentRotation = totalRotate;

                // ৩. এনিমেশন শেষ হলে এলার্ট
                setTimeout(() => {
                    this.spinning = false;
                    this.spinsDone = data.spins_left;
                    alert('Congratulations! You won $' + data.amount);
                    window.location.reload(); // ব্যালেন্স আপডেট করার জন্য
                }, 7200);

            } catch (error) {
                alert('Connection error. Please try again.');
                this.spinning = false;
            }
        }
    }
}
</script>

<style>
    [x-cloak] { display: none !important; }
    body { background-color: #f1f5f9; }
    /* চাকার টেক্সট যেন পড়া যায় */
    text {
        text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
        user-select: none;
    }
</style>
@endsection
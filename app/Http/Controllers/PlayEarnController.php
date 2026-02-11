<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PlayEarnController extends Controller
{
    /**
     * স্পিন পেজ ওপেন করার ফাংশন
     */
    public function index()
    {
        $user = Auth::user();

        // ১. চেক করা হচ্ছে নতুন দিন শুরু হয়েছে কি না। 
        // যদি আজকের তারিখ ইউজারের শেষ স্পিন করার তারিখের সাথে না মিলে, তবে স্পিন রিসেট হবে।
        if ($user->last_spin_date != Carbon::today()->toDateString()) {
            $user->daily_spins = 0;
            $user->last_spin_date = Carbon::today();
            $user->save();
        }

        return view('play.index', ['spins_done' => $user->daily_spins]);
    }

    /**
     * স্পিন করার মূল লজিক (Rigged Logic 😎)
     */
    public function spin(Request $request)
    {
        $user = User::find(Auth::id());
        $limit = 10; // প্রতিদিন সর্বোচ্চ ১০টি স্পিন দেওয়া যাবে

        // ২. ডেইলি লিমিট চেক
        if ($user->daily_spins >= $limit) {
            return response()->json([
                'success' => false, 
                'message' => 'Your daily limit is over! Please try again tomorrow.'
            ]);
        }

        /**
         * চাকা ঘোরার লজিক (Rigged System):
         * আপনার ব্লেড ফাইলের চাকাটিতে ৬টি স্লাইস আছে (প্রতিটি ৬০ ডিগ্রি)।
         * ইনডেক্স ০, ২, ৪ এ আছে $0.001
         * ইনডেক্স ১, ৩, ৫ এ আছে বেশি টাকা।
         * আমরা শুধু ০, ২, বা ৪ থেকে র‍্যান্ডমলি একটা বেছে নিবো যাতে ইউজার সবসময় ০.০০১ পায়।
         */
        $safeIndices = [0, 2, 4]; 
        $randIndex = $safeIndices[array_rand($safeIndices)];
        $winAmount = 0.001; 

        // ৩. ইউজারের আর্নিং এবং স্পিন সংখ্যা ডাটাবেসে আপডেট করা
        $user->earnings = (float)$user->earnings + $winAmount;
        $user->daily_spins = $user->daily_spins + 1;
        $user->save();

        // ৪. ফ্রন্টএন্ডে রেজাল্ট পাঠানো
        return response()->json([
            'success' => true,
            'index' => $randIndex, // চাকা কোন পজিশনে থামবে
            'amount' => number_format($winAmount, 3),
            'spins_left' => $user->daily_spins
        ]);
    }
}
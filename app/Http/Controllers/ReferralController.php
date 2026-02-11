<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class ReferralController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        // আপনার রেফারেলে কতজন জয়েন করেছে তার সংখ্যা
        $referCount = User::where('referred_by', $user->id)->count();
        
        // অ্যাফিলিয়েট লিঙ্ক তৈরি করা
        $affiliateLink = url('/register') . '?ref=' . $user->id;

        return view('referral.share_earn', compact('referCount', 'affiliateLink'));
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Withdrawal;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class WithdrawalController extends Controller
{
    /**
     * ওয়ালেট/উইথড্র পেজ দেখানোর ফাংশন
     */
    public function index()
    {
        return view('wallet.index');
    }

    /**
     * উইথড্র ডাটা সেভ করার ফাংশন (৮% ফি এবং প্রায়োরিটি ফি সহ)
     */
    public function store(Request $request) {
    $user = \App\Models\User::find(auth()->id());
    
    // ১. ভ্যালিডেশন (৫০০ টাকার সমপরিমাণ ডলার ৪.৫৪৫)
    $request->validate([
        'method' => 'required',
        'priority' => 'required',
        'amount' => 'required|numeric|min:4.545', 
        'account_no' => 'required',
    ]);

    // ২. ফি ক্যালকুলেশন
    $priorityFees = ['Normal' => 0, 'Medium' => 0.50, 'High' => 1.00];
    $pFee = $priorityFees[$request->priority] ?? 0;
    $adminFee = $request->amount * 0.08; 
    
    $totalDeduction = $request->amount + $adminFee + $pFee;

    // ৩. ব্যালেন্স চেক
    if ($user->earnings < $totalDeduction) {
        return back()->with('error', 'Insufficient balance including fees! Total needed: $' . number_format($totalDeduction, 3));
    }

    // ৪. ডাটা সেভ
    \App\Models\Withdrawal::create([
        'user_id' => $user->id,
        'method' => $request->method,
        'priority' => $request->priority,
        'amount' => $request->amount,
        'account_no' => $request->account_no,
        'status' => 'pending',
    ]);

    $user->earnings -= $totalDeduction;
    $user->save();

    return back()->with('success', 'Withdrawal request submitted! Total deducted: $' . number_format($totalDeduction, 3));
}
}
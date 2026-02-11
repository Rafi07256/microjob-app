<?php

namespace App\Http\Controllers; // এই লাইনটি ঠিক এইভাবে থাকতে হবে

use Illuminate\Http\Request;
use App\Models\Deposit;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller; // এটিও যোগ করুন

class DepositController extends Controller
{
    public function index()
    {
        return view('deposit.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'method' => 'required',
            'amount' => 'required|numeric|min:0.01',
            'account_no' => 'required',
            'transaction_id' => 'required|unique:deposits,transaction_id',
        ]);

        Deposit::create([
            'user_id' => Auth::id(),
            'method' => $request->method,
            'amount' => $request->amount,
            'account_no' => $request->account_no,
            'transaction_id' => $request->transaction_id,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Deposit request submitted successfully!');
    }

    public function depositHistory()
{
    // ইউজারের করা সব ডিপোজিট রেকর্ড নিয়ে আসা
    $deposits = \App\Models\Deposit::where('user_id', auth()->id())
                ->latest()
                ->get();

    return view('transactions.deposit_history', compact('deposits'));
}
}
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Job;

class AdminController extends Controller
{
    /**
     * অ্যাডমিন ড্যাশবোর্ড
     */
    public function index()
    {
        $stats = [
            'total_users'    => User::count(),
            'total_jobs'     => Job::count(),
            'pending_jobs'   => Job::where('status', 'pending')->count(),
            'total_earnings' => User::sum('earnings'),
        ];

        $recentUsers = User::latest()->take(5)->get();
        
        // পেন্ডিং জবগুলো ইউজার ইনফোসহ নিয়ে আসা
        $pendingJobs = Job::with('user')->where('status', 'pending')->latest()->get();

        return view('admin.dashboard', compact('stats', 'recentUsers', 'pendingJobs'));
    }

    /**
     * জব অ্যাপ্রুভ করা
     */
    public function approveJob($id)
    {
        $job = Job::findOrFail($id);
        $job->status = 'active'; // স্ট্যাটাস একটিভ করা হলো
        $job->save();

        return back()->with('success', 'Job approved successfully! Now it is visible to workers.');
    }

    /**
     * জব রিজেক্ট করা
     */
    public function rejectJob($id)
    {
        $job = Job::findOrFail($id);
        
        // রিজেক্ট করলে বায়ারের টাকা ফেরত দেওয়া
        $buyer = User::find($job->user_id);
        $totalCost = $job->reward * $job->worker_limit;
        $buyer->deposit += $totalCost;
        $buyer->save();

        $job->delete(); // ডাটাবেস থেকে ডিলিট করে দেওয়া হলো

        return back()->with('error', 'Job rejected and funds returned to buyer.');
    }

    public function pendingJobs()
{
    // শুধুমাত্র পেন্ডিং জবগুলো ডাটাবেস থেকে নিয়ে আসবে
    $jobs = \App\Models\Job::with(['user', 'category'])
            ->where('status', 'pending')
            ->latest()
            ->paginate(15);

    return view('admin.jobs.pending', compact('jobs'));
}

// ফাইলটির ভেতর এই ফাংশনগুলো যোগ করুন

public function pendingDeposits()
{
    $deposits = \App\Models\Deposit::with('user')
                ->where('status', 'pending')
                ->latest()
                ->paginate(15);
    return view('admin.deposits.pending', compact('deposits'));
}

public function approveDeposit($id)
{
    $deposit = \App\Models\Deposit::findOrFail($id);
    $user = \App\Models\User::find($deposit->user_id);

    // ১. ইউজারের ডিপোজিট ব্যালেন্সে টাকা যোগ করা
    $user->deposit += $deposit->amount;
    $user->save();

    // ২. ডিপোজিট রিকোয়েস্ট অ্যাপ্রুভ করা
    $deposit->status = 'approved';
    $deposit->save();

    return back()->with('success', 'Deposit approved! Balance added to user account.');
}

public function rejectDeposit($id)
{
    $deposit = \App\Models\Deposit::findOrFail($id);
    $deposit->status = 'rejected';
    $deposit->save();

    return back()->with('error', 'Deposit request rejected.');
}

public function settings() {
    $siteName = \App\Models\Setting::where('key', 'site_name')->first();
    return view('admin.settings', compact('siteName'));
}

public function updateSettings(Request $request) {
    $request->validate(['site_name' => 'required']);

    // ডাটাবেসে আপডেট বা তৈরি করা
    \App\Models\Setting::updateOrCreate(
        ['key' => 'site_name'],
        ['value' => $request->site_name]
    );

    return back()->with('success', 'Website name updated successfully!');
}

public function viewReports() {
    $reports = \App\Models\TaskReport::with(['user', 'job'])->latest()->paginate(20);
    return view('admin.reports', compact('reports'));
}

public function pendingWithdrawals()
{
    $withdrawals = \App\Models\Withdrawal::with('user')
                    ->where('status', 'pending')
                    ->latest()
                    ->get();
    return view('admin.withdrawals.pending', compact('withdrawals'));
}

public function approveWithdrawal($id)
{
    $withdrawal = \App\Models\Withdrawal::findOrFail($id);
    $withdrawal->status = 'approved';
    $withdrawal->save();

    return back()->with('success', 'Withdrawal request marked as approved!');
}

public function rejectWithdrawal($id)
{
    $withdrawal = \App\Models\Withdrawal::findOrFail($id);
    
    // রিজেক্ট করলে ইউজারের টাকা ফেরত দেওয়া
    $user = \App\Models\User::find($withdrawal->user_id);
    // নোট: ইউজার যখন উইথড্র দিয়েছিল তখন আমরা ফি-সহ টাকা কেটেছিলাম। 
    // আপনি চাইলে শুধু উইথড্র অ্যামাউন্ট অথবা ফি-সহ পুরো টাকা ফেরত দিতে পারেন।
    // এখানে আমরা ৮% ফি সহ ফেরত দিচ্ছি (একটি আনুমানিক হিসাব):
    $refundAmount = $withdrawal->amount * 1.08; 
    $user->earnings += $refundAmount;
    $user->save();

    $withdrawal->status = 'rejected';
    $withdrawal->save();

    return back()->with('error', 'Withdrawal rejected and funds returned to user.');
}

// ফাইলে এই ফাংশনগুলো যোগ করুন

public function users(Request $request)
{
    $query = User::query();

    // সার্চ লজিক (নাম বা ইমেইল দিয়ে খোঁজা)
    if ($request->filled('search')) {
        $query->where('name', 'like', '%' . $request->search . '%')
              ->orWhere('email', 'like', '%' . $request->search . '%')
              ->orWhere('id', $request->search);
    }

    $users = $query->latest()->paginate(20);
    return view('admin.users.index', compact('users'));
}

public function toggleUserStatus($id)
{
    $user = User::findOrFail($id);
    $user->is_admin = !$user->is_admin; // এখানে আপনি চাইলে 'is_banned' কলাম ব্যবহার করতে পারেন
    // যদি আপনি আলাদা banned কলাম না করে থাকেন, তবে ইউজারকে একটিভ/ইনএকটিভ করার লজিক এখানে হবে
    $user->save();

    return back()->with('success', 'User status updated!');
}

public function updateUserBalance(Request $request, $id)
{
    $request->validate([
        'earnings' => 'required|numeric',
        'deposit' => 'required|numeric',
    ]);

    $user = User::findOrFail($id);
    $user->update([
        'earnings' => $request->earnings,
        'deposit' => $request->deposit,
    ]);

    return back()->with('success', 'User balance updated successfully!');
}

// এই ফাংশনগুলো আপনার AdminController এ যোগ করুন

public function allJobs(Request $request)
{
    $query = \App\Models\Job::with(['user', 'category']);

    // সার্চ লজিক (টাইটেল দিয়ে খোঁজা)
    if ($request->filled('search')) {
        $query->where('title', 'like', '%' . $request->search . '%');
    }

    $jobs = $query->latest()->paginate(20);
    return view('admin.jobs.index', compact('jobs'));
}

public function deleteJob($id)
{
    $job = \App\Models\Job::findOrFail($id);
    
    // নোট: জব ডিলিট করলে যদি বায়ারকে টাকা ফেরত দিতে চান তবে এখানে লজিক দিতে পারেন। 
    // আপাতত সরাসরি ডিলিট করার কোড দেওয়া হলো:
    $job->delete();

    return back()->with('success', 'Job deleted successfully!');
}

// ১. সব ক্যাটাগরি দেখানোর জন্য
public function categories()
{
    $categories = \App\Models\Category::latest()->get();
    return view('admin.categories.index', compact('categories'));
}

// ২. নতুন ক্যাটাগরি সেভ করার জন্য
public function storeCategory(Request $request)
{
    $request->validate([
        'name' => 'required|unique:categories,name|max:50',
    ]);

    \App\Models\Category::create([
        'name' => $request->name
    ]);

    return back()->with('success', 'New category added successfully!');
}

// ৩. ক্যাটাগরি ডিলিট করার জন্য
public function deleteCategory($id)
{
    $category = \App\Models\Category::findOrFail($id);
    $category->delete();

    return back()->with('success', 'Category deleted successfully!');
}


}
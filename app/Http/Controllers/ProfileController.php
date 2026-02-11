<?php

namespace App\Http\Controllers; // এই লাইনটি ঠিক এইভাবেই থাকতে হবে

use App\Models\Job;
use App\Models\Submission;
use App\Models\LoginHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // ১. ওয়ার্কিং স্ট্যাটাস হিসাব (ইউজার নিজে যা কাজ করেছে)
        $workingStats = [
            'task_attend' => Submission::where('user_id', $user->id)->count(),
            'satisfied'   => Submission::where('user_id', $user->id)->where('status', 'approved')->count(),
            'not_satisfied' => Submission::where('user_id', $user->id)->where('status', 'rejected')->count(),
            'pending'     => Submission::where('user_id', $user->id)->where('status', 'pending')->count(),
            
            // কাজের reward বের করার জন্য jobs টেবিলের সাথে জয়েন
            'payment_received' => Submission::join('jobs', 'submissions.job_id', '=', 'jobs.id')
                                    ->where('submissions.user_id', $user->id) 
                                    ->where('submissions.status', 'approved')
                                    ->sum('jobs.reward'),
                                    
            'last_task'   => Submission::where('user_id', $user->id)->latest()->first()?->created_at->format('d M y') ?? 'N/A',
        ];

        // ২. টোটাল জব সামারি (ইউজার বায়ার হিসেবে যা কাজ দিয়েছে)
        $jobStats = [
            'valid_jobs' => Job::where('user_id', $user->id)->where('status', 'active')->count(),
            'total_deposit' => $user->deposit,
            'paid' => Job::where('user_id', $user->id)->sum('reward'),
            'job_over' => Job::where('user_id', $user->id)->where('status', 'completed')->count(),
        ];

        // ৩. লগইন হিস্ট্রি
        $loginHistories = LoginHistory::where('user_id', $user->id)->latest()->take(5)->get();

        return view('profile.summary', compact('user', 'workingStats', 'jobStats', 'loginHistories'));
    }

    public function show($id)
{
    //submissions_count বের করার জন্য withCount ব্যবহার করুন
    $job = Job::with(['user', 'category'])->withCount('submissions')->findOrFail($id);
    
    return view('jobs.show', compact('job'));
}
}
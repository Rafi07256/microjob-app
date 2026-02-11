<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Job;
use App\Models\User; 
use App\Models\Category;
use App\Models\Submission;
use App\Models\Report;
use App\Models\HiddenJob;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class JobController extends Controller
{
    /**
     * ড্যাশবোর্ড: সব একটিভ জব দেখাবে (হাইড করা জব বাদে)
     */
    public function index(Request $request)
    {
        // ১. বর্তমানে লগইন করা ইউজার যে জবগুলো হাইড করেছে তাদের আইডি বের করা
        $hiddenJobIds = HiddenJob::where('user_id', Auth::id())->pluck('job_id')->toArray();

        // ২. মেইন কুয়েরি শুরু করা (active জব এবং হাইড করাগুলো বাদ দিয়ে)
        $query = Job::with(['user', 'category'])
                    ->withCount('submissions')
                    ->where('status', 'active')
                    ->whereNotIn('id', $hiddenJobIds);

        // ৩. ক্যাটাগরি ফিল্টার লজিক
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // ৪. লোকেশন ফিল্টার লজিক
        if ($request->filled('location')) {
            $query->where('location', $request->location);
        }

        // ৫. সর্টিং লজিক (Highest Paying Job vs Recent Job)
        if ($request->sort == 'highest') {
            $query->orderBy('reward', 'desc');
        } else {
            $query->latest();
        }

        $jobs = $query->get();
        $categories = Category::all();

        // ফিল্টার বাটনের টেক্সট ডাইনামিক করার জন্য
        $selectedCategoryName = $request->category ? (Category::find($request->category)->name ?? 'Select Category') : 'Select Category';
        $selectedLocationName = $request->location ?? 'Select Location';

        return view('dashboard', compact('jobs', 'categories', 'selectedCategoryName', 'selectedLocationName'));
    }

    /**
     * হোম পেজ বা ল্যান্ডিং পেজ
     */
    public function welcome()
{
    // ১. স্ট্যাটাস বা কাউন্টার ডাটা
    $totalJobs = Job::count();
    $totalUsers = User::count();
    
    // টাস্ক ডান (এখানে টেবিলের নাম উল্লেখ করে দেওয়া হয়েছে: submissions.status)
    $taskDone = \App\Models\Submission::where('status', 'approved')->count();

    // টোটাল পেইড হিসাব (এখানেওsubmissions.status ব্যবহার করা হয়েছে)
    $totalPaid = \App\Models\Submission::join('jobs', 'submissions.job_id', '=', 'jobs.id')
                    ->where('submissions.status', 'approved') // এখানে submissions. যোগ করা হয়েছে
                    ->sum('jobs.reward');

    // ২. রিসেন্ট অ্যাক্টিভিটি (সর্বশেষ ৫টি একটিভ জব)
    $recentJobs = Job::with('user')
                    ->withCount('submissions')
                    ->where('status', 'active')
                    ->latest()
                    ->take(5)
                    ->get();

    return view('welcome', compact('totalJobs', 'totalUsers', 'taskDone', 'totalPaid', 'recentJobs'));
}


    /**
     * নতুন কাজ ডাটাবেসে সেভ করা
     */
    public function store(Request $request) {
        $request->validate([
            'title' => 'required|min:10|max:90',
            'category_id' => 'required',
            'reward' => 'required|numeric|min:0.01',
            'worker_limit' => 'required|integer|min:1',
            'description' => 'required',
            'proof' => 'required',
        ]);

        $totalCost = (float)$request->reward * (int)$request->worker_limit;
        
        // বায়ারের ব্যালেন্স চেক (মিনিমাম ০.৮০ ডলার এবং ডিপোজিট চেক)
        if (Auth::user()->deposit < $totalCost || $totalCost < 0.80) {
            return back()->with('error', 'Insufficient balance or minimum spend is $0.80')->withInput();
        }

        // থাম্বনেইল আপলোড
        $path = $request->hasFile('thumbnail') ? $request->file('thumbnail')->store('jobs', 'public') : null;

        Job::create([
            'user_id' => Auth::id(),
            'category_id' => $request->category_id,
            'title' => $request->title,
            'description' => $request->description,
            'proof' => $request->proof,
            'reward' => $request->reward,
            'worker_limit' => $request->worker_limit,
            'location' => $request->location ?? 'International',
            'thumbnail' => $path,
            'status' => 'pending',
        ]);

        // বায়ারের ডিপোজিট থেকে টাকা কেটে নেওয়া
        Auth::user()->decrement('deposit', $totalCost);

        return redirect()->route('dashboard')->with('success', 'Job posted! Waiting for Admin approval.');
    }

    /**
     * জবের বিস্তারিত পেজ
     */
    public function show($id) {
        $job = Job::with(['user', 'category'])->withCount('submissions')->findOrFail($id);
        return view('jobs.show', compact('job'));
    }

    /**
     * ওয়ার্কারের কাজের প্রুফ জমা নেওয়া
     */
    public function submitWork(Request $request, $id)
    {
        $request->validate([
            'proof_text' => 'required|max:2500',
            'proof_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $path = $request->hasFile('proof_image') ? $request->file('proof_image')->store('proofs', 'public') : null;

        Submission::create([
            'job_id' => $id,
            'user_id' => Auth::id(),
            'proof_text' => $request->proof_text,
            'proof_image' => $path,
            'status' => 'pending',
        ]);

        return redirect()->route('dashboard')->with('success', 'Work proof submitted successfully! Please wait for review.');
    }

    /**
     * ইউজারের জন্য কাজ হাইড করা
     */
    public function hideJob($id) {
        HiddenJob::create([
            'user_id' => Auth::id(),
            'job_id' => $id
        ]);
        return redirect()->route('dashboard')->with('success', 'Job hidden successfully.');
    }

    /**
     * জব রিপোর্ট করা (অ্যাডমিনের কাছে যাবে)
     */
    public function reportJob(Request $request, $id) {
        $request->validate(['reason' => 'required|max:500']);

        Report::create([
            'user_id' => Auth::id(),
            'job_id' => $id,
            'reason' => $request->reason
        ]);

        return back()->with('success', 'Report submitted to admin.');
    }

    public function myTasks()
{
    // ইউজারের করা সব সাবমিশন এবং সাথে জবের তথ্য নিয়ে আসা
    $submissions = \App\Models\Submission::with('job')
                    ->where('user_id', auth()->id())
                    ->latest()
                    ->get();

    return view('jobs.my_tasks', compact('submissions'));
}

public function submitReport(Request $request, $id) {
    $request->validate(['reason' => 'required|max:1000']);
    \App\Models\TaskReport::create([
        'user_id' => auth()->id(),
        'job_id' => $id,
        'reason' => $request->reason
    ]);
    return back()->with('success', 'Report submitted successfully!');
}

public function myPostedJobs()
{
    // শুধুমাত্র বর্তমানে লগইন করা ইউজারের পোস্ট করা জবগুলো নিয়ে আসা
    $jobs = \App\Models\Job::where('user_id', auth()->id())
            ->withCount('submissions')
            ->latest()
            ->get();

    return view('jobs.my_jobs', compact('jobs'));
}

// ১. নির্দিষ্ট জবের সব সাবমিশন দেখার জন্য
public function viewProofs($id)
{
    $job = Job::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
    $submissions = Submission::with('user')->where('job_id', $id)->latest()->get();

    return view('jobs.proofs', compact('job', 'submissions'));
}

// ২. কাজ অ্যাপ্রুভ (Satisfied) করার লজিক
public function approveWork($id)
{
    $submission = Submission::with('job')->findOrFail($id);
    
    // নিশ্চিত করা যে জবের মালিকই এটি অ্যাপ্রুভ করছে
    if($submission->job->user_id != Auth::id()) return back();

    if($submission->status == 'pending') {
        $submission->status = 'approved';
        $submission->save();

        // ওয়ার্কারের আর্নিং ব্যালেন্স বাড়ানো
        $worker = $submission->user;
        $worker->earnings += $submission->job->reward;
        $worker->save();

        return back()->with('success', 'Task approved! Payment sent to worker.');
    }
    return back();
}

// ৩. কাজ রিজেক্ট (Unsatisfied) করার লজিক
public function rejectWork($id)
{
    $submission = Submission::with('job')->findOrFail($id);
    if($submission->job->user_id != Auth::id()) return back();

    if($submission->status == 'pending') {
        $submission->status = 'rejected';
        $submission->save();

        return back()->with('error', 'Task rejected.');
    }
    return back();
}

public function withdrawHistory()
{
    $withdrawals = \App\Models\Withdrawal::where('user_id', auth()->id())
                    ->latest()
                    ->get();

    return view('transactions.withdraw_history', compact('withdrawals'));
}

public function topWorkers()
{
    // ১. যে ইউজারদের কাজ 'approved' হয়েছে তাদের সংখ্যা গুনে র‍্যাঙ্কিং করা
    $topWorkers = \App\Models\User::withCount(['submissions as satisfied_count' => function ($query) {
                        $query->where('status', 'approved');
                    }])
                    ->orderBy('satisfied_count', 'desc')
                    ->take(500)
                    ->get();

    return view('rankings.top_workers', compact('topWorkers'));
}

public function topJobPosters()
{
    // জবের সংখ্যা গুনে ১৫ জন ইউজারকে নিয়ে আসা
    $topPosters = \App\Models\User::withCount('jobs')
                    ->orderBy('jobs_count', 'desc')
                    ->take(15)
                    ->get();

    return view('rankings.top_posters', compact('topPosters'));
}

public function topReferrals()
{
    // referrals_count নামে লারাভেল অটোমেটিক রেফারেল সংখ্যা গুনে দিবে
    $topReferrers = \App\Models\User::withCount('referrals')
                    ->orderBy('referrals_count', 'desc')
                    ->take(20)
                    ->get();

    return view('rankings.top_refer', compact('topReferrers'));
}

public function topBestUsers()
{
    // ১. approved উইথড্রয়াল গুলোর যোগফল (Sum) বের করে র‍্যাঙ্কিং করা
    $topUsers = \App\Models\User::withSum(['withdrawals' => function ($query) {
                        $query->where('status', 'approved');
                    }], 'amount')
                    ->orderBy('withdrawals_sum_amount', 'desc')
                    ->take(50)
                    ->get();

    return view('rankings.top_users', compact('topUsers'));
}

}
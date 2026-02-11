<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JobController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\DepositController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ReferralController;
use App\Http\Controllers\PlayEarnController;
use App\Http\Controllers\WithdrawalController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ১. হোম পেজ
Route::get('/', [JobController::class, 'welcome'])->name('home');

// ২. অথেনটিকেটেড ইউজারদের জন্য ড্যাশবোর্ড ও জব রাউটস
Route::middleware(['auth', 'verified'])->group(function () {
    
    // ড্যাশবোর্ড
    Route::get('/dashboard', [JobController::class, 'index'])->name('dashboard');
    
    // নতুন কাজ পোস্ট করার রাউট
    Route::get('/post-job', [JobController::class, 'create'])->name('job.create');
    Route::post('/post-job', [JobController::class, 'store'])->name('job.store');

    // প্রোফাইল এডিট রাউটস (লারাভেল ব্রিজের ডিফল্ট)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ৩. অ্যাডমিন প্যানেল রাউটস
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
});

// ৪. কন্টাক্ট ও অন্যান্য পেজ
Route::get('/contact', function () { return view('contact'); })->name('contact');
Route::get('/referral-program', function () { return view('referral'); })->name('referral');

// লারাভেল ব্রিজের অথ রাউটস
require __DIR__.'/auth.php';

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // এই রাউটটিই এখন AdminController-এর index ফাংশনকে খুঁজবে
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    
    // জব অ্যাপ্রুভ এবং রিজেক্ট রাউট (পরে কাজে লাগবে)
    Route::post('/job/approve/{id}', [AdminController::class, 'approveJob'])->name('job.approve');
    Route::post('/job/reject/{id}', [AdminController::class, 'rejectJob'])->name('job.reject');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    
    // আলাদা জব অ্যাপ্রুভাল পেজ রাউট
    Route::get('/jobs/pending', [AdminController::class, 'pendingJobs'])->name('jobs.pending');
    
    Route::post('/job/approve/{id}', [AdminController::class, 'approveJob'])->name('job.approve');
    Route::post('/job/reject/{id}', [AdminController::class, 'rejectJob'])->name('job.reject');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/deposit', [DepositController::class, 'index'])->name('deposit.index');
    Route::post('/deposit', [DepositController::class, 'store'])->name('deposit.store');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // আগের জব অ্যাপ্রুভ রাউটগুলো এখানে আছে...
    
    // ডিপোজিট ম্যানেজমেন্ট রাউট
    Route::get('/deposits/pending', [AdminController::class, 'pendingDeposits'])->name('deposits.pending');
    Route::post('/deposit/approve/{id}', [AdminController::class, 'approveDeposit'])->name('deposit.approve');
    Route::post('/deposit/reject/{id}', [AdminController::class, 'rejectDeposit'])->name('deposit.reject');
});

// এটি আপনার routes/web.php ফাইলে auth মিডলওয়্যারের ভেতর যোগ করুন
Route::get('/job/{id}', [JobController::class, 'show'])->name('job.show');

// এই ব্লকটি চেক করুন
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/my-profile', [ProfileController::class, 'index'])->name('profile.summary');
});

Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
Route::post('/settings', [AdminController::class, 'updateSettings'])->name('settings.update');

// এটি অলরেডি থাকার কথা, না থাকলে যোগ করুন
Route::get('/dashboard', [JobController::class, 'index'])->name('dashboard');

// এটি অবশ্যই middleware(['auth']) এর ভেতর দিবেন
Route::post('/job/submit/{id}', [JobController::class, 'submitWork'])->name('job.submit');

Route::post('/job/report/{id}', [JobController::class, 'reportJob'])->name('job.report');
Route::post('/job/hide/{id}', [JobController::class, 'hideJob'])->name('job.hide');

Route::get('/my-tasks', [JobController::class, 'myTasks'])->name('user.tasks');

// ইউজারের জন্য রিপোর্ট সাবমিট করার রাউট
Route::post('/task/report/{id}', [JobController::class, 'submitReport'])->name('task.report.submit');

// অ্যাডমিনের জন্য রিপোর্ট দেখার রাউট (Admin Group এর ভেতর দিবেন)
Route::get('/admin/reports', [AdminController::class, 'viewReports'])->name('admin.reports');

Route::get('/my-jobs', [JobController::class, 'myPostedJobs'])->name('user.my-jobs');

Route::get('/my-jobs/proofs/{id}', [JobController::class, 'viewProofs'])->name('job.proofs');
Route::post('/submission/approve/{id}', [JobController::class, 'approveWork'])->name('submission.approve');
Route::post('/submission/reject/{id}', [JobController::class, 'rejectWork'])->name('submission.reject');

Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');

Route::get('/share-earn', [ReferralController::class, 'index'])->name('referral.share');

Route::get('/withdraw-history', [JobController::class, 'withdrawHistory'])->name('withdraw.history');

Route::get('/deposit-history', [DepositController::class, 'depositHistory'])->name('deposit.history');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/play-earn', [PlayEarnController::class, 'index'])->name('play.index');
    Route::post('/play-earn/spin', [PlayEarnController::class, 'spin'])->name('play.spin');
});

Route::get('/top-workers', [JobController::class, 'topWorkers'])->name('user.top-workers');

Route::get('/top-job-posters', [JobController::class, 'topJobPosters'])->name('user.top-posters');

Route::get('/top-refer', [JobController::class, 'topReferrals'])->name('user.top-refer');

Route::get('/top-best-users', [JobController::class, 'topBestUsers'])->name('user.top-best');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/wallet', [WithdrawalController::class, 'index'])->name('wallet.index');
    Route::post('/withdraw', [WithdrawalController::class, 'store'])->name('withdraw.store');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // উইথড্র ম্যানেজমেন্ট রাউট
    Route::get('/withdrawals/pending', [AdminController::class, 'pendingWithdrawals'])->name('withdrawals.pending');
    Route::post('/withdrawal/approve/{id}', [AdminController::class, 'approveWithdrawal'])->name('withdrawal.approve');
    Route::post('/withdrawal/reject/{id}', [AdminController::class, 'rejectWithdrawal'])->name('withdrawal.reject');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // ইউজার ম্যানেজমেন্ট রাউট
    Route::get('/users', [AdminController::class, 'users'])->name('users.index');
    Route::post('/users/toggle-status/{id}', [AdminController::class, 'toggleUserStatus'])->name('users.toggle');
    Route::post('/users/update-balance/{id}', [AdminController::class, 'updateUserBalance'])->name('users.update-balance');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // আগের রাউটগুলো এখানে থাকবে...
    
    // অল জবস ম্যানেজমেন্ট রাউট
    Route::get('/all-jobs', [AdminController::class, 'allJobs'])->name('jobs.index');
    Route::delete('/job/delete/{id}', [AdminController::class, 'deleteJob'])->name('job.delete');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // আগের রাউটগুলো এখানে আছে...
    
    // ক্যাটাগরি ম্যানেজমেন্ট রাউট
    Route::get('/categories', [AdminController::class, 'categories'])->name('categories.index');
    Route::post('/categories/store', [AdminController::class, 'storeCategory'])->name('categories.store');
    Route::delete('/categories/delete/{id}', [AdminController::class, 'deleteCategory'])->name('categories.delete');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    
    // এই লাইনটি চেক করুন
    Route::get('/settings', [AdminController::class, 'settings'])->name('settings.index');
    Route::post('/settings', [AdminController::class, 'updateSettings'])->name('settings.update');

    // আপনার অন্যান্য অ্যাডমিন রাউট...
});
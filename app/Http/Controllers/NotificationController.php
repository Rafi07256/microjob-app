<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = Notification::where('user_id', Auth::id())
                        ->latest()
                        ->get();

        // পেজ লোড হওয়ার সাথে সাথে সব নোটিফিকেশন read করে দেওয়া (ঐচ্ছিক)
        Notification::where('user_id', Auth::id())->update(['is_read' => true]);

        return view('notifications.index', compact('notifications'));
    }
}
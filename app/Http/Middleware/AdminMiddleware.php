<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // চেক করা হচ্ছে ইউজার লগইন করা আছে কি না এবং সে অ্যাডমিন কি না
        if (Auth::check() && Auth::user()->is_admin) {
            return $next($request);
        }

        // অ্যাডমিন না হলে এরর মেসেজসহ ড্যাশবোর্ডে পাঠিয়ে দিবে
        return redirect()->route('dashboard')->with('error', 'You do not have admin access!');
    }
}
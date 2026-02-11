<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Schema;
use App\Models\Setting;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // ডিফল্ট নাম
        $siteName = 'Work Up Job';

        // ডাটাবেস টেবিল আছে কি না চেক করা (যাতে মাইগ্রেশনের সময় এরর না আসে)
        if (Schema::hasTable('settings')) {
            $setting = Setting::where('key', 'site_name')->first();
            if ($setting) {
                $siteName = $setting->value;
            }
        }

        // পুরো ওয়েবসাইটের সব ব্লেড ফাইলে $siteName ভেরিয়েবলটি পাঠিয়ে দেওয়া হলো
        View::share('siteName', $siteName);
    }
}
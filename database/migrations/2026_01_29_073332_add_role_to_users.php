<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // ইউজারের পাসওয়ার্ডের পরে এই কলামটি যোগ হবে
            // ডিফল্টভাবে এটি '0' (মানে সাধারণ ইউজার) থাকবে, অ্যাডমিন হলে '1' করে দিবো
            $table->boolean('is_admin')->default(false)->after('password');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // মাইগ্রেশন রোলব্যাক করলে কলামটি ডিলিট হয়ে যাবে
            $table->dropColumn('is_admin');
        });
    }
};
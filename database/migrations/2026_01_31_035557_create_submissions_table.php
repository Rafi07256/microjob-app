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
        Schema::create('submissions', function (Blueprint $table) {
            $table->id();
            // কোন জবে কাজ জমা দেওয়া হচ্ছে
            $table->foreignId('job_id')->constrained()->onDelete('cascade');
            // কে কাজ জমা দিচ্ছে (Worker)
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            $table->text('proof_text'); // কাজের প্রমাণ বা টেক্সট
            $table->string('proof_image')->nullable(); // কাজের স্ক্রিনশট (ঐচ্ছিক)
            $table->string('status')->default('pending'); // pending, approved, rejected
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('submissions');
    }
};
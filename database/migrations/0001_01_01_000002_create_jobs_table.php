<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jobs', function (Blueprint $table) {
            $table->id();
            // কে কাজ পোস্ট করছে (Buyer)
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            // কোন ক্যাটাগরির কাজ
            $table->foreignId('category_id')->nullable()->constrained()->onDelete('cascade');
            
            $table->string('title');
            $table->string('location')->default('International');
            $table->text('description'); // কাজের ধাপসমূহ
            $table->text('proof')->nullable(); // কি প্রুফ দিতে হবে
            $table->string('note')->nullable();
            $table->string('thumbnail')->nullable();
            
            $table->decimal('reward', 10, 3); // একেকজন কত পাবে
            $table->integer('worker_limit'); // কতজন লাগবে
            $table->string('status')->default('pending'); // ডিফল্ট পেন্ডিং থাকবে
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jobs');
    }
};
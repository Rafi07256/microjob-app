<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 
        'category_id', 
        'title', 
        'description', 
        'proof', 
        'reward', 
        'worker_limit', 
        'location', 
        'thumbnail', 
        'status'
    ];

    // ১. জবের সাথে ইউজার (বায়ার) রিলেশন
    public function user() {
        return $this->belongsTo(User::class);
    }

    // ২. জবের সাথে ক্যাটাগরি রিলেশন
    public function category() {
        return $this->belongsTo(Category::class);
    }

    // ৩. জবের সাথে সাবমিশন (ওয়ার্কারদের কাজ) রিলেশন
    public function submissions() {
        return $this->hasMany(Submission::class);
    }
}
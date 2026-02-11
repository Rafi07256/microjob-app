<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_id', 
        'user_id', 
        'proof_text', 
        'proof_image', 
        'status'
    ];

    // জবের সাথে রিলেশন
    public function job()
    {
        return $this->belongsTo(Job::class);
    }

    // ইউজারের (ওয়ার্কার) সাথে রিলেশন
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
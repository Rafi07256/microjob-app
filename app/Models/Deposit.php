<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Deposit extends Model
{
    use HasFactory;

    // এই অংশটুকু যোগ করুন
    protected $fillable = [
        'user_id',
        'method',
        'amount',
        'account_no',
        'transaction_id',
        'status',
    ];

    // ইউজার মডেলের সাথে রিলেশন (অ্যাডমিন প্যানেলের জন্য কাজে লাগবে)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    // এই লাইনটি মাস্ট লাগবে, নাহলে ডাটা সেভ হবে না
    protected $fillable = ['key', 'value'];
}
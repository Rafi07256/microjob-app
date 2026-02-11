<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Withdrawal extends Model
{
    //
    protected $fillable = ['user_id', 'method', 'amount', 'account_no', 'status'];
}

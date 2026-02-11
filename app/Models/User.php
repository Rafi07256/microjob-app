<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
 * একজন ইউজার যতগুলো কাজ (Submissions) জমা দিয়েছে
 */
public function submissions()
{
    return $this->hasMany(Submission::class);
}

public function jobs()
{
    return $this->hasMany(Job::class);
}

// app/Models/User.php এর ভেতরে
public function referrals()
{
    // একজন ইউজার অনেককে রেফার করতে পারে
    return $this->hasMany(User::class, 'referred_by');
}

/**
 * একজন ইউজার যতগুলো উইথড্র (Withdrawal) রিকোয়েস্ট দিয়েছে
 */
public function withdrawals()
{
    return $this->hasMany(Withdrawal::class);
}

}

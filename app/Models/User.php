<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Mass assignable attributes.
     */
    protected $fillable = [
        'name',
        'email',
        'password',

        // wallet / game fields
        'coins',
        'spins_today',
        'spins_left',
        'last_spin_date',

        // referral fields
        'referral_code',
        'referred_by_id',
    ];

    /**
     * Attributes that should be hidden.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Attribute casting.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_spin_date'    => 'date',
        'password'          => 'hashed',
    ];

    // ---------------------------------
    // RELATIONS
    // ---------------------------------

    // Wallet transactions
    public function walletTransactions()
    {
        return $this->hasMany(\App\Models\WalletTransaction::class);
    }

    // Deposits
    public function deposits()
    {
        return $this->hasMany(\App\Models\Deposit::class);
    }

    // Withdrawals
    public function withdrawals()
    {
        return $this->hasMany(\App\Models\Withdrawal::class);
    }

    // Spins (if you use Spin model)
    public function spins()
    {
        return $this->hasMany(\App\Models\Spin::class);
    }

    // ---------------------------------
    // REFERRAL RELATIONS
    // ---------------------------------

    /**
     * আমি অন্যদের কতজনকে রেফার করেছি
     */
    public function referrals()
    {
        return $this->hasMany(\App\Models\Referral::class, 'referrer_id');
    }

    /**
     * আমাকে কে রেফার করেছে
     */
    public function referredBy()
    {
        return $this->belongsTo(\App\Models\User::class, 'referred_by_id');
    }
}

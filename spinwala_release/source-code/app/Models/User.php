<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Mass assignable fields
     */
    protected $fillable = [
        'name',
        'email',
        'password',

        // Wallet system fields
        'coins',
        'spins_today',
        'last_spin_date',

        // Referral system
        'referral_code',
        'referred_by',
    ];

    /**
     * Hidden fields
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Cast types
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_spin_date' => 'date',
            'password' => 'hashed',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    // 1 user = many wallet transactions
    public function walletTransactions()
    {
        return $this->hasMany(WalletTransaction::class);
    }

    // 1 user = many withdraw requests
    public function withdrawRequests()
    {
        return $this->hasMany(WithdrawRequest::class);
    }

    // 1 user can refer many users
    public function referralsGiven()
    {
        return $this->hasMany(Referral::class, 'referrer_id');
    }

    // user was referred by someone
    public function referrer()
    {
        return $this->belongsTo(User::class, 'referred_by');
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WalletTransaction extends Model
{
    protected $fillable = [
        'user_id',
        'type',
        'amount',
        'coins_change',
        'balance_after',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

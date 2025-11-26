<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Deposit extends Model
{
    use HasFactory;

    // কোন কোন কলাম mass-assignable
    protected $fillable = [
        'user_id',
        'amount',          // কয়টা coin deposit করল
        'method',          // BKASH / USDT / PAYPAL
        'trx_id',          // transaction id
        'wallet_address',  // bKash number / wallet id
        'network',         // TRC20 / ERC20 (optional)
        'payer_email',     // PayPal email (optional)
        'status',          // pending / approved / rejected
    ];

    /**
     * এই deposit কার user-এর।
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

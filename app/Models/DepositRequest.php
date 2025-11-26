<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DepositRequest extends Model
{
    use HasFactory;

    protected $table = 'deposit_requests';

    protected $fillable = [
        'user_id',
        'amount',
        'method',
        'trx_id',
        'status',
        'notes',
    ];

    // প্রত্যেক deposit এক জন user-এর
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

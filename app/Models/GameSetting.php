<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GameSetting extends Model
{
    protected $table = 'game_settings';

    protected $fillable = [
        'spins_per_day',
        'min_spin_reward',
        'max_spin_reward',
        'coins_per_dollar',
        'min_withdraw_coins',
        // ভবিষ্যতে চাইলে min_deposit_coins ও এখানে যোগ করতে পারো
    ];
}

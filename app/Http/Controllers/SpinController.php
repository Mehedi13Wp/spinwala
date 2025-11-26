<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\User;
use App\Models\GameSetting;

class SpinController extends Controller
{
    // Spin page
    public function index()
    {
        $settings = GameSetting::first();

        // যদি এখনো row তৈরি না হয়ে থাকে – safe fallback
        if (!$settings) {
            $settings = new GameSetting([
                'spins_per_day'     => 2,
                'min_spin_reward'   => 10,
                'max_spin_reward'   => 30,
                'coins_per_dollar'  => 400,
                'min_withdraw_coins'=> 400,
            ]);
        }

        $user = Auth::user();

        return view('spin.index', compact('settings', 'user'));
    }

    // Spin action (AJAX)
    public function spin(Request $request)
    {
        // অবশ্যই লগইন চেক
        $user = Auth::user();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Please login to spin.',
            ], 401);
        }

        $settings = GameSetting::first();

        if (!$settings) {
            return response()->json([
                'success' => false,
                'message' => 'Game settings not configured yet.',
            ], 500);
        }

        $maxSpins = (int)($settings->spins_per_day ?? 0);
        if ($maxSpins <= 0) {
            $maxSpins = 0;
        }

        // নতুন দিন হলে spins_today রিসেট
        if (!empty($user->last_spin_at)) {
            try {
                $lastSpin = Carbon::parse($user->last_spin_at);
                if (!$lastSpin->isToday()) {
                    $user->spins_today = 0;
                }
            } catch (\Throwable $e) {
                // কোন সমস্যা হলে ধরে নাও আজ প্রথমবার
                $user->spins_today = 0;
            }
        } else {
            $user->spins_today = 0;
        }

        // স্পিন শেষ হয়ে গেলে
        if ($user->spins_today >= $maxSpins) {
            return response()->json([
                'success'     => false,
                'message'     => 'You have used all spins for today.',
                'coins'       => $user->coins,
                'spins_today' => $user->spins_today,
                'spins_left'  => 0,
                'max_spins'   => $maxSpins,
            ], 200);
        }

        // এই স্পিনের reward নির্ধারণ
        $min = (int)($settings->min_spin_reward ?? 1);
        $max = (int)($settings->max_spin_reward ?? 10);
        if ($min < 0) $min = 0;
        if ($max < $min) $max = $min;

        $reward = random_int($min, $max);

        // ইউজারের ডাটা আপডেট
        $user->coins       = (int)$user->coins + $reward;
        $user->spins_today = (int)$user->spins_today + 1;
        $user->last_spin_at = Carbon::now();
        $user->save();

        $spinsLeft = max(0, $maxSpins - $user->spins_today);

        return response()->json([
            'success'     => true,
            'message'     => 'Spin successful.',
            'reward'      => $reward,              // শুধু এই স্পিনে পাওয়া coin
            'coins'       => $user->coins,         // total balance
            'spins_today' => $user->spins_today,
            'spins_left'  => $spinsLeft,
            'max_spins'   => $maxSpins,
        ]);
    }
}
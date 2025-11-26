<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\GameSetting;
use App\Models\User;

class SpinController extends Controller
{
    /**
     * যদি DB-তে settings না থাকে, ডিফল্ট ভ্যালু।
     */
    protected function settings(): GameSetting
    {
        return GameSetting::first() ?? new GameSetting([
            'spins_per_day'      => 3,
            'min_spin_reward'    => 10,
            'max_spin_reward'    => 50,
            'coins_per_dollar'   => 300,
            'min_withdraw_coins' => 100,
        ]);
    }

    public function index()
    {
        $settings = $this->settings();
        $maxSpins = $settings->spins_per_day;

        $authUser = auth()->user();

        // ---------- Guest user ----------
        if (!$authUser) {
            $user = (object) [
                'id'          => null,
                'coins'       => 0,
                'spins_today' => 0,
                'spins_left'  => $maxSpins,
            ];
        } else {
            $user = $authUser;

            // নতুন দিন হলে reset
            if (!$user->last_spin_date || $user->last_spin_date < Carbon::today()) {
                $user->spins_today     = 0;
                $user->spins_left      = $maxSpins;
                $user->last_spin_date  = Carbon::today();
                $user->save();
            }

            // পুরনো ইউজারের spins_left null থাকলে ঠিক করা
            if ($user->spins_left === null) {
                $user->spins_left = max(0, $maxSpins - ($user->spins_today ?? 0));
                $user->save();
            }
        }

        // ---------- Leaderboard: top 5 by coins ----------
        $leaders = User::where('coins', '>', 0)
            ->orderByDesc('coins')
            ->take(5)
            ->get(['id', 'email', 'coins']);

        return view('spin.index', [
            'user'           => $user,
            'settings'       => $settings,
            'maxSpins'       => $maxSpins,
            'coinsPerDollar' => $settings->coins_per_dollar,
            'leaders'        => $leaders,
        ]);
    }

    public function spin(Request $request)
    {
        $user = auth()->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Please login to spin.',
            ]);
        }

        $settings = $this->settings();
        $maxSpins = $settings->spins_per_day;

        // নতুন দিন হলে reset
        if (!$user->last_spin_date || $user->last_spin_date < Carbon::today()) {
            $user->spins_today     = 0;
            $user->spins_left      = $maxSpins;
            $user->last_spin_date  = Carbon::today();
            $user->save();
        }

        if ($user->spins_left <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'No spins left today!',
            ]);
        }

        // রিওয়ার্ড (settings থেকে)
        $min = max(1, (int) $settings->min_spin_reward);
        $max = max($min, (int) $settings->max_spin_reward);
        $rewardCoins = random_int($min, $max);

        $user->coins       = ($user->coins ?? 0) + $rewardCoins;
        $user->spins_today = ($user->spins_today ?? 0) + 1;
        $user->spins_left  = max(0, ($user->spins_left ?? $maxSpins) - 1);
        $user->last_spin_date = Carbon::today();
        $user->save();

        return response()->json([
            'success'     => true,
            'reward'      => $rewardCoins,
            'coins'       => $user->coins,
            'spins_left'  => $user->spins_left,
            'spins_today' => $user->spins_today,
        ]);
    }
}

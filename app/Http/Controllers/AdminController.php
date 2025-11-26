<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Deposit;
use App\Models\Withdrawal;
use App\Models\GameSetting;

class AdminController extends Controller
{
    public function index()
    {
        return $this->dashboard();
    }

    // -------- Admin Dashboard ----------
    public function dashboard()
    {
        $totalUsers         = User::count();
        $totalCoins         = User::sum('coins');
        $totalDeposits      = Deposit::sum('amount');
        $pendingDeposits    = Deposit::where('status', 'pending')->count();
        $totalWithdrawals   = Withdrawal::sum('amount');
        $pendingWithdrawals = Withdrawal::where('status', 'pending')->count();
        $settings           = GameSetting::first();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalCoins',
            'totalDeposits',
            'pendingDeposits',
            'totalWithdrawals',
            'pendingWithdrawals',
            'settings'
        ));
    }

    // -------- Game settings form দেখানো ----------
    public function gameSettings()
    {
        $settings = GameSetting::first();

        if (!$settings) {
            $settings = GameSetting::create([
                'spins_per_day'      => 2,
                'min_spin_reward'    => 10,
                'max_spin_reward'    => 30,
                'coins_per_dollar'   => 400,
                'min_withdraw_coins' => 400,
            ]);
        }

        return view('admin.game-settings', compact('settings'));
    }

    // -------- Game settings আপডেট ----------
    public function updateSettings(Request $request)
    {
        // 👉 ফর্মের input name গুলো অনুযায়ী validate করছি
        $request->validate([
            'max_spins_per_day'   => 'required|integer|min:1|max:100',
            'min_spin_reward'     => 'required|integer|min:1',
            'max_spin_reward'     => 'required|integer|min:1|gte:min_spin_reward',
            'coins_per_dollar'    => 'required|integer|min:1',
            'min_deposit_coins'   => 'nullable|integer|min:1',
            'min_withdraw_coins'  => 'required|integer|min:1',
        ]);

        $settings = GameSetting::first() ?? new GameSetting();

        // 👉 কলামের নাম অনুযায়ী map করছি
        $settings->spins_per_day      = $request->max_spins_per_day;
        $settings->min_spin_reward    = $request->min_spin_reward;
        $settings->max_spin_reward    = $request->max_spin_reward;
        $settings->coins_per_dollar   = $request->coins_per_dollar;
        $settings->min_withdraw_coins = $request->min_withdraw_coins;
        // চাইলে future এ min_deposit_coins আলাদা কলাম বানিয়ে সেভ করবে

        $settings->save();

        return back()->with('success', 'Game settings updated successfully!');
    }
}

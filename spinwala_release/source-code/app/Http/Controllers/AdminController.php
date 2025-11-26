<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Deposit;
use App\Models\Withdrawal;
use App\Models\GameSetting;

class AdminController extends Controller
{
    /**
     * Only main admin (Mehedi) can access admin panel.
     */
    protected function ensureAdmin()
    {
        $user = auth()->user();

        if (!$user || $user->email !== 'freelancermehedi400@gmail.com') {
            abort(403, 'Unauthorized');
        }
    }

    /**
     * Admin dashboard – main stats.
     */
    public function index()
    {
        $this->ensureAdmin();

        $totalUsers         = User::count();
        $totalCoins         = User::sum('coins');
        $totalDeposits      = Deposit::sum('amount');
        $pendingDeposits    = Deposit::where('status', 'pending')->count();

        $totalWithdrawals   = Withdrawal::sum('amount');
        $pendingWithdrawals = Withdrawal::where('status', 'pending')->count();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalCoins',
            'totalDeposits',
            'pendingDeposits',
            'totalWithdrawals',
            'pendingWithdrawals'
        ));
    }

    /**
     * Game settings page.
     */
    public function gameSettings()
    {
        $this->ensureAdmin();

        $settings = GameSetting::first();

        if (!$settings) {
            $settings = new GameSetting();
            $settings->spins_per_day      = 10;
            $settings->min_spin_reward    = 5;
            $settings->max_spin_reward    = 30;
            $settings->coins_per_dollar   = 1000;
            $settings->min_withdraw_coins = 50;
            $settings->save();
        }

        return view('admin.game-settings', compact('settings'));
    }

    /**
     * Update game settings from admin.
     */
    public function updateSettings(Request $request)
    {
        $this->ensureAdmin();

        $data = $request->validate([
            'spins_per_day'      => 'required|integer|min:1|max:100',
            'min_spin_reward'    => 'required|integer|min:1',
            'max_spin_reward'    => 'required|integer|min:1',
            'coins_per_dollar'   => 'required|integer|min:1',
            'min_withdraw_coins' => 'required|integer|min:1',
        ]);

        $settings = GameSetting::first() ?? new GameSetting();
        $settings->spins_per_day      = $data['spins_per_day'];
        $settings->min_spin_reward    = $data['min_spin_reward'];
        $settings->max_spin_reward    = $data['max_spin_reward'];
        $settings->coins_per_dollar   = $data['coins_per_dollar'];
        $settings->min_withdraw_coins = $data['min_withdraw_coins'];
        $settings->save();

        return back()->with('success', 'Game settings updated successfully!');
    }
}

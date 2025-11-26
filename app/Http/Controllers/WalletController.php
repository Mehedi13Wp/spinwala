<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\GameSetting;
use App\Models\Deposit;
use App\Models\Withdrawal;

class WalletController extends Controller
{
    protected function settings(): GameSetting
    {
        return GameSetting::first() ?? new GameSetting([
            'spins_per_day'      => 10,
            'min_spin_reward'    => 10,
            'max_spin_reward'    => 50,
            'coins_per_dollar'   => 1000,
            'min_withdraw_coins' => 50,
        ]);
    }

    // Main wallet page
    public function index()
    {
        $user     = auth()->user();
        $settings = $this->settings();

        $totalDeposits    = Deposit::where('user_id', $user->id)->sum('amount');
        $totalWithdrawals = Withdrawal::where('user_id', $user->id)->sum('amount');

        return view('wallet.index', [
            'user'             => $user,
            'settings'         => $settings,
            'totalDeposits'    => $totalDeposits,
            'totalWithdrawals' => $totalWithdrawals,
        ]);
    }

    // Wallet history page (deposit + withdraw)
    public function history()
    {
        $user     = auth()->user();
        $settings = $this->settings();

        $deposits = Deposit::where('user_id', $user->id)
            ->orderBy('id', 'desc')
            ->take(50)
            ->get();

        $withdrawals = Withdrawal::where('user_id', $user->id)
            ->orderBy('id', 'desc')
            ->take(50)
            ->get();

        return view('wallet.history', [
            'user'        => $user,
            'settings'    => $settings,
            'deposits'    => $deposits,
            'withdrawals' => $withdrawals,
        ]);
    }
}

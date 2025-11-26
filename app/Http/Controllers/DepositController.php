<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Deposit;
use App\Models\GameSetting;

class DepositController extends Controller
{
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
        $user     = auth()->user();
        $settings = $this->settings();

        // 🔹 এখানে তোমার আসল একাউন্টগুলো লিখে রাখো
        $depositAccounts = [
            'Bkash' => '01XXXXXXXXXX (Personal)',
            'Nagad' => '01YYYYYYYYYY (Personal)',
            'USDT'  => 'TRC20: YOUR-USDT-ADDRESS',
        ];

        return view('deposit.index', [
            'user'            => $user,
            'settings'        => $settings,
            'depositAccounts' => $depositAccounts,
        ]);
    }

    public function store(Request $request)
    {
        $user     = auth()->user();
        $settings = $this->settings();

        $request->validate([
            'amount'         => 'required|integer|min:1',
            'method'         => 'required|string',
            'transaction_id' => 'required|string|max:255',
        ]);

        Deposit::create([
            'user_id'        => $user->id,
            'amount'         => (int) $request->amount,
            'method'         => $request->method,
            // DB-তে wallet_address কলামে আমরা trx id সেভ করব
            'wallet_address' => $request->transaction_id,
            'status'         => 'pending',
        ]);

        return back()->with('success', 'Deposit request submitted! Please wait for admin approval.');
    }
}

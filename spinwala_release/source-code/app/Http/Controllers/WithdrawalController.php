<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Withdrawal;
use App\Models\GameSetting;

class WithdrawalController extends Controller
{
    protected function settings()
    {
        return GameSetting::first() ?? new GameSetting([
            'spins_per_day'      => 10,
            'min_spin_reward'    => 5,
            'max_spin_reward'    => 50,
            'coins_per_dollar'   => 1000,
            'min_withdraw_coins' => 50,
        ]);
    }

    public function index()
    {
        $user = auth()->user();
        $settings = $this->settings();

        $withdrawals = Withdrawal::where('user_id', $user->id)
            ->orderBy('id','desc')
            ->take(10)
            ->get();

        return view('wallet.withdraw', [
            'user'       => $user,
            'settings'   => $settings,
            'withdrawals'=> $withdrawals
        ]);
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        $settings = $this->settings();

        $request->validate([
            'amount'         => 'required|integer|min:' . $settings->min_withdraw_coins,
            'method'         => 'required|string',
            'wallet_address' => 'required|string'
        ]);

        if ($request->amount > $user->coins) {
            return back()->withErrors(['amount'=>'Not enough coins']);
        }

        Withdrawal::create([
            'user_id'        => $user->id,
            'amount'         => $request->amount,
            'method'         => $request->method,
            'wallet_address' => $request->wallet_address,
            'status'         => 'pending',
        ]);

        return back()->with('success','Withdrawal request submitted!');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Withdrawal;
use App\Models\GameSetting;

class WithdrawalController extends Controller
{
    // Withdraw পেজ দেখানো
    public function index()
    {
        $user        = Auth::user();
        $settings    = GameSetting::first();
        $withdrawals = Withdrawal::where('user_id', $user->id)
            ->orderBy('id', 'desc')
            ->limit(10)
            ->get();

        return view('wallet.withdraw', compact('user', 'settings', 'withdrawals'));
    }

    // Withdraw রিকোয়েস্ট সাবমিট
    public function store(Request $request)
    {
        $request->validate([
            'amount'         => 'required|integer|min:100',
            'method'         => 'required|string',
            'wallet_address' => 'required|string',   // এখানেই wallet_address ফিল্ড
        ]);

        $user = Auth::user();

        // Balance check
        if ($user->coins < $request->amount) {
            return back()->with('error', 'Not enough balance.');
        }

        // Withdraw entry তৈরি
        Withdrawal::create([
            'user_id'        => $user->id,
            'amount'         => $request->amount,
            'method'         => $request->method,
            'wallet_address' => $request->wallet_address,
            'status'         => 'pending',
        ]);

        // ইউজারের কয়েন কমিয়ে দেওয়া
        $user->coins -= $request->amount;
        $user->save();

        return back()->with('success', 'Withdrawal request submitted!');
    }
}

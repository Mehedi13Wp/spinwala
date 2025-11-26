<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WalletTransaction;

class WalletController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // extra safety (anyway route এ auth middleware আছে)
        if (!$user) {
            return redirect()->route('login.show');
        }

        $coins          = (int) ($user->coins ?? 0);
        $coinsPerDollar = (int) config('spinwala.coins_per_dollar', 1000);
        $approxUsd      = $coinsPerDollar > 0 ? $coins / $coinsPerDollar : 0;

        // last 20 transactions
        $transactions = WalletTransaction::where('user_id', $user->id)
            ->orderBy('id', 'desc')
            ->limit(20)
            ->get();

        // summary (defensive, যদি type না থাকে তাও 0 হবে)
        $totalDeposited = WalletTransaction::where('user_id', $user->id)
            ->where('type', 'deposit')
            ->sum('coins_change');

        $totalWithdrawn = WalletTransaction::where('user_id', $user->id)
            ->where('type', 'withdraw')
            ->sum('coins_change');

        return view('wallet.index', [
            'user'           => $user,
            'coins'          => $coins,
            'coinsPerDollar' => $coinsPerDollar,
            'approxUsd'      => $approxUsd,
            'transactions'   => $transactions,
            'totalDeposited' => $totalDeposited,
            'totalWithdrawn' => $totalWithdrawn,
        ]);
    }
}

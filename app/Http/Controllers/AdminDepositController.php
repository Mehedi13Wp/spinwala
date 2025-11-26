<?php

namespace App\Http\Controllers;

use App\Models\Deposit;
use Illuminate\Http\Request;

class AdminDepositController extends Controller
{
    /**
     * Only Mehedi (admin email) can access.
     */
    private function ensureAdmin()
    {
        $user = auth()->user();

        if (!$user || $user->email !== 'freelancermehedi400@gmail.com') {
            abort(403, 'Forbidden');
        }
    }

    /**
     * All deposits list for admin (with pagination).
     */
    public function index()
    {
        $this->ensureAdmin();

        // paginate(10) -> এখন $deposits->links() কাজ করবে
        $deposits = Deposit::with('user')
            ->orderByDesc('id')
            ->paginate(10);

        return view('admin.deposits', compact('deposits'));
    }

    /**
     * Approve one deposit and add coins to user.
     */
    public function approve(Deposit $deposit)
    {
        $this->ensureAdmin();

        // আগেই approved হলে আবার add করব না
        if ($deposit->status === 'approved') {
            return back()->with('success', 'This deposit is already approved.');
        }

        $user = $deposit->user;

        if ($user) {
            $currentCoins = (int) ($user->coins ?? 0);
            $addCoins     = (int) ($deposit->amount ?? 0);

            $user->coins = $currentCoins + $addCoins;
            $user->save();
        }

        $deposit->status = 'approved';
        $deposit->save();

        return back()->with('success', 'Deposit approved & coins added to user balance.');
    }

    /**
     * Reject deposit (no coins added).
     */
    public function reject(Deposit $deposit, Request $request)
    {
        $this->ensureAdmin();

        $deposit->status = 'rejected';
        $deposit->save();

        return back()->with('success', 'Deposit rejected.');
    }
}

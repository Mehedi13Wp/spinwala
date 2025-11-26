<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Withdrawal;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\DB;

class AdminWithdrawalController extends Controller
{
    public function index()
    {
        $admin = auth()->user();

        if (!$admin || $admin->email !== 'freelancermehedi400@gmail.com') {
            abort(403, 'Access denied');
        }

        $withdrawals = Withdrawal::with('user')
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('admin.withdrawals', compact('withdrawals'));
    }

    public function approve($id)
    {
        $admin = auth()->user();

        if (!$admin || $admin->email !== 'freelancermehedi400@gmail.com') {
            abort(403, 'Access denied');
        }

        $withdrawal = Withdrawal::with('user')->findOrFail($id);

        if (in_array($withdrawal->status, ['approved', 'rejected'])) {
            return redirect()->route('admin.withdrawals.index')
                ->with('status', 'This withdrawal is already processed.');
        }

        DB::transaction(function () use ($withdrawal) {
            $user = $withdrawal->user;

            if ($user->coins < $withdrawal->amount) {
                throw new \Exception('User does not have enough coins.');
            }

            // coins কমানো
            $user->coins -= $withdrawal->amount;
            $user->save();

            // wallet transaction লগ
            WalletTransaction::create([
                'user_id'       => $user->id,
                'type'          => 'withdraw',
                'amount'        => $withdrawal->amount,
                'coins_change'  => -1 * $withdrawal->amount,
                'balance_after' => $user->coins, // deduct করার পরের balance
            ]);

            // status update
            $withdrawal->status = 'approved';
            $withdrawal->save();
        });

        return redirect()->route('admin.withdrawals.index')
            ->with('status', 'Withdrawal approved successfully!');
    }

    public function reject($id)
    {
        $admin = auth()->user();

        if (!$admin || $admin->email !== 'freelancermehedi400@gmail.com') {
            abort(403, 'Access denied');
        }

        $withdrawal = Withdrawal::findOrFail($id);

        if (in_array($withdrawal->status, ['approved', 'rejected'])) {
            return redirect()->route('admin.withdrawals.index')
                ->with('status', 'This withdrawal is already processed.');
        }

        $withdrawal->status = 'rejected';
        $withdrawal->save();

        return redirect()->route('admin.withdrawals.index')
            ->with('status', 'Withdrawal rejected.');
    }
}

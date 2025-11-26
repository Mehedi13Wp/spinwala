<?php

namespace App\Http\Controllers;

use App\Models\GameSetting;
use Illuminate\Http\Request;

class AdminGameSettingController extends Controller
{
    // একটা মাত্র row ধরে কাজ করব
    protected function getSettings(): GameSetting
    {
        return GameSetting::first() ?? new GameSetting([
            'spins_per_day'      => 10,
            'min_spin_reward'    => 10,
            'max_spin_reward'    => 50,
            'coins_per_dollar'   => 1000,
            'min_withdraw_coins' => 50,
        ]);
    }

    // ফর্ম দেখানো
    public function edit()
    {
        $settings = $this->getSettings();

        return view('admin.settings', compact('settings'));
    }

    // ফর্ম সাবমিট হলে সেভ করা
    public function update(Request $request)
    {
        $request->validate([
            'spins_per_day'      => 'required|integer|min:1|max:100',
            'min_spin_reward'    => 'required|integer|min:0|max:100000',
            'max_spin_reward'    => 'required|integer|min:0|max:100000',
            'coins_per_dollar'   => 'required|integer|min:1|max:1000000',
            'min_withdraw_coins' => 'required|integer|min:1|max:1000000',
        ]);

        $min = (int) $request->min_spin_reward;
        $max = (int) $request->max_spin_reward;

        // ভুল করে min > max দিলে অটো ঠিক করে দেই
        if ($min > $max) {
            [$min, $max] = [$max, $min];
        }

        $settings = GameSetting::first() ?? new GameSetting();
        $settings->spins_per_day      = (int) $request->spins_per_day;
        $settings->min_spin_reward    = $min;
        $settings->max_spin_reward    = $max;
        $settings->coins_per_dollar   = (int) $request->coins_per_dollar;
        $settings->min_withdraw_coins = (int) $request->min_withdraw_coins;
        $settings->save();

        return redirect()
            ->route('admin.settings.edit')
            ->with('success', 'Game settings updated successfully ✅');
    }
}

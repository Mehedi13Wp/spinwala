@extends('layouts.app')

@section('content')
<div class="sw-page-wrapper" style="max-width:480px;margin:0 auto;padding:20px;color:#e5e7eb;">
    <div class="sw-card" style="background:radial-gradient(circle at top left,#1f2937,#020617);border-radius:32px;padding:24px 20px;box-shadow:0 20px 60px rgba(0,0,0,0.75);">

        <div style="margin-bottom:18px;">
            <div style="font-size:24px;font-weight:800;color:white;">Game settings</div>
            <div style="font-size:13px;color:#9ca3af;margin-top:4px;">
                Control daily spins, rewards & conversion rates.
            </div>
        </div>

        @if(session('success'))
            <div style="margin-bottom:12px;padding:10px 12px;border-radius:999px;font-size:13px;background:rgba(22,163,74,0.15);color:#bbf7d0;border:1px solid rgba(34,197,94,0.5);">
                ✅ {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div style="margin-bottom:12px;padding:10px 12px;border-radius:14px;font-size:13px;background:rgba(220,38,38,0.12);color:#fecaca;border:1px solid rgba(248,113,113,0.4);">
                <b>Error:</b> please fix the fields below.
            </div>
        @endif

        <form method="POST" action="{{ route('admin.settings.update') }}">
            @csrf

            <div style="margin-bottom:14px;">
                <label style="display:block;font-size:13px;font-weight:600;color:#e5e7eb;margin-bottom:4px;">
                    Max spins per day
                </label>
                <input type="number" name="max_spins_per_day"
                       value="{{ old('max_spins_per_day', $settings->spins_per_day ?? 2) }}"
                       style="width:100%;padding:10px 14px;border-radius:999px;border:1px solid #1f2937;background:#020617;color:white;font-size:14px;outline:none;">
                <div style="font-size:11px;color:#6b7280;margin-top:3px;">
                    Total free spins allowed per user per day.
                </div>
            </div>

            <div style="margin-bottom:14px;">
                <label style="display:block;font-size:13px;font-weight:600;color:#e5e7eb;margin-bottom:4px;">
                    Min spin reward (coins)
                </label>
                <input type="number" name="min_spin_reward"
                       value="{{ old('min_spin_reward', $settings->min_spin_reward ?? 10) }}"
                       style="width:100%;padding:10px 14px;border-radius:999px;border:1px solid #1f2937;background:#020617;color:white;font-size:14px;outline:none;">
            </div>

            <div style="margin-bottom:14px;">
                <label style="display:block;font-size:13px;font-weight:600;color:#e5e7eb;margin-bottom:4px;">
                    Max spin reward (coins)
                </label>
                <input type="number" name="max_spin_reward"
                       value="{{ old('max_spin_reward', $settings->max_spin_reward ?? 30) }}"
                       style="width:100%;padding:10px 14px;border-radius:999px;border:1px solid #1f2937;background:#020617;color:white;font-size:14px;outline:none;">
            </div>

            <div style="margin-bottom:14px;">
                <label style="display:block;font-size:13px;font-weight:600;color:#e5e7eb;margin-bottom:4px;">
                    Coins per $1
                </label>
                <input type="number" name="coins_per_dollar"
                       value="{{ old('coins_per_dollar', $settings->coins_per_dollar ?? 400) }}"
                       style="width:100%;padding:10px 14px;border-radius:999px;border:1px solid #1f2937;background:#020617;color:white;font-size:14px;outline:none;">
                <div style="font-size:11px;color:#6b7280;margin-top:3px;">
                    Used for showing “X coins ≈ \$1”.
                </div>
            </div>

            <div style="margin-bottom:14px;">
                <label style="display:block;font-size:13px;font-weight:600;color:#e5e7eb;margin-bottom:4px;">
                    Min deposit (coins)
                </label>
                <input type="number" name="min_deposit_coins"
                       value="{{ old('min_deposit_coins',  $settings->min_deposit_coins ?? 400) }}"
                       style="width:100%;padding:10px 14px;border-radius:999px;border:1px solid #1f2937;background:#020617;color:white;font-size:14px;outline:none;">
            </div>

            <div style="margin-bottom:18px;">
                <label style="display:block;font-size:13px;font-weight:600;color:#e5e7eb;margin-bottom:4px;">
                    Min withdrawal (coins)
                </label>
                <input type="number" name="min_withdraw_coins"
                       value="{{ old('min_withdraw_coins', $settings->min_withdraw_coins ?? 400) }}"
                       style="width:100%;padding:10px 14px;border-radius:999px;border:1px solid #1f2937;background:#020617;color:white;font-size:14px;outline:none;">
            </div>

            <button type="submit"
                style="width:100%;margin-top:4px;padding:12px 0;border:none;border-radius:999px;
                       background:linear-gradient(90deg,#6366f1,#a855f7);color:white;
                       font-weight:700;font-size:15px;box-shadow:0 10px 30px rgba(79,70,229,0.5);">
                💾 Save settings
            </button>
        </form>

        <a href="{{ route('admin.dashboard') }}"
           style="display:block;margin-top:18px;font-size:13px;color:#60a5fa;text-decoration:none;">
            ← Back to Admin dashboard
        </a>
    </div>
</div>
@endsection

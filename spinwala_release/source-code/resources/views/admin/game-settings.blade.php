@extends('layouts.app')

@section('content')
<style>
    .sw-settings-wrapper{
        max-width:480px;
        margin:0 auto;
    }
    .sw-settings-card{
        background:radial-gradient(circle at top left,#1f2937,#020617);
        border-radius:26px;
        padding:20px 20px 22px;
        box-shadow:0 24px 60px rgba(0,0,0,.9);
        color:#f9fafb;
    }
    .sw-settings-title{
        font-size:22px;
        font-weight:800;
        margin-bottom:4px;
    }
    .sw-settings-sub{
        font-size:13px;
        color:#9ca3af;
        margin-bottom:14px;
    }
    .sw-alert{
        padding:8px 10px;
        border-radius:10px;
        font-size:13px;
        margin-bottom:10px;
    }
    .sw-alert-success{
        background:rgba(22,163,74,.18);
        border:1px solid rgba(34,197,94,.7);
        color:#bbf7d0;
    }
    .sw-alert-error{
        background:rgba(220,38,38,.18);
        border:1px solid rgba(248,113,113,.8);
        color:#fecaca;
    }
    .sw-field{
        margin-bottom:10px;
    }
    .sw-label-row{
        display:flex;
        justify-content:space-between;
        align-items:center;
        font-size:13px;
        margin-bottom:4px;
    }
    .sw-label{
        font-weight:600;
    }
    .sw-hint{
        font-size:11px;
        color:#9ca3af;
    }
    .sw-input{
        width:100%;
        border-radius:999px;
        border:1px solid #111827;
        background:#020617;
        color:#f9fafb;
        padding:8px 12px;
        font-size:14px;
        outline:none;
    }
    .sw-input:focus{
        border-color:#6366f1;
        box-shadow:0 0 0 1px rgba(99,102,241,.6);
    }
    .sw-settings-row{
        display:flex;
        gap:8px;
    }
    .sw-settings-row .sw-field{
        flex:1;
    }
    .sw-save-btn{
        margin-top:8px;
        width:100%;
        border:none;
        border-radius:999px;
        padding:10px 14px;
        font-size:15px;
        font-weight:700;
        background:linear-gradient(90deg,#22c55e,#16a34a);
        color:#fff;
        box-shadow:0 16px 40px rgba(22,163,74,.8);
    }
    .sw-settings-back{
        display:block;
        margin-top:14px;
        font-size:13px;
        color:#9ca3af;
        text-decoration:none;
    }
    .sw-settings-back:hover{
        text-decoration:underline;
    }
</style>

<div class="sw-settings-wrapper">
    <div class="sw-settings-card">
        <div class="sw-settings-title">Game Settings</div>
        <div class="sw-settings-sub">
            Control daily spin limits, rewards, coin rates and minimum withdrawal.
        </div>

        @if(session('success'))
            <div class="sw-alert sw-alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="sw-alert sw-alert-error">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.settings.update') }}">
            @csrf

            {{-- Spins per day --}}
            <div class="sw-field">
                <div class="sw-label-row">
                    <span class="sw-label">Spins per day</span>
                    <span class="sw-hint">How many free spins each user gets daily</span>
                </div>
                <input
                    type="number"
                    name="spins_per_day"
                    class="sw-input"
                    min="1"
                    max="100"
                    value="{{ old('spins_per_day', $settings->spins_per_day ?? 10) }}"
                >
            </div>

            {{-- Spin reward min / max --}}
            <div class="sw-settings-row">
                <div class="sw-field">
                    <div class="sw-label-row">
                        <span class="sw-label">Min spin reward</span>
                    </div>
                    <input
                        type="number"
                        name="min_spin_reward"
                        class="sw-input"
                        min="1"
                        value="{{ old('min_spin_reward', $settings->min_spin_reward ?? 5) }}"
                    >
                </div>
                <div class="sw-field">
                    <div class="sw-label-row">
                        <span class="sw-label">Max spin reward</span>
                    </div>
                    <input
                        type="number"
                        name="max_spin_reward"
                        class="sw-input"
                        min="1"
                        value="{{ old('max_spin_reward', $settings->max_spin_reward ?? 30) }}"
                    >
                </div>
            </div>

            {{-- Coins per dollar --}}
            <div class="sw-field">
                <div class="sw-label-row">
                    <span class="sw-label">Coins per $1</span>
                    <span class="sw-hint">Used for deposits and UI text</span>
                </div>
                <input
                    type="number"
                    name="coins_per_dollar"
                    class="sw-input"
                    min="1"
                    value="{{ old('coins_per_dollar', $settings->coins_per_dollar ?? 1000) }}"
                >
            </div>

            {{-- Min withdraw coins --}}
            <div class="sw-field">
                <div class="sw-label-row">
                    <span class="sw-label">Minimum withdraw (coins)</span>
                    <span class="sw-hint">Users must reach at least this amount</span>
                </div>
                <input
                    type="number"
                    name="min_withdraw_coins"
                    class="sw-input"
                    min="1"
                    value="{{ old('min_withdraw_coins', $settings->min_withdraw_coins ?? 50) }}"
                >
            </div>

            <button type="submit" class="sw-save-btn">
                💾 Update settings
            </button>
        </form>

        <a href="{{ route('admin.dashboard') }}" class="sw-settings-back">
            ← Back to dashboard
        </a>
    </div>
</div>
@endsection

@extends('layout')

@section('content')
<style>
    .sw-card {
        max-width: 520px;
        margin: 0 auto;
        padding: 20px 18px 22px;
        background: radial-gradient(circle at top left, #0f172a 0, #020617 55%);
        border-radius: 22px;
        box-shadow: 0 18px 45px rgba(0,0,0,.8);
        border: 1px solid rgba(148,163,184,.3);
    }
    .sw-title {
        font-size: 22px;
        font-weight: 800;
        margin-bottom: 4px;
    }
    .sw-sub {
        font-size: 13px;
        color: #9ca3af;
        margin-bottom: 16px;
    }
    .sw-section-title{
        font-size: 14px;
        font-weight: 700;
        margin-top: 8px;
        margin-bottom: 4px;
    }
    .sw-label {
        font-size: 13px;
        font-weight: 600;
        margin-top: 10px;
        margin-bottom: 4px;
    }
    .sw-help {
        font-size: 11px;
        color: #9ca3af;
        margin-top: 2px;
    }
    .sw-input {
        width: 100%;
        padding: 10px 11px;
        border-radius: 10px;
        border: 1px solid #111827;
        background: #020617;
        color: #e5e7eb;
        font-size: 13px;
        outline: none;
    }
    .sw-input:focus {
        border-color: #22c55e;
        box-shadow: 0 0 0 1px rgba(34,197,94,.6);
    }
    .sw-row{
        display:flex;
        gap:10px;
    }
    .sw-row > div{
        flex:1;
    }
    .sw-btn-primary{
        width:100%;
        margin-top:16px;
        padding:11px 14px;
        border-radius:999px;
        border:none;
        font-size:14px;
        font-weight:700;
        color:#fff;
        background:linear-gradient(90deg,#22c55e,#16a34a);
        box-shadow:0 16px 40px rgba(22,163,74,.7);
    }
    .sw-badge{
        display:inline-block;
        font-size:11px;
        padding:2px 8px;
        border-radius:999px;
        background:rgba(15,118,110,.2);
        border:1px solid rgba(34,197,94,.6);
        color:#a7f3d0;
        margin-left:4px;
    }
    .sw-alert{
        margin-bottom:10px;
        padding:8px 10px;
        border-radius:10px;
        font-size:13px;
        background:rgba(22,163,74,.15);
        border:1px solid rgba(34,197,94,.7);
        color:#bbf7d0;
    }
    .sw-back-link{
        display:inline-block;
        margin-top:14px;
        font-size:13px;
        color:#9ca3af;
        text-decoration:none;
    }
    .sw-back-link:hover{
        color:#e5e7eb;
    }
</style>

<div class="sw-card">
    <div class="sw-title">
        Game settings
        <span class="sw-badge">Global</span>
    </div>
    <div class="sw-sub">
        Configure daily spins, reward range and withdraw rules for all players.
    </div>

    @if(session('success'))
        <div class="sw-alert">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="sw-alert" style="background:rgba(239,68,68,.15);border-color:rgba(248,113,113,.8);color:#fecaca;">
            <strong>Validation error:</strong>
            <ul style="margin:4px 0 0 16px;font-size:12px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.settings.update') }}" method="POST">
        @csrf

        <div class="sw-section-title">Spin rules</div>

        <label class="sw-label">Spins per day (per user)</label>
        <input
            type="number"
            name="spins_per_day"
            class="sw-input"
            min="1"
            max="100"
            value="{{ old('spins_per_day', $settings->spins_per_day) }}"
        >
        <div class="sw-help">How many times each player can spin in 24 hours.</div>

        <div class="sw-row">
            <div>
                <label class="sw-label">Min reward per spin (coins)</label>
                <input
                    type="number"
                    name="min_spin_reward"
                    class="sw-input"
                    min="0"
                    value="{{ old('min_spin_reward', $settings->min_spin_reward) }}"
                >
            </div>
            <div>
                <label class="sw-label">Max reward per spin (coins)</label>
                <input
                    type="number"
                    name="max_spin_reward"
                    class="sw-input"
                    min="0"
                    value="{{ old('max_spin_reward', $settings->max_spin_reward) }}"
                >
            </div>
        </div>
        <div class="sw-help">Random reward will be generated between min → max coins.</div>

        <div class="sw-section-title" style="margin-top:14px;">Economy</div>

        <label class="sw-label">Coins required for \$1</label>
        <input
            type="number"
            name="coins_per_dollar"
            class="sw-input"
            min="1"
            value="{{ old('coins_per_dollar', $settings->coins_per_dollar) }}"
        >
        <div class="sw-help">Example: 1000 = 1000 coins equals 1 USD.</div>

        <label class="sw-label">Minimum withdraw (coins)</label>
        <input
            type="number"
            name="min_withdraw_coins"
            class="sw-input"
            min="1"
            value="{{ old('min_withdraw_coins', $settings->min_withdraw_coins) }}"
        >
        <div class="sw-help">Player must reach at least this many coins to request withdraw.</div>

        <button type="submit" class="sw-btn-primary">
            💾 Save settings
        </button>
    </form>

    <a href="{{ route('admin.dashboard') }}" class="sw-back-link">
        ← Back to admin dashboard
    </a>
</div>
@endsection

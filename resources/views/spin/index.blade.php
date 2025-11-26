@extends('layouts.app')

@section('content')
<style>
    .sw-page-wrapper{
        max-width:480px;
        margin:0 auto;
    }
    .sw-card{
        background:radial-gradient(circle at top left,#111827,#020617);
        border-radius:26px;
        padding:20px 20px 22px;
        box-shadow:0 24px 60px rgba(0,0,0,.9);
        color:#f9fafb;
    }
    .sw-header-row{
        display:flex;
        justify-content:space-between;
        align-items:center;
        margin-bottom:14px;
    }
    .sw-title{
        font-size:24px;
        font-weight:800;
    }
    .sw-subtitle{
        font-size:13px;
        color:#9ca3af;
    }
    .sw-logout-btn{
        border:none;
        border-radius:999px;
        padding:7px 14px;
        font-size:13px;
        font-weight:700;
        background:linear-gradient(90deg,#fb7185,#ef4444);
        color:#fff;
        box-shadow:0 12px 30px rgba(248,113,113,.8);
    }
    .sw-top-buttons{
        display:flex;
        gap:10px;
        margin-top:14px;
        margin-bottom:14px;
        flex-wrap:wrap;
    }
    .sw-btn{
        flex:1;
        text-align:center;
        border-radius:999px;
        padding:10px 0;
        font-size:14px;
        font-weight:700;
        text-decoration:none;
        color:#fff;
        border:none;
        display:block;
    }
    .sw-btn-green{
        background:linear-gradient(90deg,#22c55e,#16a34a);
        box-shadow:0 14px 35px rgba(22,163,74,.8);
    }
    .sw-btn-orange{
        background:linear-gradient(90deg,#fb923c,#f97316);
        box-shadow:0 14px 35px rgba(249,115,22,.8);
    }
    .sw-btn-blue{
        background:linear-gradient(90deg,#3b82f6,#2563eb);
        box-shadow:0 14px 35px rgba(37,99,235,.8);
    }
    .sw-balance{
        font-size:14px;
        margin-bottom:6px;
    }
    .sw-balance span{
        font-weight:700;
    }
    .sw-wheel-wrapper{
        margin:16px auto 10px;
        width:220px;
        height:220px;
        border-radius:50%;
        background:conic-gradient(#facc15 0 90deg,#22c55e 90deg 180deg,#6366f1 180deg 270deg,#f97316 270deg 360deg);
        display:flex;
        align-items:center;
        justify-content:center;
        position:relative;
    }
    .sw-wheel-inner{
        width:150px;
        height:150px;
        border-radius:50%;
        background:#020617;
        display:flex;
        flex-direction:column;
        align-items:center;
        justify-content:center;
    }
    .sw-wheel-coins{
        font-size:26px;
        font-weight:800;
    }
    .sw-wheel-label{
        font-size:11px;
        color:#9ca3af;
        margin-top:2px;
    }
    .sw-pointer{
        position:absolute;
        top:-10px;
        left:50%;
        transform:translateX(-50%);
        width:0;
        height:0;
        border-left:10px solid transparent;
        border-right:10px solid transparent;
        border-bottom:18px solid #f97316;
    }
    .sw-spin-btn{
        width:100%;
        margin-top:10px;
        border:none;
        border-radius:999px;
        padding:12px 16px;
        font-size:16px;
        font-weight:800;
        background:linear-gradient(90deg,#22c55e,#16a34a);
        color:#fff;
        box-shadow:0 18px 45px rgba(22,163,74,.9);
        display:flex;
        align-items:center;
        justify-content:center;
        gap:6px;
    }
    .sw-spin-caption{
        text-align:center;
        margin-top:8px;
        font-size:13px;
        color:#9ca3af;
    }
    .sw-meta-row{
        margin-top:10px;
        font-size:11px;
        color:#9ca3af;
        display:flex;
        gap:10px;
        align-items:center;
        flex-wrap:wrap;
    }
    .sw-dot{
        width:4px;
        height:4px;
        border-radius:50%;
        background:#9ca3af;
    }
    .sw-alert{
        margin-bottom:10px;
        padding:8px 12px;
        border-radius:999px;
        font-size:13px;
        background:#16a34a;
        color:#fff;
        text-align:center;
    }

    .sw-leaderboard{
        margin-top:16px;
        padding-top:12px;
        border-top:1px solid rgba(148,163,184,.35);
    }
    .sw-leader-title{
        font-size:14px;
        font-weight:700;
        margin-bottom:4px;
    }
    .sw-leader-sub{
        font-size:11px;
        color:#9ca3af;
        margin-bottom:6px;
    }
    .sw-leader-list{
        list-style:none;
        padding:0;
        margin:0;
    }
    .sw-leader-item{
        display:flex;
        justify-content:space-between;
        align-items:center;
        padding:6px 0;
        font-size:12px;
    }
    .sw-leader-rank{
        font-weight:700;
        width:20px;
    }
    .sw-leader-email{
        flex:1;
        margin:0 6px;
        color:#e5e7eb;
        overflow:hidden;
        text-overflow:ellipsis;
        white-space:nowrap;
    }
    .sw-leader-coins{
        font-weight:700;
        font-size:12px;
    }
    .sw-admin-btn-wrap{
        margin-top:12px;
    }
    .sw-admin-full-btn{
        display:block;
        width:100%;
        text-align:center;
        border-radius:999px;
        padding:10px 0;
        font-size:14px;
        font-weight:700;
        text-decoration:none;
        color:#fff;
        background:linear-gradient(90deg,#6366f1,#8b5cf6);
        box-shadow:0 16px 40px rgba(79,70,229,.8);
    }
</style>

@php
    use Illuminate\Support\Facades\Auth;
    use App\Models\GameSetting;
    use App\Models\User;

    // নিরাপত্তার জন্য ভিউ থেকে আবারও নিয়ে নিচ্ছি
    $settings = $settings ?? GameSetting::first();
    $user     = $user ?? Auth::user();
    $maxSpins = $settings->spins_per_day ?? 0;

    $leaders = User::orderBy('coins','desc')->limit(5)->get();
@endphp

<div class="sw-page-wrapper">

    @if(session('success'))
        <div class="sw-alert">{{ session('success') }}</div>
    @endif

    <div class="sw-card">
        <div class="sw-header-row">
            <div>
                <div class="sw-title">SpinWala</div>
                <div class="sw-subtitle">
                    Tap to spin & collect daily coins.
                    ({{ $settings->spins_per_day }} spins/day ·
                    {{ $settings->min_spin_reward }}–{{ $settings->max_spin_reward }} coins each)
                </div>
            </div>

            @auth
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="sw-logout-btn" type="submit">Logout</button>
                </form>
            @endauth
        </div>

        <div class="sw-top-buttons">
            @auth
                <a href="{{ route('deposit.index') }}" class="sw-btn sw-btn-green">Deposit</a>
                <a href="{{ route('withdraw.index') }}" class="sw-btn sw-btn-orange">Withdraw</a>
                <a href="{{ route('wallet.history') }}" class="sw-btn sw-btn-blue">Wallet History</a>
            @else
                <a href="{{ route('login.show') }}" class="sw-btn sw-btn-green">Login</a>
                <a href="{{ route('login.show') }}" class="sw-btn sw-btn-orange">Register</a>
            @endauth
        </div>

        {{-- Total balance --}}
        <div class="sw-balance">
            Total balance:
            <span id="balanceCoins">{{ $user->coins ?? 0 }}</span> coins
            <span style="color:#9ca3af;">({{ $settings->coins_per_dollar }} coins ≈ $1)</span>
        </div>

        {{-- Spins today / left --}}
        <div class="sw-balance">
            Spins today:
            <span id="spinsToday">{{ $user->spins_today ?? 0 }}/{{ $maxSpins }}</span>
            · Spins left:
            <span id="spinsLeft">
                @php
                    $used = $user->spins_today ?? 0;
                    $left = $maxSpins - $used;
                    if ($left < 0) $left = 0;
                    echo $left;
                @endphp
            </span>
        </div>

        {{-- Wheel --}}
        <div class="sw-wheel-wrapper" id="spinWheel">
            <div class="sw-pointer"></div>
            <div class="sw-wheel-inner">
                <div class="sw-wheel-coins" id="currentCoins">
                    {{ $user->coins ?? 0 }}
                </div>
                <div class="sw-wheel-label">COINS</div>
            </div>
        </div>

        {{-- Spin Button --}}
        @guest
            <button class="sw-spin-btn" type="button" disabled>
                🎡 Spin Now
            </button>
            <div class="sw-spin-caption">Please login to start spinning.</div>
        @else
            <button class="sw-spin-btn" type="button" id="spinButton">
                🎡 Spin Now
            </button>
            <div class="sw-spin-caption" id="spinMessage">
                Tap "Spin Now" to start.
            </div>
        @endguest

        <div class="sw-meta-row">
            🎯 Fair RNG
            <span class="sw-dot"></span>
            💰 {{ $settings->coins_per_dollar }} coins ≈ $1
            <span class="sw-dot"></span>
            📱 Mobile first
        </div>

        {{-- Leaderboard --}}
        <div class="sw-leaderboard">
            <div class="sw-leader-title">Today’s top winners</div>

            @if($leaders->isEmpty())
                <div class="sw-leader-sub">
                    No winners yet. Be the first to reach the top!
                </div>
            @else
                <div class="sw-leader-sub">
                    Top 5 users by total coins.
                </div>
                <ul class="sw-leader-list">
                    @foreach($leaders as $idx => $leader)
                        <li class="sw-leader-item">
                            <span class="sw-leader-rank">#{{ $idx + 1 }}</span>
                            <span class="sw-leader-email">
                                {{ $leader->email }}
                            </span>
                            <span class="sw-leader-coins">
                                {{ $leader->coins }} coins
                            </span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        {{-- Admin full-width button --}}
        @auth
            @if(auth()->user()->email === 'freelancermehedi400@gmail.com')
                <div class="sw-admin-btn-wrap">
                    <a href="{{ route('admin.dashboard') }}" class="sw-admin-full-btn">
                        🔧 Admin Dashboard
                    </a>
                </div>
            @endif
        @endauth
    </div>
</div>

@auth
<script>
document.addEventListener('DOMContentLoaded', function () {

    const spinBtn      = document.getElementById('spinButton');
    if (!spinBtn) return;

    const wheel        = document.getElementById('spinWheel');
    const wheelCoins   = document.getElementById('currentCoins');
    const balanceCoins = document.getElementById('balanceCoins');
    const spinsTodayEl = document.getElementById('spinsToday');
    const spinsLeftEl  = document.getElementById('spinsLeft');
    const spinMsgEl    = document.getElementById('spinMessage');

    spinBtn.addEventListener('click', function () {

        spinBtn.disabled = true;
        spinMsgEl.textContent = "Spinning...";

        fetch("{{ route('spin.action') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}",
                "Accept": "application/json"
            },
            body: JSON.stringify({})
        })
        .then(async function(res) {

            // যদি server থেকে 500/404 আসে
            if (!res.ok) {
                const text = await res.text();
                console.log("Spin error response:", text);
                spinMsgEl.textContent = "Something went wrong, please try again.";
                spinBtn.disabled = false;
                return null;
            }

            return res.json();
        })
        .then(function(data) {

            if (!data) {
                return;
            }

            if (!data.success) {
                spinMsgEl.textContent = data.message || "Something went wrong, please try again.";
                spinBtn.disabled = false;
                return;
            }

            // এনিমেশন
            var angle = 720 + Math.floor(Math.random() * 360);
            wheel.style.transition = "transform 1.2s ease-out";
            wheel.style.transform  = "rotate(" + angle + "deg)";

            setTimeout(function () {

                // 🎯 Wheel এ শুধু এই স্পিনের reward দেখাবে
                wheelCoins.textContent = data.reward;

                // 💰 উপরে total balance আপডেট
                balanceCoins.textContent = data.coins;

                // 🔁 spins today / left আপডেট
                if (typeof data.spins_today !== "undefined" && typeof data.max_spins !== "undefined") {
                    spinsTodayEl.textContent = data.spins_today + "/" + data.max_spins;
                }
                if (typeof data.spins_left !== "undefined") {
                    spinsLeftEl.textContent  = data.spins_left;
                }

                spinMsgEl.textContent = "You won " + data.reward + " coins!";
                spinBtn.disabled = (data.spins_left <= 0);

            }, 1200);
        })
        .catch(function(error) {
            console.log(error);
            spinMsgEl.textContent = "Something went wrong, please try again.";
            spinBtn.disabled = false;
        });

    });
});
</script>
@endauth

@endsection
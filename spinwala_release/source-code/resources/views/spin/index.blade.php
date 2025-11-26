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
        gap:12px;
        margin-top:14px;
        margin-bottom:14px;
    }
    .sw-btn{
        flex:1;
        text-align:center;
        border-radius:999px;
        padding:10px 0;
        font-size:15px;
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
    .sw-balance{
        font-size:14px;
        margin-bottom:8px;
    }
    .sw-balance span{
        font-weight:700;
    }
    .sw-wheel-wrapper{
        margin:16px auto 10px;
        width:220px;
        height:220px;
        border-radius:50%;
        background:
            conic-gradient(#facc15 0 90deg,#22c55e 90deg 180deg,#6366f1 180deg 270deg,#f97316 270deg 360deg);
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
        width:4px;height:4px;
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
    .sw-error-msg{
        margin-top:6px;
        font-size:12px;
        color:#f97373;
        text-align:center;
    }

    /* Leaderboard */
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
</style>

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
                    ({{ $maxSpins }} spins/day · {{ $settings->min_spin_reward }}–{{ $settings->max_spin_reward }} coins each)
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
            @else
                <a href="{{ route('login.show') }}" class="sw-btn sw-btn-green">Login</a>
                <a href="{{ route('login.show') }}" class="sw-btn sw-btn-orange">Register</a>
            @endauth
        </div>

        <div class="sw-balance">
            Total balance:
            <span>{{ $user->coins ?? 0 }} coins</span>
            <span style="color:#9ca3af;">({{ $settings->coins_per_dollar }} coins ≈ $1)</span>
        </div>
        <div class="sw-balance">
            Spins today:
            <span>{{ $user->spins_today ?? 0 }}/{{ $maxSpins }}</span>
            · Spins left:
            <span>{{ $user->spins_left ?? $maxSpins }}</span>
        </div>

        <div class="sw-wheel-wrapper" id="spinWheel">
            <div class="sw-pointer"></div>
            <div class="sw-wheel-inner">
                <div class="sw-wheel-coins" id="currentCoins">
                    {{ $user->coins ?? 0 }}
                </div>
                <div class="sw-wheel-label">COINS</div>
            </div>
        </div>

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

        {{-- ADMIN DASHBOARD BUTTON (ONLY YOU) --}}
        @auth
            @if(auth()->user()->email === 'freelancermehedi400@gmail.com')
                <a href="{{ route('admin.dashboard') }}"
                   style="
                        display:block;
                        margin-top:18px;
                        margin-bottom:10px;
                        background:linear-gradient(90deg,#4f46e5,#06b6d4);
                        padding:12px 0;
                        text-align:center;
                        font-size:15px;
                        font-weight:800;
                        color:white;
                        border-radius:16px;
                        text-decoration:none;
                        box-shadow:0 18px 45px rgba(79,70,229,0.6);
                   ">
                    🛠 Admin Dashboard
                </a>
            @endif
        @endauth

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
    </div>
</div>

@auth
<script>
document.addEventListener('DOMContentLoaded', function () {
    const spinBtn   = document.getElementById('spinButton');
    const wheel     = document.getElementById('spinWheel');
    const coinsEl   = document.getElementById('currentCoins');
    const spinMsgEl = document.getElementById('spinMessage');

    if (!spinBtn) return;

    spinBtn.addEventListener('click', function () {
        spinBtn.disabled = true;
        spinMsgEl.textContent = 'Spinning...';

        fetch("{{ route('spin.action') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
            },
            body: JSON.stringify({})
        })
        .then(res => res.json())
        .then(data => {
            if (!data.success) {
                spinMsgEl.textContent = data.message || 'Something went wrong.';
                spinBtn.disabled = false;
                return;
            }

            const angle = 720 + Math.floor(Math.random() * 360);
            wheel.style.transition = 'transform 1.2s ease-out';
            wheel.style.transform = 'rotate(' + angle + 'deg)';

            setTimeout(() => {
                coinsEl.textContent = data.coins;
                spinMsgEl.textContent =
                    'You got ' + data.reward + ' coins! Spins left: ' + data.spins_left;
                spinBtn.disabled = data.spins_left <= 0;
            }, 1200);
        })
        .catch(() => {
            spinMsgEl.textContent = 'Network error, please try again.';
            spinBtn.disabled = false;
        });
    });
});
</script>
@endauth
@endsection

@extends('layout')

@section('content')
<style>
    .w-header-row{
        display:flex;
        justify-content:space-between;
        align-items:center;
        margin-bottom:16px;
    }
    .w-title{
        font-size:22px;
        font-weight:800;
    }
    .w-sub{
        font-size:13px;
        color:#9ca3af;
        margin-top:2px;
    }
    .w-back-btn{
        font-size:12px;
        color:#9ca3af;
        text-decoration:none;
        padding:6px 10px;
        border-radius:999px;
        border:1px solid rgba(148,163,184,.5);
    }

    .w-balance-card{
        margin-bottom:14px;
        padding:14px 14px 12px;
        border-radius:20px;
        background:radial-gradient(circle at top,#020617,#020617 45%,#000 100%);
        border:1px solid rgba(148,163,184,.35);
        box-shadow:0 14px 40px rgba(0,0,0,.7);
    }
    .w-balance-label{
        font-size:13px;
        color:#9ca3af;
    }
    .w-balance-value{
        font-size:32px;
        font-weight:800;
        margin-top:2px;
    }
    .w-balance-sub{
        font-size:12px;
        color:#9ca3af;
        margin-top:4px;
    }

    .w-actions{
        display:flex;
        gap:10px;
        margin:14px 0;
    }
    .w-btn{
        flex:1;
        text-align:center;
        padding:10px 0;
        border-radius:999px;
        font-size:14px;
        font-weight:700;
        border:none;
        text-decoration:none;
        display:inline-block;
        box-shadow:0 14px 32px rgba(0,0,0,.6);
    }
    .w-btn-deposit{
        background:linear-gradient(90deg,#22c55e,#16a34a);
        color:#fff;
        box-shadow:0 14px 35px rgba(22,163,74,.7);
    }
    .w-btn-withdraw{
        background:linear-gradient(90deg,#f97316,#ea580c);
        color:#fff;
        box-shadow:0 14px 35px rgba(234,88,12,.7);
    }

    .w-stats-grid{
        display:grid;
        grid-template-columns:repeat(2,minmax(0,1fr));
        gap:10px;
        margin-bottom:14px;
    }
    .w-stat-card{
        padding:10px 10px;
        border-radius:16px;
        background:#020617;
        border:1px solid rgba(51,65,85,.8);
        font-size:12px;
    }
    .w-stat-label{
        color:#9ca3af;
        margin-bottom:4px;
    }
    .w-stat-value{
        font-size:16px;
        font-weight:700;
    }

    .w-list-title{
        font-size:13px;
        color:#9ca3af;
        margin:6px 0 4px;
    }
    .w-tx-item{
        padding:8px 10px;
        border-radius:12px;
        background:#020617;
        border:1px solid rgba(31,41,55,.8);
        display:flex;
        justify-content:space-between;
        align-items:flex-start;
        margin-top:6px;
        font-size:12px;
    }
    .w-tx-main{
        display:flex;
        flex-direction:column;
        gap:2px;
    }
    .w-tx-type{
        font-weight:600;
    }
    .w-tx-date{
        color:#9ca3af;
        font-size:11px;
    }
    .w-tx-amount{
        font-weight:700;
        text-align:right;
    }
    .w-tx-plus{
        color:#4ade80;
    }
    .w-tx-minus{
        color:#f97373;
    }
    .w-empty{
        margin-top:6px;
        font-size:12px;
        color:#9ca3af;
        padding:8px 10px;
        border-radius:12px;
        background:#020617;
        border:1px dashed rgba(55,65,81,.8);
    }
</style>

<div>
    <div class="w-header-row">
        <div>
            <div class="w-title">Wallet</div>
            <div class="w-sub">Track your coins, deposits & withdrawals.</div>
        </div>
        <a href="{{ route('home') }}" class="w-back-btn">
            ← Back to Spin
        </a>
    </div>

    {{-- Balance card --}}
    <div class="w-balance-card">
        <div class="w-balance-label">Current balance</div>
        <div class="w-balance-value">
            {{ number_format($coins) }} <span style="font-size:14px;">coins</span>
        </div>
        <div class="w-balance-sub">
            @php
                $usdApprox = $approxUsd ?? 0;
                $coinsPerDollar = $coinsPerDollar ?? 1000;
            @endphp
            ≈ ${{ number_format($usdApprox, 2) }} USD
            <span style="color:#6b7280;">( {{ $coinsPerDollar }} coins = $1 )</span>
        </div>
    </div>

    {{-- Actions --}}
    <div class="w-actions">
        <a href="{{ route('deposit.index') }}" class="w-btn w-btn-deposit">
            Deposit
        </a>
        <a href="{{ route('withdraw.index') }}" class="w-btn w-btn-withdraw">
            Withdraw
        </a>
    </div>

    {{-- Stats --}}
    <div class="w-stats-grid">
        <div class="w-stat-card">
            <div class="w-stat-label">Total deposited</div>
            <div class="w-stat-value">
                {{ number_format(max(0, $totalDeposited ?? 0)) }} <span style="font-size:11px;">coins</span>
            </div>
        </div>
        <div class="w-stat-card">
            <div class="w-stat-label">Total withdrawn</div>
            <div class="w-stat-value">
                {{ number_format(abs($totalWithdrawn ?? 0)) }} <span style="font-size:11px;">coins</span>
            </div>
        </div>
    </div>

    {{-- Transactions list --}}
    <div>
        <div class="w-list-title">Recent activity</div>

        @forelse($transactions as $tx)
            @php
                $change = (int) ($tx->coins_change ?? 0);
                $type   = $tx->type ?? 'unknown';
            @endphp
            <div class="w-tx-item">
                <div class="w-tx-main">
                    <div class="w-tx-type">
                        {{ ucfirst($type) }}
                    </div>
                    <div class="w-tx-date">
                        {{ $tx->created_at ? $tx->created_at->format('Y-m-d H:i') : '' }}
                    </div>
                </div>
                <div class="w-tx-amount {{ $change >= 0 ? 'w-tx-plus' : 'w-tx-minus' }}">
                    {{ $change >= 0 ? '+' : '' }}{{ $change }} coins
                </div>
            </div>
        @empty
            <div class="w-empty">
                No wallet activity yet. Deposit or spin to generate activity.
            </div>
        @endforelse
    </div>
</div>
@endsection

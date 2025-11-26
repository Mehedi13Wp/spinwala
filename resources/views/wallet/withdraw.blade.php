@extends('layouts.app')

@section('content')
<style>
    .sw-page-wrapper{
        max-width:480px;
        margin:0 auto;
        padding:20px;
        color:#e5e7eb;
    }
    .sw-card{
        background:radial-gradient(circle at top left,#111827,#020617);
        border-radius:26px;
        padding:18px 18px 20px;
        box-shadow:0 24px 60px rgba(0,0,0,.9);
    }
    .sw-title{
        font-size:22px;
        font-weight:800;
        margin-bottom:4px;
    }
    .sw-subtitle{
        font-size:13px;
        color:#9ca3af;
        margin-bottom:12px;
    }
    .sw-balance-box{
        padding:10px 12px;
        border-radius:14px;
        background:rgba(15,23,42,.9);
        border:1px solid rgba(148,163,184,.4);
        font-size:13px;
        margin-bottom:14px;
    }
    .sw-balance-main{
        font-size:15px;
        font-weight:700;
    }
    .sw-balance-sub{
        font-size:11px;
        color:#9ca3af;
    }

    .sw-form-group{
        margin-bottom:10px;
        font-size:13px;
    }
    .sw-label{
        display:block;
        margin-bottom:4px;
        color:#cbd5f5;
        font-weight:500;
    }
    .sw-input,
    .sw-select{
        width:100%;
        border-radius:999px;
        border:none;
        padding:8px 14px;
        font-size:13px;
        background:#020617;
        color:#e5e7eb;
        box-shadow:0 0 0 1px rgba(148,163,184,.4);
        outline:none;
    }
    .sw-input:focus,
    .sw-select:focus{
        box-shadow:0 0 0 1px #38bdf8;
    }

    .sw-submit-btn{
        width:100%;
        border:none;
        border-radius:999px;
        padding:11px 16px;
        margin-top:4px;
        font-size:15px;
        font-weight:700;
        background:linear-gradient(90deg,#fb923c,#f97316);
        color:#fff;
        box-shadow:0 18px 45px rgba(249,115,22,.9);
    }

    .sw-alert{
        margin-bottom:10px;
        padding:8px 12px;
        border-radius:999px;
        font-size:13px;
        text-align:center;
    }
    .sw-alert-success{
        background:#16a34a;
        color:#ecfdf5;
    }
    .sw-alert-error{
        background:#b91c1c;
        color:#fee2e2;
    }

    .sw-section-title{
        margin-top:18px;
        font-size:14px;
        font-weight:700;
    }
    .sw-withdraw-list{
        margin-top:8px;
        display:flex;
        flex-direction:column;
        gap:8px;
    }
    .sw-with-card{
        border-radius:16px;
        padding:8px 10px;
        background:rgba(15,23,42,.95);
        border:1px solid rgba(148,163,184,.3);
        font-size:12px;
    }
    .sw-with-row1{
        display:flex;
        justify-content:space-between;
        align-items:center;
        margin-bottom:4px;
        gap:6px;
    }
    .sw-with-amount{
        font-weight:700;
        color:#facc15;
        white-space:nowrap;
    }
    .sw-with-status-badge{
        display:inline-block;
        padding:2px 9px;
        border-radius:999px;
        font-size:11px;
        font-weight:600;
    }
    .sw-status-pending{
        background:#f97316;
        color:#fff7ed;
    }
    .sw-status-approved{
        background:#22c55e;
        color:#022c22;
    }
    .sw-status-rejected{
        background:#ef4444;
        color:#fee2e2;
    }
    .sw-with-meta{
        font-size:11px;
        color:#9ca3af;
    }

    .sw-empty{
        margin-top:8px;
        padding:10px;
        border-radius:14px;
        background:rgba(15,23,42,.9);
        text-align:center;
        font-size:13px;
        color:#9ca3af;
    }

    .sw-back-link{
        display:block;
        margin-top:14px;
        font-size:13px;
        color:#93c5fd;
        text-decoration:none;
    }
</style>

<div class="sw-page-wrapper">
    <div class="sw-card">
        <div class="sw-title">Withdraw</div>
        <div class="sw-subtitle">
            Cash out your coins to your preferred payment method.
        </div>

        {{-- Alerts --}}
        @if(session('success'))
            <div class="sw-alert sw-alert-success">
                {{ session('success') }}
            </div>
        @endif
        @if($errors->any())
            <div class="sw-alert sw-alert-error">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- Balance box --}}
        <div class="sw-balance-box">
            <div class="sw-balance-main">
                Balance: {{ $user->coins ?? 0 }} coins
            </div>
            <div class="sw-balance-sub">
                {{ $settings->coins_per_dollar ?? 400 }} coins ≈ $1
            </div>
        </div>

        {{-- Withdraw form --}}
        <form method="POST" action="{{ route('withdraw.store') }}">
            @csrf

            <div class="sw-form-group">
                <label class="sw-label">Amount (coins)</label>
                <input type="number" name="amount" class="sw-input" min="1" step="1"
                       placeholder="Enter coin amount" required>
            </div>

            <div class="sw-form-group">
                <label class="sw-label">Method</label>
                <select name="method" class="sw-select" required>
                    <option value="">Select method</option>
                    <option value="bkash">bKash</option>
                    <option value="nagad">Nagad</option>
                    <option value="rocket">Rocket</option>
                    <option value="paypal">PayPal</option>
                    <option value="other">Other</option>
                </select>
            </div>

            <div class="sw-form-group">
                <label class="sw-label">Account / Number</label>
                <input type="text" name="wallet_address" class="sw-input"
                       placeholder="Your wallet / account number" required>
            </div>

            <button type="submit" class="sw-submit-btn">
                Withdraw now
            </button>
        </form>

        {{-- Recent withdrawals --}}
        <div class="sw-section-title">Recent withdrawals</div>

        @if($withdrawals->isEmpty())
            <div class="sw-empty">
                You have no withdrawals yet.
            </div>
        @else
            <div class="sw-withdraw-list">
                @foreach($withdrawals as $w)
                    <div class="sw-with-card">
                        <div class="sw-with-row1">
                            <span>#{{ $w->id }}</span>
                            <span class="sw-with-amount">{{ $w->amount }} coins</span>
                        </div>
                        <div class="sw-with-row1">
                            <span class="sw-with-meta">
                                {{ ucfirst($w->method ?? 'method N/A') }} • {{ $w->account ?? 'N/A' }}
                            </span>
                            <span class="sw-with-status-badge
                                @if($w->status === 'approved') sw-status-approved
                                @elseif($w->status === 'rejected') sw-status-rejected
                                @else sw-status-pending
                                @endif
                            ">
                                {{ ucfirst($w->status ?? 'pending') }}
                            </span>
                        </div>
                        <div class="sw-with-meta">
                            {{ $w->created_at?->format('d M Y, H:i') }}
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <a href="{{ route('home') }}" class="sw-back-link">
            ← Back to Spin
        </a>
    </div>
</div>
@endsection

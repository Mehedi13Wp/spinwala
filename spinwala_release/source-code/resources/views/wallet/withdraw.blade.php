@extends('layout')

@section('content')
<style>
    .wd-title{font-size:22px;font-weight:800;margin-bottom:8px;}
    .wd-sub{font-size:13px;color:#9ca3af;margin-bottom:16px;}
    .wd-card{
        background:#020617;
        border-radius:24px;
        padding:18px 16px;
        border:1px solid rgba(148,163,184,.35);
        box-shadow:0 18px 50px rgba(0,0,0,.9);
    }
    .wd-balance-box{
        border-radius:18px;
        padding:10px 12px;
        background:#020617;
        border:1px solid rgba(55,65,81,.8);
        margin-bottom:12px;
        font-size:14px;
    }
    .wd-balance-label{font-size:12px;color:#9ca3af;}
    .wd-balance-value{font-size:22px;font-weight:800;margin-top:3px;}
    .wd-balance-sub{font-size:11px;color:#9ca3af;margin-top:3px;}

    .wd-field{margin-top:10px;}
    .wd-field label{font-size:13px;margin-bottom:4px;display:block;}
    .wd-input, .wd-select{
        width:100%;
        border-radius:14px;
        border:1px solid #1f2937;
        padding:9px 11px;
        background:#020617;
        color:#e5e7eb;
        font-size:14px;
    }
    .wd-help{font-size:11px;color:#9ca3af;margin-top:2px;}

    .wd-btn-submit{
        margin-top:14px;
        width:100%;
        border:none;
        border-radius:999px;
        padding:11px 14px;
        font-size:15px;
        font-weight:700;
        background:linear-gradient(90deg,#f97316,#ea580c);
        color:#fff;
        box-shadow:0 16px 40px rgba(234,88,12,.7);
    }

    .wd-alert-success{
        margin-bottom:10px;
        padding:8px 10px;
        border-radius:12px;
        background:rgba(22,163,74,.2);
        border:1px solid rgba(34,197,94,.5);
        font-size:12px;
        color:#bbf7d0;
    }
    .wd-alert-error{
        margin-bottom:10px;
        padding:8px 10px;
        border-radius:12px;
        background:rgba(248,113,113,.16);
        border:1px solid rgba(248,113,113,.5);
        font-size:12px;
        color:#fecaca;
    }

    .wd-list-title{margin-top:16px;font-size:13px;color:#9ca3af;}
    .wd-item{
        margin-top:6px;
        padding:8px 10px;
        border-radius:14px;
        background:#020617;
        border:1px solid rgba(55,65,81,.8);
        font-size:12px;
        display:flex;
        justify-content:space-between;
        align-items:center;
    }
    .wd-status-pill{
        padding:3px 8px;
        border-radius:999px;
        font-size:11px;
        text-transform:capitalize;
    }
    .wd-status-pending{background:rgba(234,179,8,.1);color:#facc15;}
    .wd-status-approved{background:rgba(22,163,74,.12);color:#4ade80;}
    .wd-status-rejected{background:rgba(239,68,68,.12);color:#fca5a5;}
</style>

<div class="wd-card">
    <div class="wd-title">Withdraw Coins</div>
    <div class="wd-sub">
        Convert your coins to real money.  
        {{ $coinsPerDollar ?? 500 }} coins = $1 · Minimum withdraw {{ $minWithdraw ?? 100 }} coins
    </div>

    {{-- Flash messages --}}
    @if(session('success'))
        <div class="wd-alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="wd-alert-error">
            @foreach($errors->all() as $err)
                • {{ $err }}<br>
            @endforeach
        </div>
    @endif

    {{-- Balance --}}
    <div class="wd-balance-box">
        <div class="wd-balance-label">Available balance</div>
        <div class="wd-balance-value">{{ $user->coins ?? 0 }} coins</div>
        <div class="wd-balance-sub">
            ≈ ${{ number_format(($user->coins ?? 0) / ($coinsPerDollar ?? 500), 2) }}
        </div>
    </div>

    {{-- Form --}}
    <form action="{{ route('withdraw.store') }}" method="POST">
        @csrf

        <div class="wd-field">
            <label>Amount (coins)</label>
            <input class="wd-input" type="number" name="amount"
                   value="{{ old('amount', $minWithdraw ?? 100) }}"
                   min="{{ $minWithdraw ?? 100 }}">
            <div class="wd-help">
                Minimum {{ $minWithdraw ?? 100 }} coins.
                Example: {{ $coinsPerDollar ?? 500 }} coins ≈ $1.
            </div>
        </div>

        <div class="wd-field">
            <label>Method</label>
            <select class="wd-select" name="method">
                <option value="">Select method</option>
                <option value="BKASH"  @selected(old('method') === 'BKASH')>bKash</option>
                <option value="USDT"   @selected(old('method') === 'USDT')>USDT (TRC20)</option>
                <option value="PAYPAL" @selected(old('method') === 'PAYPAL')>PayPal</option>
            </select>
            <div class="wd-help">Choose how you want to get paid.</div>
        </div>

        <div class="wd-field">
            <label>Wallet / Account</label>
            <input class="wd-input" type="text" name="wallet_address"
                   value="{{ old('wallet_address') }}"
                   placeholder="bKash number / USDT address / PayPal email">
            <div class="wd-help">Enter exact wallet or account to receive your payout.</div>
        </div>

        <button type="submit" class="wd-btn-submit">
            Request Withdraw
        </button>
    </form>

    {{-- List --}}
    <div class="wd-list-title">Your last withdrawals</div>
    @forelse($withdrawals as $w)
        <div class="wd-item">
            <div>
                <div>
                    {{ $w->created_at->format('Y-m-d H:i') }} –
                    {{ $w->amount }} coins via {{ $w->method }}
                </div>
                <div style="font-size:11px;color:#9ca3af;margin-top:2px;">
                    ID: #{{ $w->id }}
                </div>
            </div>
            <div>
                @php
                    $cls = 'wd-status-pending';
                    if ($w->status === 'approved') $cls = 'wd-status-approved';
                    elseif ($w->status === 'rejected') $cls = 'wd-status-rejected';
                @endphp
                <span class="wd-status-pill {{ $cls }}">
                    {{ $w->status }}
                </span>
            </div>
        </div>
    @empty
        <div class="wd-item">
            No withdrawal requests yet.
        </div>
    @endforelse

    <a href="{{ route('home') }}"
       style="display:block;margin-top:14px;font-size:13px;color:#9ca3af;text-decoration:none;">
        ← Back to Spin
    </a>
</div>
@endsection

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
        padding:20px 20px 24px;
        box-shadow:0 24px 60px rgba(0,0,0,.9);
        color:#f9fafb;
    }
    .sw-title{
        font-size:24px;
        font-weight:800;
        margin-bottom:4px;
    }
    .sw-subtitle{
        font-size:13px;
        color:#9ca3af;
        margin-bottom:18px;
    }
    .sw-label-row{
        display:flex;
        justify-content:space-between;
        align-items:flex-end;
    }
    .sw-label{
        display:block;
        font-size:13px;
        font-weight:600;
        margin-bottom:4px;
    }
    .sw-helper{
        font-size:11px;
        color:#9ca3af;
    }
    .sw-input, .sw-select{
        width:100%;
        padding:10px 12px;
        border-radius:999px;
        border:none;
        outline:none;
        font-size:14px;
        background:#020617;
        color:#f9fafb;
        box-shadow:inset 0 0 0 1px rgba(148,163,184,.5);
    }
    .sw-select{
        -webkit-appearance:none;
        -moz-appearance:none;
        appearance:none;
    }
    .sw-account-box{
        margin:12px 0 14px;
        padding:10px 12px;
        border-radius:16px;
        background:rgba(15,23,42,.85);
        font-size:12px;
        color:#e5e7eb;
    }
    .sw-account-box strong{
        display:block;
        font-size:12px;
        margin-bottom:4px;
    }
    .sw-account-line{
        margin-bottom:3px;
    }
    .sw-btn-submit{
        width:100%;
        border:none;
        border-radius:999px;
        padding:12px 16px;
        margin-top:12px;
        font-size:15px;
        font-weight:700;
        background:linear-gradient(90deg,#22c55e,#16a34a);
        color:#fff;
        box-shadow:0 18px 45px rgba(22,163,74,.85);
        display:flex;
        justify-content:center;
        align-items:center;
        gap:8px;
    }
    .sw-back-link{
        margin-top:14px;
        display:inline-block;
        font-size:13px;
        color:#9ca3af;
        text-decoration:none;
    }
    .sw-back-link:hover{text-decoration:underline;}
    .sw-alert{
        margin-bottom:10px;
        padding:8px 12px;
        border-radius:999px;
        font-size:13px;
        background:#16a34a;
        color:#fff;
        text-align:center;
    }
    .sw-error{
        color:#f97373;
        font-size:12px;
        margin-top:4px;
        margin-left:6px;
    }
</style>

<div class="sw-page-wrapper">

    @if(session('success'))
        <div class="sw-alert">{{ session('success') }}</div>
    @endif

    <div class="sw-card">
        <div class="sw-title">Deposit coins</div>
        <div class="sw-subtitle">
            Add balance to your SpinWala wallet.
            ({{ $settings->coins_per_dollar }} coins ≈ $1)
        </div>

        <div style="font-size:13px;margin-bottom:12px;">
            Current balance:
            <strong>{{ $user->coins ?? 0 }} coins</strong>
        </div>

        {{-- আমাদের পেমেন্ট একাউন্টগুলো --}}
        <div class="sw-account-box">
            <strong>Send money to these accounts first:</strong>
            @if(!empty($depositAccounts['Bkash']))
                <div class="sw-account-line">• Bkash: {{ $depositAccounts['Bkash'] }}</div>
            @endif
            @if(!empty($depositAccounts['Nagad']))
                <div class="sw-account-line">• Nagad: {{ $depositAccounts['Nagad'] }}</div>
            @endif
            @if(!empty($depositAccounts['USDT']))
                <div class="sw-account-line">• USDT: {{ $depositAccounts['USDT'] }}</div>
            @endif
            <div class="sw-helper" style="margin-top:4px;">
                Then enter the <strong>transaction ID</strong> below and submit.
            </div>
        </div>

        <form action="{{ route('deposit.store') }}" method="POST">
            @csrf

            <div style="margin-bottom:12px;">
                <div class="sw-label-row">
                    <label class="sw-label">Amount (coins)</label>
                    <span class="sw-helper">Example: {{ $settings->coins_per_dollar }} coins ≈ $1</span>
                </div>
                <input type="number" name="amount" class="sw-input"
                       value="{{ old('amount') }}"
                       placeholder="Enter deposit amount in coins">
                @error('amount')
                    <div class="sw-error">{{ $message }}</div>
                @enderror
            </div>

            <div style="margin-bottom:12px;">
                <label class="sw-label">Method</label>
                <select name="method" class="sw-select">
                    <option value="Bkash" {{ old('method')=='Bkash'?'selected':'' }}>Bkash</option>
                    <option value="Nagad" {{ old('method')=='Nagad'?'selected':'' }}>Nagad</option>
                    <option value="USDT"  {{ old('method')=='USDT'?'selected':'' }}>USDT</option>
                    <option value="Paypal"{{ old('method')=='Paypal'?'selected':'' }}>Paypal</option>
                </select>
                @error('method')
                    <div class="sw-error">{{ $message }}</div>
                @enderror
            </div>

            <div style="margin-bottom:6px;">
                <div class="sw-label-row">
                    <label class="sw-label">Transaction ID</label>
                    <span class="sw-helper">From your payment (Bkash/Nagad/USDT)</span>
                </div>
                <input type="text" name="transaction_id" class="sw-input"
                       value="{{ old('transaction_id') }}"
                       placeholder="Enter payment transaction ID">
                @error('transaction_id')
                    <div class="sw-error">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="sw-btn-submit">
                💰 Submit deposit request
            </button>
        </form>

        <a href="{{ route('spin.index') }}" class="sw-back-link">
            ← Back to spin page
        </a>
    </div>
</div>
@endsection

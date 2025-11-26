@extends('layouts.app')

@section('content')
<style>
    .sw-wallet-wrapper{
        max-width:480px;
        margin:0 auto;
    }
    .sw-wallet-card{
        background:radial-gradient(circle at top left,#1f2937,#020617);
        border-radius:26px;
        padding:20px 20px 22px;
        box-shadow:0 24px 60px rgba(0,0,0,.9);
        color:#f9fafb;
        position:relative;
    }
    .sw-wallet-title{
        font-size:24px;
        font-weight:800;
        line-height:1.1;
        margin-bottom:4px;
    }
    .sw-wallet-sub{
        font-size:12px;
        color:#9ca3af;
        margin-bottom:16px;
    }
    .sw-wallet-row{
        margin-bottom:10px;
        font-size:13px;
    }
    .sw-wallet-row span{
        color:#9ca3af;
    }
    .sw-input-label{
        font-size:13px;
        font-weight:600;
        margin-bottom:4px;
        display:block;
    }
    .sw-input{
        width:100%;
        border-radius:999px;
        border:1px solid #1f2937;
        background:#020617;
        padding:10px 14px;
        font-size:14px;
        color:#e5e7eb;
        outline:none;
    }
    .sw-input::placeholder{
        color:#6b7280;
        font-size:13px;
    }
    .sw-select{
        width:100%;
        border-radius:999px;
        border:1px solid #1f2937;
        background:#020617;
        padding:10px 14px;
        font-size:14px;
        color:#e5e7eb;
        outline:none;
    }
    .sw-btn-submit{
        width:100%;
        margin-top:14px;
        padding:12px 0;
        border-radius:999px;
        border:none;
        font-size:15px;
        font-weight:800;
        text-align:center;
        background:linear-gradient(90deg,#22c55e,#16a34a);
        color:#f9fafb;
        box-shadow:0 18px 45px rgba(22,163,74,.85);
    }
    .sw-helper{
        font-size:11px;
        color:#9ca3af;
        margin-top:4px;
    }
    .sw-back-link{
        display:block;
        margin-top:14px;
        font-size:13px;
        color:#9ca3af;
        text-decoration:none;
    }
    .sw-back-link:hover{
        text-decoration:underline;
    }
    .sw-alert-success{
        background:#16a34a;
        color:#f9fafb;
        padding:8px 12px;
        border-radius:999px;
        font-size:13px;
        margin-bottom:12px;
        text-align:center;
    }
    .sw-alert-error{
        background:#b91c1c;
        color:#fee2e2;
        padding:8px 12px;
        border-radius:999px;
        font-size:13px;
        margin-bottom:12px;
        text-align:center;
    }
</style>

<div class="sw-wallet-wrapper">
    <div class="sw-wallet-card">

        @if(session('success'))
            <div class="sw-alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="sw-alert-error">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="sw-wallet-title">Deposit Coins</div>
        <div class="sw-wallet-sub">
            Add balance to your SpinWala wallet.  
            ({{ $settings->coins_per_dollar }} coins ≈ $1)
        </div>

        <div class="sw-wallet-row">
            Current balance:
            <b>{{ $user->coins ?? 0 }}</b> coins
        </div>

        <form action="{{ route('deposit.store') }}" method="POST">
            @csrf

            <label class="sw-input-label" for="amount">
                Amount (coins)
            </label>
            <input
                id="amount"
                type="number"
                name="amount"
                min="1"
                class="sw-input"
                placeholder="Enter deposit amount in coins"
                value="{{ old('amount') }}"
            >
            <div class="sw-helper">
                Example: {{ $settings->coins_per_dollar }} coins ≈ $1
            </div>

            <label class="sw-input-label" for="method" style="margin-top:10px;">
                Method
            </label>
            <select id="method" name="method" class="sw-select">
                <option value="Bkash" {{ old('method')=='Bkash' ? 'selected' : '' }}>Bkash</option>
                <option value="Nagad" {{ old('method')=='Nagad' ? 'selected' : '' }}>Nagad</option>
                <option value="USDT" {{ old('method')=='USDT' ? 'selected' : '' }}>USDT</option>
                <option value="Paypal" {{ old('method')=='Paypal' ? 'selected' : '' }}>Paypal</option>
            </select>

            <label class="sw-input-label" for="wallet_address" style="margin-top:10px;">
                Wallet / Account number
            </label>
            <input
                id="wallet_address"
                type="text"
                name="wallet_address"
                class="sw-input"
                placeholder="Your Bkash/Nagad/USDT/Paypal account"
                value="{{ old('wallet_address') }}"
            >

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

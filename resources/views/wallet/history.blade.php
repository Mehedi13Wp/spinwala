@extends('layouts.app')

@section('content')
<style>
    .wh-wrap{
        max-width:480px;
        margin:0 auto;
    }
    .wh-card{
        background:radial-gradient(circle at top left,#111827,#020617);
        border-radius:24px;
        padding:18px 18px 20px;
        box-shadow:0 24px 60px rgba(0,0,0,.9);
        color:#f9fafb;
        font-size:13px;
    }
    .wh-title{
        font-size:20px;
        font-weight:800;
        margin-bottom:4px;
    }
    .wh-sub{
        font-size:12px;
        color:#9ca3af;
        margin-bottom:12px;
    }
    .wh-balance{
        font-size:13px;
        margin-bottom:10px;
    }
    .wh-balance span{
        font-weight:700;
    }
    .wh-section-title{
        margin-top:10px;
        margin-bottom:4px;
        font-size:13px;
        font-weight:700;
    }
    .wh-empty{
        font-size:12px;
        color:#9ca3af;
        margin-bottom:6px;
    }
    .wh-list{
        border-radius:14px;
        border:1px solid rgba(148,163,184,.35);
        padding:6px 10px;
        max-height:220px;
        overflow-y:auto;
        margin-bottom:10px;
    }
    .wh-row{
        display:flex;
        justify-content:space-between;
        align-items:flex-start;
        padding:5px 0;
        border-bottom:1px solid rgba(30,64,175,.35);
    }
    .wh-row:last-child{
        border-bottom:none;
    }
    .wh-left{
        display:flex;
        flex-direction:column;
    }
    .wh-label{
        font-size:12px;
        font-weight:700;
    }
    .wh-meta{
        font-size:11px;
        color:#9ca3af;
    }
    .wh-amount{
        font-size:13px;
        font-weight:800;
    }
    .wh-status{
        font-size:11px;
        padding:2px 8px;
        border-radius:999px;
        text-transform:capitalize;
        text-align:right;
    }
    .wh-status.pending{
        background:rgba(234,179,8,.15);
        color:#eab308;
    }
    .wh-status.approved{
        background:rgba(22,163,74,.15);
        color:#4ade80;
    }
    .wh-status.rejected{
        background:rgba(248,113,113,.15);
        color:#fb7185;
    }
    .wh-footer-links{
        margin-top:10px;
        font-size:12px;
        display:flex;
        justify-content:space-between;
    }
    .wh-footer-links a{
        color:#9ca3af;
        text-decoration:none;
    }
    .wh-footer-links a:hover{
        text-decoration:underline;
    }
</style>

<div class="wh-wrap">
    <div class="wh-card">
        <div class="wh-title">Wallet history</div>
        <div class="wh-sub">
            Track all your deposits & withdrawals in one place.
        </div>

        <div class="wh-balance">
            Current balance:
            <span>{{ $user->coins ?? 0 }} coins</span>
            <span style="color:#9ca3af;">
                ({{ $settings->coins_per_dollar }} coins ≈ $1)
            </span>
        </div>

        {{-- Deposits --}}
        <div class="wh-section-title">Deposit history</div>

        @if($deposits->isEmpty())
            <div class="wh-empty">No deposits yet.</div>
        @else
            <div class="wh-list">
                @foreach($deposits as $dep)
                    <div class="wh-row">
                        <div class="wh-left">
                            <span class="wh-label">
                                + {{ $dep->amount }} coins
                            </span>
                            <span class="wh-meta">
                                Method: {{ $dep->method ?? 'N/A' }} ·
                                {{ $dep->created_at ? $dep->created_at->format('d M Y H:i') : '' }}
                                @if(!empty($dep->txid))
                                    · TX: {{ $dep->txid }}
                                @endif
                            </span>
                        </div>
                        <div style="text-align:right;">
                            <div class="wh-status {{ $dep->status }}">
                                {{ $dep->status }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        {{-- Withdrawals --}}
        <div class="wh-section-title" style="margin-top:12px;">Withdrawal history</div>

        @if($withdrawals->isEmpty())
            <div class="wh-empty">No withdrawals yet.</div>
        @else
            <div class="wh-list">
                @foreach($withdrawals as $w)
                    <div class="wh-row">
                        <div class="wh-left">
                            <span class="wh-label">
                                − {{ $w->amount }} coins
                            </span>
                            <span class="wh-meta">
                                Method: {{ $w->method ?? 'N/A' }} ·
                                {{ $w->created_at ? $w->created_at->format('d M Y H:i') : '' }}
                                @if(!empty($w->wallet_address))
                                    · To: {{ $w->wallet_address }}
                                @endif
                            </span>
                        </div>
                        <div style="text-align:right;">
                            <div class="wh-status {{ $w->status }}">
                                {{ $w->status }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <div class="wh-footer-links">
            <a href="{{ route('wallet.index') }}">← Back to wallet</a>
            <a href="{{ route('spin.index') }}">Go to spin page →</a>
        </div>
    </div>
</div>
@endsection

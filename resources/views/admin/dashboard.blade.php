@extends('layouts.app')

@section('content')
<style>
    .sw-admin-wrapper{
        max-width:480px;
        margin:0 auto;
    }
    .sw-admin-card{
        background:radial-gradient(circle at top left,#1f2937,#020617);
        border-radius:26px;
        padding:20px 20px 22px;
        box-shadow:0 24px 60px rgba(0,0,0,.9);
        color:#f9fafb;
    }
    .sw-admin-header{
        display:flex;
        justify-content:space-between;
        align-items:center;
        margin-bottom:14px;
    }
    .sw-admin-title{
        font-size:22px;
        font-weight:800;
        line-height:1.1;
    }
    .sw-admin-email{
        font-size:12px;
        color:#9ca3af;
        margin-top:2px;
    }
    .sw-admin-stats{
        display:grid;
        grid-template-columns:repeat(2,minmax(0,1fr));
        gap:10px 12px;
        margin-top:8px;
        margin-bottom:18px;
        font-size:13px;
    }
    .sw-admin-stat-label{
        color:#9ca3af;
        margin-bottom:2px;
    }
    .sw-admin-stat-value{
        font-size:18px;
        font-weight:800;
    }
    .sw-admin-menu-title{
        font-size:14px;
        font-weight:700;
        margin-bottom:8px;
    }
    .sw-admin-menu{
        display:flex;
        flex-direction:column;
        gap:10px;
    }
    .sw-admin-menu-btn{
        display:flex;
        justify-content:space-between;
        align-items:center;
        padding:11px 15px;
        border-radius:999px;
        text-decoration:none;
        color:#f9fafb;
        font-size:14px;
        font-weight:700;
        box-shadow:0 16px 40px rgba(0,0,0,.7);
    }
    .sw-admin-menu-label{
        display:block;
    }
    .sw-admin-menu-meta{
        font-size:11px;
        font-weight:600;
        opacity:.9;
    }
    .sw-admin-menu-deposits{
        background:linear-gradient(90deg,#22c55e,#16a34a);
        box-shadow:0 16px 40px rgba(22,163,74,.8);
    }
    .sw-admin-menu-withdrawals{
        background:linear-gradient(90deg,#0ea5e9,#6366f1);
        box-shadow:0 16px 40px rgba(59,130,246,.8);
    }
    .sw-admin-menu-users{
        background:linear-gradient(90deg,#8b5cf6,#ec4899);
        box-shadow:0 16px 40px rgba(168,85,247,.8);
    }
    .sw-admin-menu-game{
        background:linear-gradient(90deg,#f97316,#ef4444);
        box-shadow:0 16px 40px rgba(248,113,113,.85);
    }
    .sw-admin-footer-link{
        display:block;
        margin-top:16px;
        font-size:13px;
        color:#93c5fd;
        text-align:center;
        text-decoration:none;
    }
    .sw-admin-footer-link:hover{
        text-decoration:underline;
    }
</style>

<div class="sw-admin-wrapper">
    <div class="sw-admin-card">
        <div class="sw-admin-header">
            <div>
                <div class="sw-admin-title">Admin Panel</div>
                <div class="sw-admin-email">
                    {{ auth()->user()->email ?? '' }}
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        style="border:none;border-radius:999px;padding:6px 12px;font-size:12px;font-weight:700;background:linear-gradient(90deg,#fb7185,#ef4444);color:#fff;box-shadow:0 10px 26px rgba(248,113,113,.8);">
                    Logout
                </button>
            </form>
        </div>

        <div class="sw-admin-stats">
            <div>
                <div class="sw-admin-stat-label">Total users</div>
                <div class="sw-admin-stat-value">{{ $totalUsers }}</div>
            </div>
            <div>
                <div class="sw-admin-stat-label">Total coins (all users)</div>
                <div class="sw-admin-stat-value">{{ $totalCoins }}</div>
            </div>
            <div>
                <div class="sw-admin-stat-label">Total deposits</div>
                <div class="sw-admin-stat-value">{{ $totalDeposits }}</div>
            </div>
            <div>
                <div class="sw-admin-stat-label">Pending deposits</div>
                <div class="sw-admin-stat-value">{{ $pendingDeposits }}</div>
            </div>
            <div>
                <div class="sw-admin-stat-label">Total withdrawals</div>
                <div class="sw-admin-stat-value">{{ $totalWithdrawals }}</div>
            </div>
            <div>
                <div class="sw-admin-stat-label">Pending withdrawals</div>
                <div class="sw-admin-stat-value">{{ $pendingWithdrawals }}</div>
            </div>
        </div>

        <div class="sw-admin-menu-title">Admin menu</div>

        <div class="sw-admin-menu">
            <a href="{{ route('admin.deposits.index') }}" class="sw-admin-menu-btn sw-admin-menu-deposits">
                <span class="sw-admin-menu-label">💵 Manage Deposits</span>
                <span class="sw-admin-menu-meta">Pending: {{ $pendingDeposits }}</span>
            </a>

            <a href="{{ route('admin.withdrawals.index') }}" class="sw-admin-menu-btn sw-admin-menu-withdrawals">
                <span class="sw-admin-menu-label">💰 Manage Withdrawals</span>
                <span class="sw-admin-menu-meta">Pending: {{ $pendingWithdrawals }}</span>
            </a>

            <a href="{{ route('admin.users.index') }}" class="sw-admin-menu-btn sw-admin-menu-users">
                <span class="sw-admin-menu-label">👤 Users</span>
                <span class="sw-admin-menu-meta">Total: {{ $totalUsers }}</span>
            </a>

            <a href="{{ route('admin.settings') }}" class="sw-admin-menu-btn sw-admin-menu-game">
                <span class="sw-admin-menu-label">⚙️ Game Settings</span>
                <span class="sw-admin-menu-meta">Edit limits &amp; rewards</span>
            </a>
        </div>

        <a href="{{ route('home') }}" class="sw-admin-footer-link">
            ← View player screen (Spin page)
        </a>
    </div>
</div>
@endsection

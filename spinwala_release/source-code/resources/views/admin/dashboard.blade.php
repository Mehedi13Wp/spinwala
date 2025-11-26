@extends('layouts.app')

@section('content')
<style>
    .sw-admin-wrapper{
        max-width:480px;
        margin:0 auto;
    }
    .sw-admin-card{
        background:radial-gradient(circle at top left,#111827,#020617);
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
        font-size:24px;
        font-weight:800;
        line-height:1.1;
    }
    .sw-admin-email{
        font-size:12px;
        color:#9ca3af;
        margin-top:2px;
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
    .sw-admin-stats{
        display:grid;
        grid-template-columns:repeat(2,minmax(0,1fr));
        gap:10px 12px;
        margin-top:6px;
        margin-bottom:16px;
        font-size:13px;
    }
    .sw-admin-stat-label{
        color:#9ca3af;
        margin-bottom:2px;
    }
    .sw-admin-stat-value{
        font-size:20px;
        font-weight:800;
    }
    .sw-admin-menu-title{
        margin-top:4px;
        font-size:14px;
        font-weight:700;
    }
    .sw-admin-menu{
        margin-top:10px;
        display:flex;
        flex-direction:column;
        gap:10px;
    }
    .sw-menu-btn{
        display:flex;
        justify-content:space-between;
        align-items:center;
        padding:12px 16px;
        border-radius:999px;
        text-decoration:none;
        color:#f9fafb;
        font-size:15px;
        font-weight:700;
        box-shadow:0 16px 40px rgba(0,0,0,.7);
    }
    .sw-menu-btn span{
        font-size:12px;
        font-weight:600;
        opacity:.9;
    }
    .sw-menu-green{
        background:linear-gradient(90deg,#22c55e,#16a34a);
        box-shadow:0 16px 40px rgba(22,163,74,.8);
    }
    .sw-menu-blue{
        background:linear-gradient(90deg,#0ea5e9,#6366f1);
        box-shadow:0 16px 40px rgba(59,130,246,.8);
    }
    .sw-menu-purple{
        background:linear-gradient(90deg,#8b5cf6,#ec4899);
        box-shadow:0 16px 40px rgba(168,85,247,.8);
    }
    .sw-menu-orange{
        background:linear-gradient(90deg,#f97316,#ef4444);
        box-shadow:0 16px 40px rgba(248,113,113,.85);
    }
    .sw-back-link{
        display:block;
        margin-top:14px;
        font-size:13px;
        color:#9ca3af;
        text-align:left;
        text-decoration:none;
    }
    .sw-back-link:hover{
        text-decoration:underline;
    }
    @media (max-width:480px){
        .sw-admin-card{border-radius:24px;padding:18px;}
        .sw-admin-title{font-size:22px;}
        .sw-admin-stat-value{font-size:18px;}
    }
</style>

<div class="sw-admin-wrapper">
    <div class="sw-admin-card">
        <div class="sw-admin-header">
            <div>
                <div class="sw-admin-title">Admin Panel</div>
                <div class="sw-admin-email">{{ auth()->user()->email }}</div>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="sw-logout-btn" type="submit">Logout</button>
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
            <a class="sw-menu-btn sw-menu-green" href="{{ route('admin.deposits.index') }}">
                <div>💰 Manage Deposits</div>
                <span>Pending: {{ $pendingDeposits }}</span>
            </a>

            <a class="sw-menu-btn sw-menu-blue" href="{{ route('admin.withdrawals.index') }}">
                <div>💸 Manage Withdrawals</div>
                <span>Pending: {{ $pendingWithdrawals }}</span>
            </a>

            <a class="sw-menu-btn sw-menu-purple" href="{{ route('admin.users.index') }}">
                <div>👤 Users</div>
                <span>Total: {{ $totalUsers }}</span>
            </a>

            <a class="sw-menu-btn sw-menu-orange" href="{{ route('admin.settings') }}">
                <div>⚙️ Game settings</div>
                <span>Edit limits &amp; rewards</span>
            </a>
        </div>

        <a class="sw-back-link" href="{{ route('spin.index') }}">
            ← View player screen (Spin page)
        </a>
    </div>
</div>
@endsection

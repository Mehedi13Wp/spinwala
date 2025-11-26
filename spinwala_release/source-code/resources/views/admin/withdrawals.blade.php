@extends('layout')

@section('content')
<style>
    .sw-admin-wrap{
        max-width:900px;
        margin:0 auto;
    }
    .sw-admin-title{
        font-size:24px;
        font-weight:800;
        margin-bottom:4px;
    }
    .sw-admin-sub{
        font-size:13px;
        color:#9ca3af;
        margin-bottom:18px;
    }
    .sw-admin-card{
        background:radial-gradient(circle at top left,#0f172a,#020617);
        border-radius:26px;
        padding:18px;
        border:1px solid rgba(148,163,184,.25);
        box-shadow:0 22px 60px rgba(15,23,42,.9);
    }
    .sw-admin-header{
        display:flex;
        justify-content:space-between;
        align-items:baseline;
        margin-bottom:14px;
        gap:10px;
    }
    .sw-pill{
        font-size:11px;
        padding:4px 10px;
        border-radius:999px;
        background:rgba(15,23,42,.9);
        border:1px solid rgba(148,163,184,.4);
        color:#e5e7eb;
    }
    .sw-table{
        width:100%;
        border-collapse:collapse;
        font-size:13px;
    }
    .sw-table thead{
        font-size:11px;
        text-transform:uppercase;
        letter-spacing:.05em;
        color:#9ca3af;
    }
    .sw-table th,
    .sw-table td{
        padding:8px 6px;
        border-bottom:1px solid rgba(30,41,59,.8);
        text-align:left;
        vertical-align:middle;
    }
    .sw-status{
        display:inline-block;
        padding:4px 10px;
        border-radius:999px;
        font-size:11px;
        font-weight:600;
    }
    .sw-status-pending{
        background:rgba(234,179,8,.15);
        color:#facc15;
        border:1px solid rgba(250,204,21,.5);
    }
    .sw-status-approved{
        background:rgba(34,197,94,.15);
        color:#4ade80;
        border:1px solid rgba(34,197,94,.5);
    }
    .sw-status-rejected{
        background:rgba(239,68,68,.15);
        color:#f87171;
        border:1px solid rgba(239,68,68,.5);
    }
    .sw-badge-method{
        padding:3px 8px;
        border-radius:8px;
        background:rgba(15,23,42,.9);
        border:1px solid rgba(148,163,184,.4);
        font-size:11px;
    }
    .sw-action-btn{
        display:inline-block;
        padding:5px 10px;
        border-radius:999px;
        font-size:11px;
        font-weight:700;
        text-decoration:none;
        border:none;
        cursor:pointer;
        margin-right:6px;
    }
    .sw-action-approve{
        background:linear-gradient(90deg,#22c55e,#16a34a);
        color:#fff;
        box-shadow:0 10px 24px rgba(22,163,74,.7);
    }
    .sw-action-reject{
        background:linear-gradient(90deg,#f97373,#ef4444);
        color:#fff;
        box-shadow:0 10px 24px rgba(239,68,68,.7);
    }
    .sw-action-disabled{
        opacity:.4;
        cursor:default;
        box-shadow:none;
    }
    .sw-foot-nav{
        margin-top:16px;
        font-size:13px;
    }
    .sw-foot-nav a{
        color:#9ca3af;
        text-decoration:none;
    }
    .sw-foot-nav a:hover{
        text-decoration:underline;
    }
    .sw-empty{
        text-align:center;
        padding:18px 6px;
        font-size:13px;
        color:#9ca3af;
    }
    .sw-pagination{
        margin-top:12px;
        font-size:12px;
    }
    @media (max-width:640px){
        .sw-admin-card{padding:14px;}
        .sw-table thead{display:none;}
        .sw-table tr{
            display:block;
            padding:10px 0;
        }
        .sw-table td{
            display:flex;
            justify-content:space-between;
            border-bottom:none;
            padding:4px 0;
        }
        .sw-table td::before{
            content:attr(data-label);
            font-weight:600;
            color:#9ca3af;
            margin-right:10px;
        }
    }
</style>

<div class="sw-admin-wrap">
    <div class="sw-admin-title">Manage Withdrawals</div>
    <div class="sw-admin-sub">
        Review users’ withdrawal requests and approve or reject them.
    </div>

    @if(session('success'))
        <div style="margin-bottom:12px;
                    padding:10px 14px;
                    border-radius:999px;
                    background:rgba(22,163,74,.25);
                    border:1px solid rgba(34,197,94,.6);
                    font-size:13px;">
            {{ session('success') }}
        </div>
    @endif

    <div class="sw-admin-card">
        <div class="sw-admin-header">
            <div style="font-size:15px;font-weight:600;color:#e5e7eb;">
                Withdrawal requests
            </div>
            <div class="sw-pill">
                Total: {{ $withdrawals->total() ?? $withdrawals->count() }},
                Pending: {{ $withdrawals->where('status','pending')->count() }}
            </div>
        </div>

        @if($withdrawals->count() === 0)
            <div class="sw-empty">
                No withdrawal requests yet.
            </div>
        @else
            <div style="overflow-x:auto;">
                <table class="sw-table">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Amount</th>
                            <th>Method</th>
                            <th>Wallet / Account</th>
                            <th>Status</th>
                            <th style="text-align:right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($withdrawals as $w)
                            <tr>
                                <td data-label="User">
                                    <div style="font-weight:600;color:#e5e7eb;">
                                        {{ $w->user->email ?? 'Unknown user' }}
                                    </div>
                                    <div style="font-size:11px;color:#6b7280;">
                                        ID #{{ $w->id }}
                                    </div>
                                </td>

                                <td data-label="Amount">
                                    <strong>{{ $w->amount }}</strong> coins
                                </td>

                                <td data-label="Method">
                                    <span class="sw-badge-method">
                                        {{ $w->method }}
                                    </span>
                                </td>

                                <td data-label="Wallet / Account">
                                    <span style="font-size:12px;color:#e5e7eb;">
                                        {{ $w->wallet_address }}
                                    </span>
                                </td>

                                <td data-label="Status">
                                    @if($w->status === 'pending')
                                        <span class="sw-status sw-status-pending">
                                            Pending
                                        </span>
                                    @elseif($w->status === 'approved')
                                        <span class="sw-status sw-status-approved">
                                            Approved
                                        </span>
                                    @else
                                        <span class="sw-status sw-status-rejected">
                                            Rejected
                                        </span>
                                    @endif
                                </td>

                                <td data-label="Actions" style="text-align:right;white-space:nowrap;">
                                    @if($w->status === 'pending')
                                        <a href="{{ route('admin.withdrawals.approve', $w->id) }}"
                                           class="sw-action-btn sw-action-approve">
                                            Approve
                                        </a>
                                        <a href="{{ route('admin.withdrawals.reject', $w->id) }}"
                                           class="sw-action-btn sw-action-reject">
                                            Reject
                                        </a>
                                    @else
                                        <button class="sw-action-btn sw-action-disabled" disabled>
                                            No action
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="sw-pagination">
                {{ $withdrawals->links() }}
            </div>
        @endif
    </div>

    <div class="sw-foot-nav">
        <a href="{{ route('admin.dashboard') }}">← Back to admin dashboard</a>
    </div>
</div>
@endsection

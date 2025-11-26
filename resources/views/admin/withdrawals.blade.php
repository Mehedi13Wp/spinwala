@extends('layouts.app')

@section('content')
<style>
    .sw-page-wrapper{
        max-width:480px;
        margin:0 auto;
        padding:20px 16px 24px;
        color:#e5e7eb;
    }
    .sw-card{
        background:radial-gradient(circle at top left,#111827,#020617);
        border-radius:26px;
        padding:18px 18px 22px;
        box-shadow:0 30px 80px rgba(0,0,0,.95);
    }
    .sw-title{
        font-size:22px;
        font-weight:800;
        margin-bottom:4px;
    }
    .sw-subtitle{
        font-size:13px;
        color:#9ca3af;
        margin-bottom:14px;
    }
    .sw-list{
        display:flex;
        flex-direction:column;
        gap:10px;
        margin-top:10px;
    }
    .sw-item{
        border-radius:18px;
        padding:10px 12px 12px;
        background:linear-gradient(145deg,rgba(15,23,42,.9),rgba(15,23,42,.7));
        border:1px solid rgba(148,163,184,.3);
    }
    .sw-row-top{
        display:flex;
        justify-content:space-between;
        align-items:center;
        font-size:13px;
        margin-bottom:4px;
    }
    .sw-email{
        font-weight:600;
        color:#e5e7eb;
        max-width:65%;
        white-space:nowrap;
        overflow:hidden;
        text-overflow:ellipsis;
    }
    .sw-amount{
        font-weight:700;
        color:#facc15;
        font-size:13px;
    }
    .sw-row-mid{
        font-size:11px;
        color:#9ca3af;
        display:flex;
        justify-content:space-between;
        flex-wrap:wrap;
        gap:4px;
        margin-bottom:6px;
    }
    .sw-row-bottom{
        font-size:11px;
        color:#9ca3af;
        display:flex;
        justify-content:space-between;
        align-items:center;
        flex-wrap:wrap;
        gap:4px;
    }
    .sw-status-pill{
        padding:2px 10px;
        border-radius:999px;
        font-size:11px;
        font-weight:700;
    }
    .sw-status-pending{
        background:rgba(251,191,36,.15);
        color:#fbbf24;
    }
    .sw-status-approved{
        background:rgba(34,197,94,.18);
        color:#4ade80;
    }
    .sw-status-rejected{
        background:rgba(248,113,113,.16);
        color:#fb7185;
    }

    /* Approve / Reject buttons */
    .sw-actions{
        margin-top:6px;
        display:flex;
        gap:8px;
        flex-wrap:wrap;
    }
    .sw-action-form{
        display:inline-block;
    }
    .sw-btn{
        border:none;
        border-radius:999px;
        padding:6px 14px;
        font-size:12px;
        font-weight:700;
        color:#fff;
        display:inline-flex;
        align-items:center;
        justify-content:center;
        text-decoration:none;
    }
    .sw-btn-approve{
        background:linear-gradient(90deg,#22c55e,#16a34a);
        box-shadow:0 10px 25px rgba(22,163,74,.7);
    }
    .sw-btn-reject{
        background:linear-gradient(90deg,#f97316,#ef4444);
        box-shadow:0 10px 25px rgba(248,113,113,.7);
    }

    .sw-back-link{
        margin-top:16px;
        font-size:13px;
        text-align:center;
    }
    .sw-back-link a{
        color:#60a5fa;
        text-decoration:none;
    }

    @media (max-width:480px){
        .sw-page-wrapper{padding:14px 10px 20px;}
        .sw-item{padding:9px 10px 11px;}
    }
</style>

<div class="sw-page-wrapper">
    <div class="sw-card">
        <div class="sw-title">Manage Withdrawals</div>
        <div class="sw-subtitle">
            Review and approve/reject user withdrawal requests.
        </div>

        @if(session('success'))
            <div style="margin-bottom:10px;padding:8px 12px;border-radius:999px;font-size:12px;background:rgba(22,163,74,.25);color:#bbf7d0;text-align:center;">
                {{ session('success') }}
            </div>
        @endif

        @if($withdrawals->isEmpty())
            <div style="font-size:13px;color:#9ca3af;margin-top:10px;">
                No withdrawals yet.
            </div>
        @else
            <div class="sw-list">
                @foreach($withdrawals as $w)
                    <div class="sw-item">
                        <div class="sw-row-top">
                            <div class="sw-email">{{ $w->user->email ?? 'User #'.$w->user_id }}</div>
                            <div class="sw-amount">{{ $w->amount }} coins</div>
                        </div>

                        <div class="sw-row-mid">
                            <span>{{ strtoupper($w->method) }} · {{ $w->wallet_address ?? 'N/A' }}</span>
                            <span>{{ $w->created_at->format('d M Y, H:i') }}</span>
                        </div>

                        <div class="sw-row-bottom">
                            <span>
                                Status:
                                @if($w->status === 'pending')
                                    <span class="sw-status-pill sw-status-pending">Pending</span>
                                @elseif($w->status === 'approved')
                                    <span class="sw-status-pill sw-status-approved">Approved</span>
                                @else
                                    <span class="sw-status-pill sw-status-rejected">Rejected</span>
                                @endif
                            </span>
                            <span>Action: {{ ucfirst($w->status) }}</span>
                        </div>

                        @if($w->status === 'pending')
                            <div class="sw-actions">
                                <form class="sw-action-form"
                                      method="POST"
                                      action="{{ route('admin.withdrawals.approve', $w->id) }}">
                                    @csrf
                                    <button type="submit" class="sw-btn sw-btn-approve">
                                        ✔ Approve
                                    </button>
                                </form>

                                <form class="sw-action-form"
                                      method="POST"
                                      action="{{ route('admin.withdrawals.reject', $w->id) }}">
                                    @csrf
                                    <button type="submit" class="sw-btn sw-btn-reject">
                                        ✖ Reject
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif

        <div class="sw-back-link">
            <a href="{{ route('admin.dashboard') }}">← Back to Admin dashboard</a>
        </div>
    </div>
</div>
@endsection

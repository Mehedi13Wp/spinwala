@extends('layouts.app')

@section('content')
<div style="color:#e5e7eb;">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
        <div>
            <h2 style="font-size:20px;font-weight:800;margin:0;">Admin – Deposits</h2>
            <p style="font-size:12px;color:#9ca3af;margin-top:4px;">
                Review user deposits and approve or reject.
            </p>
        </div>
        <a href="{{ route('home') }}" style="font-size:12px;color:#9ca3af;text-decoration:none;">
            &larr; Back to Spin
        </a>
    </div>

    @if(session('success'))
        <div style="
            margin-bottom:10px;
            padding:8px 10px;
            border-radius:12px;
            font-size:12px;
            background:rgba(34,197,94,.18);
            border:1px solid rgba(34,197,94,.4);
            color:#bbf7d0;">
            {{ session('success') }}
        </div>
    @endif

    <div style="margin-top:4px;font-size:12px;color:#9ca3af;">
        Logged in as: <strong>{{ auth()->user()->email }}</strong>
    </div>

    <div style="margin-top:12px;border-radius:16px;border:1px solid rgba(55,65,81,0.8);padding:10px 8px;">
        @forelse($deposits as $dep)
            <div style="
                display:flex;
                justify-content:space-between;
                align-items:flex-start;
                gap:8px;
                padding:8px 8px;
                border-radius:12px;
                background:#020617;
                margin-bottom:6px;
                border:1px solid rgba(31,41,55,0.9);
            ">
                <div style="flex:1;">
                    <div style="font-size:12px;margin-bottom:2px;">
                        <strong>{{ $dep->amount }} coins</strong>
                        <span style="color:#9ca3af;"> via {{ $dep->method }}</span>
                    </div>
                    <div style="font-size:11px;color:#9ca3af;">
                        User: {{ optional($dep->user)->email ?? 'N/A' }}<br>
                        Time: {{ $dep->created_at->format('Y-m-d H:i') }}<br>
                        @if($dep->trx_id)
                            Ref: {{ \Illuminate\Support\Str::limit($dep->trx_id, 24) }}<br>
                        @endif
                        @if($dep->wallet_address)
                            Wallet: {{ \Illuminate\Support\Str::limit($dep->wallet_address, 24) }}<br>
                        @endif
                    </div>
                </div>

                <div style="text-align:right;">
                    <div style="margin-bottom:6px;">
                        @php
                            $cls = 'background:rgba(234,179,8,0.18);border:1px solid rgba(234,179,8,0.5);color:#fef3c7;';
                            if($dep->status === 'approved'){
                                $cls = 'background:rgba(34,197,94,0.18);border:1px solid rgba(34,197,94,0.5);color:#bbf7d0;';
                            }elseif($dep->status === 'rejected'){
                                $cls = 'background:rgba(239,68,68,0.18);border:1px solid rgba(239,68,68,0.5);color:#fecaca;';
                            }
                        @endphp
                        <span style="font-size:11px;padding:3px 8px;border-radius:999px;{{ $cls }}">
                            {{ ucfirst($dep->status) }}
                        </span>
                    </div>

                    @if($dep->status === 'pending')
                        <form method="POST" action="{{ route('admin.deposits.approve', $dep->id) }}" style="margin-bottom:4px;">
                            @csrf
                            <button type="submit" style="
                                border:none;
                                border-radius:999px;
                                padding:4px 10px;
                                font-size:11px;
                                font-weight:600;
                                background:linear-gradient(90deg,#22c55e,#16a34a);
                                color:#fff;
                                box-shadow:0 8px 20px rgba(22,163,74,.6);
                            ">
                                Approve
                            </button>
                        </form>

                        <form method="POST" action="{{ route('admin.deposits.reject', $dep->id) }}">
                            @csrf
                            <button type="submit" style="
                                border:none;
                                border-radius:999px;
                                padding:4px 10px;
                                font-size:11px;
                                font-weight:600;
                                background:rgba(239,68,68,0.9);
                                color:#fff;
                                box-shadow:0 8px 18px rgba(239,68,68,.6);
                            ">
                                Reject
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div style="font-size:12px;color:#9ca3af;">
                No deposits yet.
            </div>
        @endforelse

        <div style="margin-top:8px;">
            {{ $deposits->links() }}
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('content')
<style>
    .sw-admin-shell{
        max-width:480px;
        margin:0 auto;
        padding:20px;
        color:#f9fafb;
    }
    .sw-admin-card{
        background:radial-gradient(circle at top left,#0f172a,#020617);
        border-radius:26px;
        padding:20px 18px 22px;
        box-shadow:0 26px 60px rgba(0,0,0,.9);
    }
    .sw-admin-title{
        font-size:20px;
        font-weight:800;
        margin-bottom:4px;
    }
    .sw-admin-sub{
        font-size:12px;
        color:#9ca3af;
        margin-bottom:10px;
    }
    .sw-table-wrap{
        margin-top:8px;
        border-radius:18px;
        background:rgba(15,23,42,.95);
        overflow:hidden;
        border:1px solid rgba(148,163,184,.35);
    }
    .sw-table{
        width:100%;
        border-collapse:collapse;
        font-size:12px;
    }
    .sw-table thead{
        background:linear-gradient(90deg,#0f172a,#020617);
    }
    .sw-table th,
    .sw-table td{
        padding:8px 10px;
        text-align:left;
        border-bottom:1px solid rgba(30,64,175,.3);
        vertical-align:middle;
    }
    .sw-table th{
        font-size:11px;
        text-transform:uppercase;
        letter-spacing:.04em;
        color:#9ca3af;
    }
    .sw-table tr:last-child td{
        border-bottom:none;
    }
    .sw-empty{
        padding:12px 14px;
        font-size:13px;
        color:#94a3b8;
        text-align:center;
    }
    .sw-admin-footer-link{
        display:block;
        margin-top:16px;
        text-align:center;
        font-size:13px;
        color:#60a5fa;
        text-decoration:none;
    }
</style>

<div class="sw-admin-shell">
    <div class="sw-admin-card">
        <div class="sw-admin-title">Users</div>
        <div class="sw-admin-sub">
            All registered players with their current coin balance.
        </div>

        @if($users->isEmpty())
            <div class="sw-empty">
                No users found.
            </div>
        @else
            <div class="sw-table-wrap">
                <table class="sw-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Email</th>
                            <th>Coins</th>
                            <th>Joined</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $u)
                            <tr>
                                <td>{{ $u->id }}</td>
                                <td>{{ $u->email }}</td>
                                <td>{{ $u->coins ?? 0 }}</td>
                                <td>{{ optional($u->created_at)->format('Y-m-d') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <a href="{{ route('admin.dashboard') }}" class="sw-admin-footer-link">
        ← Back to Admin dashboard
    </a>
</div>
@endsection

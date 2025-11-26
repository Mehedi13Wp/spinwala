@extends('layout')

@section('content')
<style>
    .sw-admin-wrap{
        max-width:480px;
        margin:0 auto;
    }
    .sw-page-title{
        font-size:22px;
        font-weight:800;
        margin-bottom:4px;
    }
    .sw-page-sub{
        font-size:13px;
        color:#9ca3af;
        margin-bottom:16px;
    }
    .sw-card{
        border-radius:22px;
        padding:16px 18px;
        background:radial-gradient(circle at top left,#111827,#020617 55%);
        box-shadow:0 22px 45px rgba(0,0,0,.9);
        border:1px solid rgba(148,163,184,.2);
    }
    .sw-alert-success{
        background:rgba(34,197,94,.09);
        border:1px solid rgba(34,197,94,.6);
        color:#bbf7d0;
        padding:9px 12px;
        border-radius:999px;
        font-size:13px;
        margin-bottom:10px;
        text-align:center;
    }
    .sw-users-header{
        display:flex;
        justify-content:space-between;
        align-items:center;
        margin-bottom:10px;
    }
    .sw-users-title{
        font-size:18px;
        font-weight:700;
    }
    .sw-users-count{
        font-size:12px;
        padding:4px 10px;
        border-radius:999px;
        background:rgba(15,23,42,.7);
        border:1px solid rgba(148,163,184,.4);
        color:#e5e7eb;
    }
    .sw-user-row{
        padding:10px 0;
        border-bottom:1px solid rgba(31,41,55,.9);
        display:flex;
        justify-content:space-between;
        gap:10px;
    }
    .sw-user-info{
        font-size:13px;
    }
    .sw-user-email{
        font-weight:600;
        color:#e5e7eb;
        word-break:break-all;
    }
    .sw-user-meta{
        font-size:12px;
        color:#9ca3af;
        margin-top:2px;
    }
    .sw-badge-admin{
        display:inline-block;
        font-size:11px;
        padding:2px 8px;
        border-radius:999px;
        background:linear-gradient(90deg,#3b82f6,#6366f1);
        color:#e5e7eb;
        margin-left:6px;
    }
    .sw-user-actions{
        display:flex;
        flex-direction:column;
        align-items:flex-end;
        justify-content:center;
        gap:4px;
        min-width:80px;
    }
    .sw-btn-delete{
        border:none;
        border-radius:999px;
        padding:6px 12px;
        font-size:12px;
        font-weight:700;
        background:linear-gradient(90deg,#f97373,#ef4444);
        color:#fff;
        box-shadow:0 10px 22px rgba(239,68,68,.8);
    }
    .sw-btn-delete:disabled{
        opacity:.4;
        box-shadow:none;
    }
    .sw-no-users{
        font-size:13px;
        color:#9ca3af;
        padding:10px 0 4px;
        text-align:center;
    }
    .sw-back-link{
        display:inline-block;
        margin-top:14px;
        font-size:13px;
        color:#9ca3af;
        text-decoration:none;
    }
</style>

<div class="sw-admin-wrap">
    <div class="sw-page-title">Users</div>
    <div class="sw-page-sub">
        Manage registered users, check their coin balance and remove spam accounts.
    </div>

    <div class="sw-card">
        @if(session('success'))
            <div class="sw-alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="sw-users-header">
            <div class="sw-users-title">All users</div>
            <div class="sw-users-count">
                Total: {{ $users->count() }}
            </div>
        </div>

        @forelse($users as $user)
            <div class="sw-user-row">
                <div class="sw-user-info">
                    <div class="sw-user-email">
                        {{ $user->email }}
                        @if($user->email === 'freelancermehedi400@gmail.com')
                            <span class="sw-badge-admin">Admin</span>
                        @endif
                    </div>
                    <div class="sw-user-meta">
                        Coins: {{ $user->coins ?? 0 }} • ID: {{ $user->id }}
                    </div>
                </div>

                <div class="sw-user-actions">
                    @if($user->email === 'freelancermehedi400@gmail.com')
                        <button class="sw-btn-delete" disabled>Protected</button>
                    @else
                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST"
                              onsubmit="return confirm('Are you sure you want to delete this user?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="sw-btn-delete">
                                Delete
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="sw-no-users">
                No users found yet.
            </div>
        @endforelse

        <a href="{{ route('admin.dashboard') }}" class="sw-back-link">
            ← Back to admin dashboard
        </a>
    </div>
</div>
@endsection

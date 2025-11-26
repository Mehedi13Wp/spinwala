@extends('layouts.app')

@section('content')
<style>
    .pin-title{
        font-size:18px;
        font-weight:700;
        margin-bottom:4px;
    }
    .pin-sub{
        font-size:12px;
        color:#9ca3af;
        margin-bottom:12px;
    }
    .pin-input{
        width:100%;
        border-radius:999px;
        border:1px solid #1f2937;
        padding:10px 14px;
        background:#020617;
        color:#e5e7eb;
        font-size:16px;
        letter-spacing:4px;
        text-align:center;
    }
    .pin-input:focus{
        outline:none;
        border-color:#22c55e;
        box-shadow:0 0 0 1px rgba(34,197,94,0.4);
    }
    .pin-btn{
        margin-top:12px;
        width:100%;
        border:none;
        border-radius:999px;
        padding:10px 0;
        font-size:15px;
        font-weight:700;
        background:linear-gradient(90deg,#22c55e,#16a34a);
        color:#fff;
        box-shadow:0 14px 32px rgba(22,163,74,.75);
    }
    .pin-error{
        margin-top:6px;
        font-size:12px;
        color:#fecaca;
    }
    .pin-meta{
        margin-top:10px;
        font-size:11px;
        color:#9ca3af;
        display:flex;
        justify-content:space-between;
    }
</style>

<div>
    <div class="pin-title">Admin PIN</div>
    <div class="pin-sub">
        Hi {{ $admin->name }}, enter your secret admin PIN to access the dashboard.
    </div>

    @if(session('error'))
        <div class="pin-error">{{ session('error') }}</div>
    @endif

    <form method="POST" action="{{ route('admin.verify_pin') }}">
        @csrf
        <input
            type="password"
            name="pin"
            class="pin-input"
            placeholder="••••"
            inputmode="numeric"
            autocomplete="off"
        >
        @error('pin')
            <div class="pin-error">{{ $message }}</div>
        @enderror

        <button type="submit" class="pin-btn">
            Unlock Admin Panel 🔐
        </button>
    </form>

    <div class="pin-meta">
        <a href="{{ route('home') }}" style="color:#a5b4fc; text-decoration:none;">← Back to Spin</a>
        <span>Only you can see this.</span>
    </div>
</div>
@endsection

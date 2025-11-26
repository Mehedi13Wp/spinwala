<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>SpinWala</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- CSRF --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        *{box-sizing:border-box;margin:0;padding:0;font-family:-apple-system,BlinkMacSystemFont,"SF Pro Text","Roboto","Helvetica Neue",Arial,sans-serif;}
        body{
            min-height:100vh;
            background:radial-gradient(circle at top,#0b1220,#020617 55%,#000 100%);
            color:#e5e7eb;
            display:flex;
            align-items:center;
            justify-content:center;
            padding:16px;
        }
        .app-shell{
            width:100%;
            max-width:430px;
        }
        .card{
            background:radial-gradient(circle at top,#020617,#020617 40%,#020617);
            border-radius:32px;
            box-shadow:0 24px 60px rgba(0,0,0,0.85);
            padding:20px 16px 24px;
            border:1px solid rgba(148,163,184,0.15);
        }
        .flash{
            margin-bottom:10px;
            padding:8px 12px;
            border-radius:999px;
            font-size:13px;
        }
        .flash-success{background:rgba(34,197,94,0.16);color:#bbf7d0;}
        .flash-error{background:rgba(248,113,113,0.16);color:#fecaca;}
    </style>
</head>
<body>
<div class="app-shell">
    {{-- flash message --}}
    @if(session('success'))
        <div class="flash flash-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="flash flash-error">{{ session('error') }}</div>
    @endif

    <div class="card">
        @yield('content')
    </div>
</div>
</body>
</html>

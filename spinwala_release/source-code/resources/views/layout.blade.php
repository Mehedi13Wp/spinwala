<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ $title ?? 'SpinWala' }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body{
            margin:0;
            font-family: system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;
            background: radial-gradient(circle at top, #0f172a, #020617);
            color:#e5e7eb;
        }
        .wrapper{
            min-height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
            padding:16px;
        }
        .card{
            width:100%;
            max-width:420px;
            background:rgba(15,23,42,0.9);
            border-radius:24px;
            border:1px solid rgba(148,163,184,0.4);
            box-shadow:0 20px 40px rgba(15,23,42,0.7);
            padding:20px 18px 22px;
        }
        .card-header{
            text-align:center;
            margin-bottom:16px;
        }
        .title{
            font-size:26px;
            font-weight:800;
            letter-spacing:0.03em;
        }
        .subtitle{
            font-size:13px;
            color:#9ca3af;
        }
        .points{
            display:flex;
            align-items:baseline;
            justify-content:center;
            gap:4px;
            margin-top:8px;
        }
        .points-main{
            font-size:42px;
            font-weight:800;
            background:linear-gradient(135deg,#facc15,#f97316);
            -webkit-background-clip:text;
            color:transparent;
        }
        .points-label{
            font-size:12px;
            color:#9ca3af;
        }
        .wheel-wrap{
            display:flex;
            justify-content:center;
            margin:18px 0 10px;
        }
        .wheel{
            width:230px;
            height:230px;
            border-radius:50%;
            background:conic-gradient(
                #fbbf24 0deg 45deg,
                #0ea5e9 45deg 90deg,
                #22c55e 90deg 135deg,
                #f97316 135deg 180deg,
                #6366f1 180deg 225deg,
                #ec4899 225deg 270deg,
                #22c55e 270deg 315deg,
                #fbbf24 315deg 360deg
            );
            position:relative;
            padding:14px;
            box-shadow:0 16px 32px rgba(0,0,0,0.6);
        }
        .wheel-inner{
            width:100%;
            height:100%;
            border-radius:50%;
            background:radial-gradient(circle at 30% 30%,#1f2937,#020617);
            display:flex;
            align-items:center;
            justify-content:center;
            border:3px solid rgba(15,23,42,0.9);
        }
        .wheel-center{
            width:88px;
            height:88px;
            border-radius:50%;
            background:radial-gradient(circle,#f97316,#d97706);
            box-shadow:0 0 0 3px rgba(15,23,42,0.9),
                       0 0 20px rgba(248,250,252,0.4);
            display:flex;
            flex-direction:column;
            align-items:center;
            justify-content:center;
            color:#0b1120;
            font-weight:700;
            font-size:20px;
        }
        .wheel-center span{
            font-size:11px;
            text-transform:uppercase;
            letter-spacing:0.09em;
        }
        .pointer{
            position:absolute;
            top:-14px;
            left:50%;
            transform:translateX(-50%);
            width:0;
            height:0;
            border-left:14px solid transparent;
            border-right:14px solid transparent;
            border-bottom:20px solid #f9fafb;
            filter:drop-shadow(0 4px 4px rgba(0,0,0,0.4));
        }
        .info{
            text-align:center;
            font-size:13px;
            color:#9ca3af;
            margin-bottom:10px;
        }
        .badge{
            display:inline-flex;
            align-items:center;
            gap:6px;
            border-radius:999px;
            border:1px solid rgba(148,163,184,0.4);
            padding:4px 10px;
            background:rgba(15,23,42,0.7);
            font-size:11px;
            margin-top:4px;
        }
        .btn{
            width:100%;
            border:none;
            outline:none;
            margin-top:4px;
            padding:12px 16px;
            border-radius:999px;
            font-size:15px;
            font-weight:600;
            background:linear-gradient(135deg,#22c55e,#16a34a);
            color:#f9fafb;
            cursor:pointer;
            box-shadow:0 10px 25px rgba(34,197,94,0.45);
        }
        .btn:active{
            transform:translateY(1px);
            box-shadow:0 6px 16px rgba(34,197,94,0.35);
        }
        .result{
            margin-top:10px;
            text-align:center;
            font-size:14px;
        }
        .result-positive{
            color:#4ade80;
        }
        .result-zero{
            color:#f97316;
        }
        @media (max-width:480px){
            .card{
                border-radius:20px;
                padding:18px 14px 20px;
            }
            .wheel{
                width:210px;
                height:210px;
            }
        }
    </style>
</head>
<body>
<div class="wrapper">
    <div class="card">
        @yield('content')
    </div>
</div>
</body>
</html>

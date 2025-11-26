<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Sign up – SpinWala</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <style>
        :root{
            --bg:#020617;
            --card:#020617;
            --accent:#22c55e;
            --accent2:#f97316;
            --text:#e5e7eb;
            --muted:#9ca3af;
        }
        *{box-sizing:border-box;margin:0;padding:0;}
        body{
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:radial-gradient(circle at top,#0f172a,#020617 55%);
            font-family:-apple-system,BlinkMacSystemFont,"SF Pro Text",system-ui,sans-serif;
            color:var(--text);
        }
        .app{width:100%;max-width:420px;padding:18px;}
        .card{
            background:radial-gradient(circle at top,#020617,#020617 45%,#000 100%);
            border-radius:28px;
            padding:22px 18px 20px;
            box-shadow:0 18px 60px rgba(0,0,0,0.8);
        }
        .title{font-size:26px;font-weight:800;letter-spacing:.03em;}
        .subtitle{margin-top:4px;font-size:14px;color:var(--muted);}
        form{margin-top:18px;}
        .field{margin-bottom:14px;}
        label{display:block;font-size:13px;margin-bottom:6px;color:var(--muted);}
        input{
            width:100%;
            padding:11px 12px;
            border-radius:14px;
            border:1px solid #1f2937;
            background:#020617;
            color:var(--text);
            font-size:14px;
        }
        input:focus{outline:none;border-color:#22c55e;box-shadow:0 0 0 1px rgba(34,197,94,.4);}
        .btn{
            width:100%;
            margin-top:6px;
            padding:12px 16px;
            border-radius:999px;
            border:none;
            font-weight:700;
            font-size:16px;
            background:linear-gradient(90deg,#22c55e,#16a34a);
            color:#fff;
            box-shadow:0 14px 32px rgba(22,163,74,.6);
        }
        .link-row{
            margin-top:14px;
            font-size:13px;
            text-align:center;
            color:var(--muted);
        }
        a{color:#38bdf8;text-decoration:none;}
        a:hover{text-decoration:underline;}
        .error{
            margin-top:8px;
            padding:8px 10px;
            border-radius:12px;
            font-size:13px;
            background:rgba(248,113,113,.16);
            color:#fecaca;
            border:1px solid rgba(248,113,113,.4);
        }
    </style>
</head>
<body>
<div class="app">
    <div class="card">
        <div class="title">Create account</div>
        <p class="subtitle">SpinWala এ account খুলে daily bonus points জিতুন।</p>

        @if($errors->any())
            <div class="error">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('register.submit') }}">
            @csrf

            <div class="field">
                <label for="name">Name</label>
                <input id="name" type="text" name="name"
                       value="{{ old('name') }}" required autofocus />
            </div>

            <div class="field">
                <label for="email">Email</label>
                <input id="email" type="email" name="email"
                       value="{{ old('email') }}" required />
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" required />
            </div>

            <div class="field">
                <label for="password_confirmation">Confirm password</label>
                <input id="password_confirmation" type="password"
                       name="password_confirmation" required />
            </div>

            <button class="btn" type="submit">Create account</button>
        </form>

        <div class="link-row">
            Already have an account?
            <a href="{{ route('login') }}">Login</a>
        </div>
    </div>
</div>
</body>
</html>

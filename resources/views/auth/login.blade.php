<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Login – SpinWala</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        *{box-sizing:border-box;margin:0;padding:0;font-family:-apple-system,BlinkMacSystemFont,"SF Pro Text",system-ui,sans-serif;}
        body{
            min-height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
            background:radial-gradient(circle at top,#0b1220,#020617 55%,#000 100%);
            color:#e5e7eb;
            padding:16px;
        }
        .app{width:100%;max-width:430px;}
        .card{
            background:radial-gradient(circle at top,#020617,#020617 40%,#020617);
            border-radius:28px;
            box-shadow:0 24px 60px rgba(0,0,0,0.9);
            padding:20px 18px 22px;
            border:1px solid rgba(148,163,184,0.2);
        }
        .title{font-size:22px;font-weight:800;margin-bottom:4px;}
        .subtitle{font-size:12px;color:#9ca3af;margin-bottom:12px;}
        .tabs{display:flex;margin-bottom:14px;border-radius:999px;background:#020617;border:1px solid rgba(55,65,81,0.9);padding:2px;}
        .tab-btn{
            flex:1;
            border:none;
            border-radius:999px;
            padding:8px 0;
            font-size:13px;
            font-weight:600;
            background:transparent;
            color:#9ca3af;
        }
        .tab-btn.active{
            background:linear-gradient(90deg,#22c55e,#16a34a);
            color:#fff;
            box-shadow:0 10px 25px rgba(22,163,74,.7);
        }
        .field{margin-top:10px;}
        .field label{font-size:13px;margin-bottom:4px;display:block;}
        .input{
            width:100%;
            border-radius:16px;
            border:1px solid #1f2937;
            padding:10px 12px;
            background:#020617;
            color:#e5e7eb;
            font-size:14px;
        }
        .input::placeholder{color:#6b7280;}
        .btn-main{
            margin-top:14px;
            width:100%;
            border:none;
            border-radius:999px;
            padding:11px 16px;
            font-size:15px;
            font-weight:700;
            background:linear-gradient(90deg,#22c55e,#16a34a);
            color:#fff;
            box-shadow:0 14px 35px rgba(22,163,74,.7);
        }
        .help-row{
            margin-top:10px;
            font-size:12px;
            color:#9ca3af;
            text-align:center;
        }
        .link{
            color:#a5b4fc;
            text-decoration:none;
        }
        .errors{
            margin-bottom:10px;
            padding:8px 10px;
            border-radius:12px;
            font-size:12px;
            background:rgba(248,113,113,.1);
            border:1px solid rgba(248,113,113,.4);
            color:#fecaca;
        }
        .errors ul{margin-left:16px;margin-top:4px;}
        .flash{
            margin-bottom:10px;
            padding:8px 10px;
            border-radius:12px;
            font-size:12px;
            background:rgba(34,197,94,.18);
            border:1px solid rgba(34,197,94,.4);
            color:#bbf7d0;
        }
        .tab-pane{display:none;}
        .tab-pane.active{display:block;}
        .top-link{
            font-size:12px;
            color:#9ca3af;
            margin-bottom:8px;
        }
    </style>
</head>
<body>
<div class="app">
    <div class="card">
        <div class="top-link">
            <a href="{{ route('home') }}" style="color:#9ca3af;text-decoration:none;">&larr; Back to Spin</a>
        </div>
        <div class="title">Welcome to SpinWala</div>
        <div class="subtitle">Login or create a free account to start spinning & earning coins.</div>

        @if(session('success'))
            <div class="flash">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="errors"><ul><li>{{ session('error') }}</li></ul></div>
        @endif
        @if($errors->any())
            <div class="errors">
                <strong>Fix these:</strong>
                <ul>
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="tabs">
            <button class="tab-btn active" id="tab-login-btn" onclick="showTab('login')">Login</button>
            <button class="tab-btn" id="tab-signup-btn" onclick="showTab('signup')">Sign up</button>
        </div>

        {{-- LOGIN TAB --}}
        <div class="tab-pane active" id="tab-login">
            <form method="POST" action="{{ route('login.submit') }}">
                @csrf
                <div class="field">
                    <label>Email</label>
                    <input class="input" type="email" name="email" value="{{ old('email') }}" required placeholder="you@example.com">
                </div>
                <div class="field">
                    <label>Password</label>
                    <input class="input" type="password" name="password" required placeholder="********">
                </div>
                <button class="btn-main" type="submit">Login</button>
            </form>
        </div>

        {{-- SIGNUP TAB --}}
        <div class="tab-pane" id="tab-signup">
            <form method="POST" action="{{ route('signup.submit') }}">
                @csrf
                <div class="field">
                    <label>User name</label>
                    <input class="input" type="text" name="name" value="{{ old('name') }}" required placeholder="Your name">
                </div>
                <div class="field">
                    <label>Email</label>
                    <input class="input" type="email" name="email" value="{{ old('email') }}" required placeholder="you@example.com">
                </div>
                <div class="field">
                    <label>Password</label>
                    <input class="input" type="password" name="password" required placeholder="Min 8 characters">
                </div>
                <div class="field">
                    <label>Confirm password</label>
                    <input class="input" type="password" name="password_confirmation" required placeholder="Repeat password">
                </div>
                <button class="btn-main" type="submit">Create account</button>
            </form>
        </div>

        <div class="help-row">
            Admin email: <span class="link">freelancermehedi400@gmail.com</span><br>
            Use this account to access /admin dashboard.
        </div>
    </div>
</div>

<script>
    function showTab(tab){
        const loginBtn  = document.getElementById('tab-login-btn');
        const signupBtn = document.getElementById('tab-signup-btn');
        const loginPane = document.getElementById('tab-login');
        const signupPane= document.getElementById('tab-signup');

        if(tab === 'login'){
            loginBtn.classList.add('active');
            signupBtn.classList.remove('active');
            loginPane.classList.add('active');
            signupPane.classList.remove('active');
        }else{
            signupBtn.classList.add('active');
            loginBtn.classList.remove('active');
            signupPane.classList.add('active');
            loginPane.classList.remove('active');
        }
    }
</script>
</body>
</html>

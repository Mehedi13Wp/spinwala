<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Login / Sign up – SpinWala</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    {{-- Bootstrap 5 CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            min-height:100vh;
            background:radial-gradient(circle at top,#0b1220,#020617 55%,#000 100%);
            display:flex;
            align-items:center;
            justify-content:center;
            padding:16px;
            font-family:-apple-system,BlinkMacSystemFont,"SF Pro Text","Roboto","Helvetica Neue",Arial,sans-serif;
            color:#e5e7eb;
        }
        .auth-shell{
            width:100%;
            max-width:420px;
        }
        .auth-card{
            background:radial-gradient(circle at top,#020617,#020617 40%,#020617);
            border-radius:28px;
            box-shadow:0 24px 60px rgba(0,0,0,0.85);
            padding:20px 18px 22px;
            border:1px solid rgba(148,163,184,0.2);
        }
        .brand-title{
            font-size:24px;
            font-weight:800;
        }
        .brand-sub{
            font-size:13px;
            color:#9ca3af;
        }
        .nav-pills .nav-link{
            border-radius:999px;
            font-weight:600;
            font-size:14px;
        }
        .nav-pills .nav-link.active{
            background:linear-gradient(90deg,#22c55e,#16a34a);
            box-shadow:0 12px 30px rgba(22,163,74,.7);
        }
        .form-control, .form-control:focus{
            background-color:#020617;
            border-radius:14px;
            border:1px solid #1f2937;
            color:#e5e7eb;
            box-shadow:none;
            font-size:14px;
        }
        .form-label{
            font-size:13px;
            margin-bottom:4px;
        }
        .auth-btn{
            border-radius:999px;
            width:100%;
            padding:10px 0;
            font-weight:700;
            margin-top:10px;
            font-size:15px;
        }
        .auth-btn-primary{
            background:linear-gradient(90deg,#22c55e,#16a34a);
            border:none;
            box-shadow:0 14px 32px rgba(22,163,74,.75);
        }
        .auth-btn-login{
            background:linear-gradient(90deg,#6366f1,#4f46e5);
            border:none;
            box-shadow:0 14px 32px rgba(79,70,229,.75);
        }
        .divider-text{
            text-align:center;
            font-size:12px;
            color:#6b7280;
            margin:8px 0;
        }
        a{
            color:#a5b4fc;
            text-decoration:none;
        }
        .error-text{
            color:#fecaca;
            font-size:12px;
            margin-top:2px;
        }
    </style>
</head>
<body>
<div class="auth-shell">
    <div class="auth-card">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <div class="brand-title">SpinWala</div>
                <div class="brand-sub">Login or create a free account.</div>
            </div>
            <a href="{{ route('home') }}" class="text-muted" style="font-size:12px;">← Back</a>
        </div>

        {{-- Flash messages --}}
        @if(session('success'))
            <div class="alert alert-success py-2 px-3 mb-2" style="font-size:13px;border-radius:999px;">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger py-2 px-3 mb-2" style="font-size:13px;border-radius:999px;">
                {{ session('error') }}
            </div>
        @endif

        {{-- Tabs --}}
        <ul class="nav nav-pills mb-3 rounded-pill bg-dark bg-opacity-50 p-1" id="authTabs" role="tablist">
            <li class="nav-item flex-fill" role="presentation">
                <button class="nav-link active w-100 py-1" id="login-tab" data-bs-toggle="pill"
                        data-bs-target="#login-pane" type="button" role="tab">
                    Login
                </button>
            </li>
            <li class="nav-item flex-fill" role="presentation">
                <button class="nav-link w-100 py-1" id="signup-tab" data-bs-toggle="pill"
                        data-bs-target="#signup-pane" type="button" role="tab">
                    Sign up
                </button>
            </li>
        </ul>

        <div class="tab-content" id="authTabsContent">
            {{-- Login form --}}
            <div class="tab-pane fade show active" id="login-pane" role="tabpanel">
                <form method="POST" action="{{ route('login.submit') }}">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label">Email or Username</label>
                        <input type="text" name="login_id" class="form-control"
                               value="{{ old('login_id') }}"
                               placeholder="you@example.com or username">
                        @error('login_id')
                            <div class="error-text">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••">
                        @error('password')
                            <div class="error-text">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-1 mb-1" style="font-size:12px;">
                        <div>
                            <input type="checkbox" id="remember" name="remember" class="form-check-input me-1">
                            <label for="remember" class="form-check-label">Remember me</label>
                        </div>
                        <a href="#">Forgot password?</a>
                    </div>
                    <button type="submit" class="btn auth-btn auth-btn-login">
                        Login
                    </button>
                </form>
            </div>

            {{-- Sign up form --}}
            <div class="tab-pane fade" id="signup-pane" role="tabpanel">
                <form method="POST" action="{{ route('signup.submit') }}">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label">User name</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Your username">
                        @error('name')
                            <div class="error-text">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="you@example.com">
                        @error('email')
                            <div class="error-text">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Min 6 characters">
                        @error('password')
                            <div class="error-text">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Confirm password</label>
                        <input type="password" name="password_confirmation" class="form-control" placeholder="Repeat password">
                    </div>
                    <button type="submit" class="btn auth-btn auth-btn-primary">
                        Create account
                    </button>
                </form>
            </div>
        </div>

        <div class="divider-text mt-3">
            By continuing, you agree to our <a href="#">Terms</a> &amp; <a href="#">Privacy</a>.
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

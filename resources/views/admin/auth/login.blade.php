<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; background: #f0f2f5; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-wrap { width: 100%; max-width: 400px; padding: 1rem; }
        .login-brand { text-align: center; margin-bottom: 2rem; }
        .login-brand h1 { font-size: 1.6rem; font-weight: 700; color: #1e2a3a; }
        .login-brand h1 span { color: #3b82f6; }
        .login-brand p { font-size: .85rem; color: #64748b; margin-top: .3rem; }
        .login-card { background: #fff; border-radius: 10px; border: 1px solid #e2e8f0; padding: 2rem; box-shadow: 0 4px 24px rgba(0,0,0,.06); }
        .form-group { margin-bottom: 1.1rem; }
        .form-group label { display: block; font-size: .825rem; font-weight: 500; color: #374151; margin-bottom: .35rem; }
        .form-control { width: 100%; padding: .6rem .8rem; border: 1px solid #d1d5db; border-radius: 6px; font-size: .875rem; color: #1a202c; outline: none; transition: border-color .15s; }
        .form-control:focus { border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59,130,246,.1); }
        .form-error { color: #dc2626; font-size: .78rem; margin-top: .3rem; }
        .btn-login { width: 100%; padding: .65rem; background: #3b82f6; color: #fff; border: none; border-radius: 6px; font-size: .9rem; font-weight: 600; cursor: pointer; margin-top: .5rem; transition: background .15s; }
        .btn-login:hover { background: #2563eb; }
        .alert-danger { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; padding: .7rem .9rem; border-radius: 6px; font-size: .85rem; margin-bottom: 1.1rem; }
        .remember-row { display: flex; align-items: center; gap: .5rem; font-size: .825rem; color: #374151; margin-bottom: .25rem; }
        .remember-row input { cursor: pointer; }
    </style>
</head>
<body>
    <div class="login-wrap">
        <div class="login-brand">
            <h1><span>HR</span>Hunt</h1>
            <p>Sign in to your admin panel</p>
        </div>
        <div class="login-card">
            @if($errors->any())
                <div class="alert-danger">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('admin.login.post') }}">
                @csrf

                <div class="form-group">
                    <label for="email">Email address</label>
                    <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" autofocus required>
                    @error('email') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control" required>
                    @error('password') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div class="remember-row">
                    <input type="checkbox" id="remember" name="remember">
                    <label for="remember">Remember me</label>
                </div>

                <button type="submit" class="btn-login">Sign In</button>
            </form>
        </div>
    </div>
</body>
</html>
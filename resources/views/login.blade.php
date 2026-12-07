
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin BPMSPH</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            display: grid;
            min-height: 100vh;
            margin: 0;
            padding: 24px;
            place-items: center;
            background: #f2f6fc;
            color: #17243b;
            font-family: Inter, sans-serif;
        }
        .login-card {
            width: min(100%, 420px);
            padding: 38px;
            border: 1px solid #dce7f5;
            border-radius: 18px;
            background: #fff;
            box-shadow: 0 16px 42px rgba(11, 63, 120, .09);
        }
        .login-header { margin-bottom: 28px; text-align: center; }
        .login-logo {
            display: block;
            width: 76px;
            height: 76px;
            margin: 0 auto 18px;
            object-fit: contain;
        }
        h1 {
            margin: 0 0 8px;
            font: 800 24px 'Plus Jakarta Sans', sans-serif;
            letter-spacing: -.03em;
        }
        .login-header p { margin: 0; color: #64748b; font-size: 14px; line-height: 1.5; }
        .field { margin-bottom: 18px; }
        label { display: block; margin-bottom: 7px; font-size: 13px; font-weight: 600; }
        input {
            width: 100%;
            min-height: 46px;
            padding: 11px 13px;
            border: 1px solid #cbd8e8;
            border-radius: 9px;
            background: #fff;
            color: #17243b;
            font: inherit;
        }
        input:focus { border-color: #2e65ab; outline: 3px solid rgba(46, 101, 171, .15); }
        .error {
            margin-bottom: 16px;
            padding: 11px 13px;
            border: 1px solid #f3c7c7;
            border-radius: 9px;
            background: #fff4f4;
            color: #a52c2c;
            font-size: 13px;
        }
        .login-button {
            width: 100%;
            min-height: 46px;
            margin-top: 6px;
            border: 0;
            border-radius: 9px;
            background: #0b4f9e;
            color: #fff;
            font: 700 14px 'Plus Jakarta Sans', sans-serif;
            cursor: pointer;
        }
        .login-button:hover { background: #0b3d78; }
        @media (max-width: 480px) { .login-card { padding: 28px 22px; } }
    </style>
</head>
<body>
    <main class="login-card">
        <header class="login-header">
            <img src="{{ asset('img/logo-bpmsph.jpeg') }}" class="login-logo" alt="Logo BPMSPH">
            <h1>Login Admin BPMSPH</h1>
        </header>
        <form method="POST" action="{{ route('admin.login.post') }}">
            @csrf
            <div class="field">
                <label for="username">Username</label>
                <input id="username" type="text" name="username" value="{{ old('username') }}" autocomplete="username" required autofocus>
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" autocomplete="current-password" required>
            </div>
            @if($errors->any())
                <div class="error" role="alert">{{ $errors->first() }}</div>
            @endif
            <button class="login-button" type="submit">Masuk</button>
        </form>
    </main>
</body>
</html>

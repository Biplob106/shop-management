<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>লগইন - যতিন্দ্র ফার্নিচার</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600&display=swap');
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Hind Siliguri', sans-serif;
            background: #f3f4f6;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }
        .login-card {
            background: #fff;
            border-radius: 12px;
            border: 1px solid #e5e7eb;
            padding: 40px 36px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.06);
        }
        .logo {
            text-align: center;
            margin-bottom: 28px;
        }
        .logo .shop-name {
            font-size: 20px;
            font-weight: 600;
            color: #111827;
        }
        .logo .shop-sub {
            font-size: 12px;
            color: #9ca3af;
            margin-top: 4px;
        }
        h2 {
            font-size: 16px;
            font-weight: 500;
            color: #374151;
            margin-bottom: 24px;
            text-align: center;
        }
        .form-group { margin-bottom: 16px; }
        label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: #374151;
            margin-bottom: 5px;
        }
        input {
            width: 100%;
            padding: 9px 12px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-family: inherit;
            font-size: 14px;
            color: #1f2937;
            background: #fff;
            transition: border-color 0.15s;
        }
        input:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37,99,235,0.1);
        }
        .error-text {
            color: #dc2626;
            font-size: 12px;
            margin-top: 4px;
        }
        .alert-danger {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #dc2626;
            padding: 10px 14px;
            border-radius: 6px;
            font-size: 13px;
            margin-bottom: 16px;
        }
        .remember-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
        }
        .remember-row input[type="checkbox"] {
            width: auto;
            cursor: pointer;
        }
        .remember-row label {
            margin: 0;
            font-size: 13px;
            color: #6b7280;
            cursor: pointer;
        }
        .btn-login {
            width: 100%;
            padding: 10px;
            background: #2563eb;
            color: #fff;
            border: none;
            border-radius: 6px;
            font-family: inherit;
            font-size: 15px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.15s;
        }
        .btn-login:hover { background: #1e40af; }
    </style>
</head>
<body>
<div class="login-card">
    <div class="logo">
        <div class="shop-name">🪑 যতিন্দ্র ফার্নিচার</div>
        <div class="shop-sub">ম্যানেজমেন্ট সিস্টেম</div>
    </div>
    <h2>আপনার অ্যাকাউন্টে লগইন করুন</h2>

    @if($errors->any())
        <div class="alert-danger">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="form-group">
            <label for="email">ইমেইল</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" autofocus autocomplete="email">
            @error('email') <div class="error-text">{{ $message }}</div> @enderror
        </div>
        <div class="form-group">
            <label for="password">পাসওয়ার্ড</label>
            <input type="password" id="password" name="password" autocomplete="current-password">
            @error('password') <div class="error-text">{{ $message }}</div> @enderror
        </div>
        <div class="remember-row">
            <input type="checkbox" id="remember" name="remember">
            <label for="remember">মনে রাখুন</label>
        </div>
        <button type="submit" class="btn-login">লগইন করুন</button>
    </form>
</div>
</body>
</html>

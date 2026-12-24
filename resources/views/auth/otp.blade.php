<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>UNIPeer | Verify Code</title>
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: system-ui, -apple-system, "Segoe UI", sans-serif;
            background: linear-gradient(135deg, #1a6ed8, #d9a877);
        }
        .card {
            background: #fff;
            width: 100%;
            max-width: 380px;
            padding: 32px 28px;
            border-radius: 14px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .2);
        }
        h1 { margin: 0 0 8px; font-size: 22px; color: #012047; text-align: center; }
        p { margin: 0 0 20px; font-size: 14px; color: #555; text-align: center; }
        input[type=text] {
            width: 100%;
            box-sizing: border-box;
            padding: 12px;
            font-size: 24px;
            letter-spacing: 8px;
            text-align: center;
            border: 1px solid #ccd;
            border-radius: 8px;
        }
        button {
            width: 100%;
            margin-top: 16px;
            padding: 12px;
            font-size: 16px;
            font-weight: 600;
            color: #fff;
            background: #012047;
            border: 0;
            border-radius: 8px;
            cursor: pointer;
        }
        .error { color: #d00; font-size: 14px; margin-top: 10px; text-align: center; }
        .back { display: block; margin-top: 16px; text-align: center; font-size: 14px; color: #1a6ed8; text-decoration: none; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Check your email</h1>
        <p>We sent a 6-digit code to your registered email. It expires in 5 minutes.</p>

        @if (!empty($sendFailed))
            <div class="error" style="margin-bottom:12px">We couldn't send the verification code. Please press "Resend code".</div>
        @endif
        @if (session('status'))
            <p style="color:#198754">{{ session('status') }}</p>
        @endif

        <form method="POST" action="{{ route('otp.verify') }}">
            @csrf
            <input type="text" name="code" inputmode="numeric" maxlength="6"
                   autocomplete="one-time-code" placeholder="••••••" required autofocus>

            @error('code')
                <div class="error">{{ $message }}</div>
            @enderror

            <button type="submit">Verify</button>
        </form>

        <form method="POST" action="{{ route('otp.resend') }}">
            @csrf
            <button type="submit" style="background:#fff;color:#1a6ed8;border:1px solid #1a6ed8">Resend code</button>
        </form>

        <a class="back" href="{{ route('login') }}">Back to login</a>
    </div>
</body>
</html>
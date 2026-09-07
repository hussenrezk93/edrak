<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>إعادة تعيين كلمة المرور | إدراك</title>

    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        *,*::before,*::after{margin:0;padding:0;box-sizing:border-box}
        body{background:#F7F9FC;color:#1E293B;line-height:1.6;font-family:'IBM Plex Sans Arabic',system-ui,sans-serif}
        a{text-decoration:none;color:inherit}
        [data-lang="ar"] .en-only{display:none!important}
        [data-lang="en"] .ar-only{display:none!important}

        :root{
            --ink:#0A1628;
            --primary:#1E6FD9;
            --primary-hover:#1559B2;
            --primary-light:#E8F1FD;
            --surface:#F7F9FC;
            --text:#1E293B;
            --text-secondary:#546580;
            --border:#D4DEE8;
            --border-light:#E2EAF2;
            --card-bg:#FFFFFF;
            --radius:12px;
            --radius-lg:20px;
        }

        .auth-page{
            min-height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
            padding:40px 24px;
            position:relative;
        }

        .auth-topbar{
            position:absolute;
            top:0;
            left:0;
            right:0;
            display:flex;
            align-items:center;
            justify-content:space-between;
            padding:24px 40px;
        }

        .auth-brand{
            font-size:22px;
            font-weight:700;
            color:var(--ink);
        }

        .auth-card{
            width:100%;
            max-width:440px;
            background:var(--card-bg);
            border:1px solid var(--border-light);
            border-radius:var(--radius-lg);
            padding:40px;
            box-shadow:0 4px 12px rgba(10,22,40,.06);
        }

        .auth-icon{
            width:64px;
            height:64px;
            border-radius:50%;
            background:var(--primary-light);
            color:var(--primary);
            display:flex;
            align-items:center;
            justify-content:center;
            margin:0 auto 24px;
            font-size:28px;
        }

        .auth-title{
            font-size:24px;
            font-weight:700;
            color:var(--ink);
            text-align:center;
            margin-bottom:8px;
        }

        .auth-subtitle{
            font-size:14px;
            color:var(--text-secondary);
            text-align:center;
            margin-bottom:28px;
            line-height:1.6;
        }

        .form-group{margin-bottom:20px}

        .form-label{
            display:block;
            font-size:13px;
            font-weight:600;
            color:var(--text);
            margin-bottom:8px;
        }

        .form-input{
            width:100%;
            padding:13px 16px;
            font-size:15px;
            font-family:inherit;
            color:var(--text);
            background:var(--surface);
            border:1.5px solid var(--border);
            border-radius:var(--radius);
            outline:none;
            transition:all .25s;
        }

        .form-input:focus{
            border-color:var(--primary);
            box-shadow:0 0 0 3px var(--primary-light);
            background:#fff;
        }

        .btn-submit{
            width:100%;
            padding:14px;
            font-size:16px;
            font-weight:600;
            font-family:inherit;
            color:#fff;
            background:var(--primary);
            border:none;
            border-radius:var(--radius);
            cursor:pointer;
            transition:all .25s;
        }

        .btn-submit:hover{
            background:var(--primary-hover);
        }

        .alert-error{
            background:#FEF2F2;
            color:#DC2626;
            border:1px solid #FECACA;
            padding:12px 14px;
            border-radius:12px;
            font-size:14px;
            margin-bottom:18px;
            text-align:center;
            font-weight:600;
        }

        @media(max-width:480px){
            .auth-card{padding:24px}
            .auth-topbar{padding:16px 24px}
        }
    </style>
</head>

<body data-lang="ar">
    <div class="auth-page">
        <div class="auth-topbar">
            <a href="/" class="auth-brand">
                <span class="ar-only">إدراك</span>
                <span class="en-only">Idraak</span>
            </a>
        </div>

        <div class="auth-card">
            <div class="auth-icon">🔒</div>

            <h1 class="auth-title">
                <span class="ar-only">كلمة مرور جديدة</span>
                <span class="en-only">New password</span>
            </h1>

            <p class="auth-subtitle">
                <span class="ar-only">اختار كلمة مرور جديدة لحسابك.</span>
                <span class="en-only">Choose a new password for your account.</span>
            </p>

            <form method="POST" action="{{ route('password.update') }}">
                @csrf

                @if ($errors->any())
                    <div class="alert-error">
                        {{ $errors->first() }}
                    </div>
                @endif

                <input type="hidden" name="token" value="{{ $token }}">
                <input type="hidden" name="email" value="{{ $email }}">

                <div class="form-group">
                    <label class="form-label">
                        <span class="ar-only">كلمة المرور الجديدة</span>
                        <span class="en-only">New password</span>
                    </label>

                    <input
                        type="password"
                        name="password"
                        class="form-input"
                        placeholder="••••••••"
                        required
                    >
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <span class="ar-only">تأكيد كلمة المرور</span>
                        <span class="en-only">Confirm password</span>
                    </label>

                    <input
                        type="password"
                        name="password_confirmation"
                        class="form-input"
                        placeholder="••••••••"
                        required
                    >
                </div>

                <button type="submit" class="btn-submit">
                    <span class="ar-only">تعيين كلمة المرور</span>
                    <span class="en-only">Reset password</span>
                </button>
            </form>
        </div>
    </div>
</body>
</html>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>البروفايل | إدراك</title>

    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        *,*::before,*::after{margin:0;padding:0;box-sizing:border-box}
        html{scroll-behavior:smooth}
        body{background:var(--surface);color:var(--text);line-height:1.6;font-family:var(--font-ar);transition:background .4s,color .4s}
        a{text-decoration:none;color:inherit}
        [data-lang="ar"] .en-only{display:none!important}
        [data-lang="en"] .ar-only{display:none!important}

        :root{
            --ink:#0A1628;
            --primary:#1E6FD9;
            --primary-hover:#1559B2;
            --primary-light:#E8F1FD;
            --surface:#F7F9FC;
            --surface-alt:#EEF2F9;
            --surface-blue:#E4ECF7;
            --text:#1E293B;
            --text-secondary:#546580;
            --text-muted:#8696AD;
            --border:#D4DEE8;
            --border-light:#E2EAF2;
            --card-bg:#FFFFFF;
            --radius:12px;
            --radius-lg:20px;
            --radius-full:9999px;
            --shadow-sm:0 1px 3px rgba(10,22,40,.05);
            --shadow-md:0 4px 12px rgba(10,22,40,.06),0 1px 3px rgba(10,22,40,.04);
            --shadow-lg:0 12px 32px rgba(10,22,40,.08);
            --font-ar:'IBM Plex Sans Arabic',system-ui,sans-serif;
            --font-en:'Inter',system-ui,sans-serif;
            --nav-bg:rgba(247,249,252,.88);
            --success:#16A34A;
            --success-light:#F0FDF4;
            --warn:#F59E0B;
            --warn-light:#FFFBEB;
            --error:#DC2626;
            --error-light:#FEF2F2;
            --sidebar-w:260px;
        }

        [data-theme="dark"]{
            --ink:#F1F5F9;
            --primary:#60A5FA;
            --primary-hover:#93C5FD;
            --primary-light:rgba(96,165,250,.1);
            --surface:#0B1120;
            --surface-alt:#111827;
            --surface-blue:#0F1A2E;
            --text:#E2E8F0;
            --text-secondary:#94A3B8;
            --text-muted:#64748B;
            --border:#1E293B;
            --border-light:#1E293B;
            --card-bg:#151F32;
            --shadow-sm:0 1px 2px rgba(0,0,0,.2);
            --shadow-md:0 4px 6px rgba(0,0,0,.3);
            --shadow-lg:0 10px 25px rgba(0,0,0,.4);
            --nav-bg:rgba(11,17,32,.92);
            --success:#4ADE80;
            --success-light:rgba(74,222,128,.1);
            --warn:#FBBF24;
            --warn-light:rgba(251,191,36,.1);
            --error:#F87171;
            --error-light:rgba(248,113,113,.1);
        }

        .dash{display:flex;min-height:100vh}
        .sidebar{
            width:var(--sidebar-w);
            position:fixed;
            top:0;
            bottom:0;
            background:var(--card-bg);
            border-inline-end:1px solid var(--border-light);
            display:flex;
            flex-direction:column;
            z-index:50;
            transition:transform .3s;
        }

        .sidebar-header{
            padding:24px 20px;
            display:flex;
            align-items:center;
            justify-content:space-between;
            border-bottom:1px solid var(--border-light);
        }

        .sidebar-brand{font-size:20px;font-weight:700;color:var(--ink)}
        .sidebar-close{display:none;background:none;border:none;cursor:pointer;color:var(--text-muted);padding:4px}
        .sidebar-close svg{width:20px;height:20px}
        .sidebar-nav{flex:1;padding:16px 12px;display:flex;flex-direction:column;gap:4px}

        .sidebar-link{
            display:flex;
            align-items:center;
            gap:12px;
            padding:11px 14px;
            border-radius:var(--radius);
            font-size:14px;
            font-weight:500;
            color:var(--text-secondary);
            transition:all .2s;
            background:transparent;
            border:none;
            width:100%;
            cursor:pointer;
            font-family:inherit;
            text-align:inherit;
        }

        .sidebar-link:hover{background:var(--surface-alt);color:var(--text)}
        .sidebar-link.active{background:var(--primary-light);color:var(--primary);font-weight:600}
        .sidebar-link svg{width:20px;height:20px;flex-shrink:0}
        .sidebar-divider{height:1px;background:var(--border-light);margin:8px 0}
        .sidebar-footer{padding:16px 12px;border-top:1px solid var(--border-light)}
        .sidebar-controls{display:flex;align-items:center;gap:8px;justify-content:center}

        .main{margin-inline-start:var(--sidebar-w);flex:1;min-width:0}

        .topbar{
            position:sticky;
            top:0;
            z-index:40;
            background:var(--surface);
            border-bottom:1px solid var(--border-light);
            padding:16px 32px;
            display:flex;
            align-items:center;
            justify-content:space-between;
        }

        [data-theme="dark"] .topbar{background:rgba(11,17,32,.9)}
        .topbar-title{font-size:20px;font-weight:700;color:var(--ink)}
        .mobile-menu-btn{display:none;background:none;border:none;cursor:pointer;color:var(--text);padding:4px}
        .mobile-menu-btn svg{width:24px;height:24px}
        .content{padding:32px}

        .sidebar-overlay{
            position:fixed;
            inset:0;
            z-index:45;
            background:rgba(0,0,0,.4);
            opacity:0;
            pointer-events:none;
            transition:opacity .3s;
        }

        .sidebar-overlay.open{opacity:1;pointer-events:auto}

        .theme-toggle{
            width:52px;
            height:28px;
            border-radius:14px;
            background:var(--border);
            border:1.5px solid var(--border);
            cursor:pointer;
            position:relative;
            transition:all .35s;
            flex-shrink:0;
        }

        [data-theme="dark"] .theme-toggle{background:#1E3A5F;border-color:#2D4A6F}

        .theme-knob{
            position:absolute;
            top:2px;
            width:22px;
            height:22px;
            border-radius:50%;
            background:#fff;
            box-shadow:0 1px 4px rgba(0,0,0,.18);
            transition:all .35s cubic-bezier(.68,-.15,.265,1.35);
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:11px;
        }

        .theme-knob.is-light{left:3px}
        .theme-knob.is-dark{left:25px;background:#1E3A5F}

        .lang-toggle{
            display:flex;
            background:var(--card-bg);
            border:1px solid var(--border);
            border-radius:var(--radius-full);
            padding:3px;
            cursor:pointer;
            user-select:none;
        }

        .lang-opt{
            font-size:11px;
            font-weight:600;
            padding:5px 12px;
            border-radius:var(--radius-full);
            color:var(--text-muted);
            transition:all .25s;
        }

        .lang-opt.active{
            color:var(--primary);
            background:var(--surface);
            box-shadow:var(--shadow-sm);
        }

        [data-theme="dark"] .lang-opt.active{background:var(--surface-alt)}

        .form-card{
            background:var(--card-bg);
            border:1px solid var(--border-light);
            border-radius:var(--radius-lg);
            padding:32px;
            margin-bottom:24px;
            max-width:560px;
        }

        .form-card-title{
            font-size:16px;
            font-weight:700;
            color:var(--ink);
            margin-bottom:20px;
            padding-bottom:12px;
            border-bottom:1px solid var(--border-light);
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
            padding:12px 16px;
            font-size:14px;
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
            background:var(--card-bg);
        }

        .form-input::placeholder{color:var(--text-muted)}

        .btn{
            display:inline-flex;
            align-items:center;
            gap:8px;
            font-weight:600;
            font-size:14px;
            border-radius:var(--radius);
            padding:10px 20px;
            border:none;
            cursor:pointer;
            transition:all .2s;
            font-family:inherit;
        }

        .btn-primary{background:var(--primary);color:#fff}
        .btn-primary:hover{background:var(--primary-hover)}

        .alert-success{
            background:var(--success-light);
            color:var(--success);
            border:1px solid rgba(22,163,74,.25);
            padding:12px 14px;
            border-radius:12px;
            font-size:14px;
            margin-bottom:18px;
            font-weight:600;
        }

        .alert-error{
            background:var(--error-light);
            color:var(--error);
            border:1px solid rgba(220,38,38,.25);
            padding:12px 14px;
            border-radius:12px;
            font-size:14px;
            margin-bottom:18px;
            font-weight:600;
        }

        @media(max-width:768px){
            .sidebar{transform:translateX(100%)}
            [dir="ltr"] .sidebar{transform:translateX(-100%)}
            .sidebar.open{transform:translateX(0)}
            .sidebar-close{display:block}
            .main{margin-inline-start:0}
            .mobile-menu-btn{display:block}
            .topbar{padding:12px 16px}
            .content{padding:16px}
        }

        @media(max-width:480px){
            .form-card{padding:20px}
        }
    </style>
</head>

<body data-lang="ar" data-theme="light">
    <div class="dash">
        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <a href="/" class="sidebar-brand">
                    <span class="ar-only">إدراك</span>
                    <span class="en-only">Idraak</span>
                </a>

                <button class="sidebar-close" id="sidebarClose">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                        <line x1="18" y1="6" x2="6" y2="18"/>
                        <line x1="6" y1="6" x2="18" y2="18"/>
                    </svg>
                </button>
            </div>

            <nav class="sidebar-nav">
                <a href="/dashboard" class="sidebar-link">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <rect x="3" y="3" width="7" height="7" rx="1"/>
                        <rect x="14" y="3" width="7" height="7" rx="1"/>
                        <rect x="3" y="14" width="7" height="7" rx="1"/>
                        <rect x="14" y="14" width="7" height="7" rx="1"/>
                    </svg>
                    <span class="ar-only">مشترياتي</span>
                    <span class="en-only">My Purchases</span>
                </a>

                <a href="/profile" class="sidebar-link active">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/>
                        <circle cx="12" cy="7" r="4"/>
                    </svg>
                    <span class="ar-only">البروفايل</span>
                    <span class="en-only">Profile</span>
                </a>

                <a href="/payments" class="sidebar-link">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <rect x="1" y="4" width="22" height="16" rx="2"/>
                        <line x1="1" y1="10" x2="23" y2="10"/>
                    </svg>
                    <span class="ar-only">سجل المدفوعات</span>
                    <span class="en-only">Payment History</span>
                </a>

                <div class="sidebar-divider"></div>

                <a href="/lessons" class="sidebar-link">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <circle cx="12" cy="12" r="10"/>
                        <polygon points="10,8 16,12 10,16" fill="currentColor" stroke="none"/>
                    </svg>
                    <span class="ar-only">تصفح الدروس</span>
                    <span class="en-only">Browse Lessons</span>
                </a>

                <a href="/" class="sidebar-link">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round">
                        <path d="M3 10.5L12 3l9 7.5"/>
                        <path d="M5 10v10h14V10"/>
                    </svg>
                    <span class="ar-only">الموقع الرئيسي</span>
                    <span class="en-only">Main Site</span>
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="sidebar-link">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round">
                            <path d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4"/>
                            <polyline points="10,17 15,12 10,7"/>
                            <line x1="15" y1="12" x2="3" y2="12"/>
                        </svg>
                        <span class="ar-only">تسجيل الخروج</span>
                        <span class="en-only">Logout</span>
                    </button>
                </form>
            </nav>

            <div class="sidebar-footer">
                <div class="sidebar-controls">
                    <div class="theme-toggle" id="themeToggle">
                        <div class="theme-knob is-light" id="themeKnob">☀️</div>
                    </div>

                    <div class="lang-toggle" id="langToggle">
                        <span class="lang-opt active" data-l="ar">ع</span>
                        <span class="lang-opt" data-l="en">En</span>
                    </div>
                </div>
            </div>
        </aside>

        <div class="main">
            <div class="topbar">
                <div style="display:flex;align-items:center;gap:12px">
                    <button class="mobile-menu-btn" id="menuBtn">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round">
                            <line x1="3" y1="6" x2="21" y2="6"/>
                            <line x1="3" y1="12" x2="21" y2="12"/>
                            <line x1="3" y1="18" x2="21" y2="18"/>
                        </svg>
                    </button>

                    <div class="topbar-title">
                        <span class="ar-only">البروفايل</span>
                        <span class="en-only">Profile</span>
                    </div>
                </div>
            </div>

            <div class="content">
                <div class="form-card">
                    <div class="form-card-title">
                        <span class="ar-only">المعلومات الشخصية</span>
                        <span class="en-only">Personal Information</span>
                    </div>

                    @if (session('success'))
                        <div class="alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert-error">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('profile.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label class="form-label">
                                <span class="ar-only">الاسم الكامل</span>
                                <span class="en-only">Full name</span>
                            </label>

                            <input
                                class="form-input"
                                type="text"
                                name="name"
                                value="{{ old('name', $user->name) }}"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label class="form-label">
                                <span class="ar-only">البريد الإلكتروني</span>
                                <span class="en-only">Email</span>
                            </label>

                            <input
                                class="form-input"
                                type="email"
                                name="email"
                                value="{{ old('email', $user->email) }}"
                                dir="ltr"
                                required
                            >
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <span class="ar-only">حفظ التغييرات</span>
                            <span class="en-only">Save Changes</span>
                        </button>
                    </form>
                </div>

                <div class="form-card">
                    <div class="form-card-title">
                        <span class="ar-only">تغيير كلمة المرور</span>
                        <span class="en-only">Change Password</span>
                    </div>

                    <form method="POST" action="{{ route('profile.password') }}">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label class="form-label">
                                <span class="ar-only">كلمة المرور الحالية</span>
                                <span class="en-only">Current password</span>
                            </label>

                            <input
                                class="form-input"
                                type="password"
                                name="current_password"
                                placeholder="••••••••"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label class="form-label">
                                <span class="ar-only">كلمة المرور الجديدة</span>
                                <span class="en-only">New password</span>
                            </label>

                            <input
                                class="form-input"
                                type="password"
                                name="password"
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
                                class="form-input"
                                type="password"
                                name="password_confirmation"
                                placeholder="••••••••"
                                required
                            >
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <span class="ar-only">تحديث كلمة المرور</span>
                            <span class="en-only">Update Password</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function(){
            const $ = s => document.querySelector(s);
            const $$ = s => document.querySelectorAll(s);

            let lang = "ar";
            let theme = "light";

            function setTheme(t){
                theme = t;
                document.body.setAttribute("data-theme", t);

                $$(".theme-knob").forEach(k => {
                    k.className = "theme-knob " + (t === "dark" ? "is-dark" : "is-light");
                    k.textContent = t === "dark" ? "🌙" : "☀️";
                });
            }

            if ($("#themeToggle")) {
                $("#themeToggle").addEventListener("click", () => {
                    setTheme(theme === "light" ? "dark" : "light");
                });
            }

            function setLang(l){
                lang = l;
                document.documentElement.lang = l === "ar" ? "ar" : "en";
                document.documentElement.dir = l === "ar" ? "rtl" : "ltr";
                document.body.setAttribute("data-lang", l);
                document.body.style.fontFamily = l === "ar" ? "var(--font-ar)" : "var(--font-en)";

                $$(".lang-opt").forEach(o => {
                    o.classList.toggle("active", o.dataset.l === l);
                });
            }

            if ($("#langToggle")) {
                $("#langToggle").addEventListener("click", () => {
                    setLang(lang === "ar" ? "en" : "ar");
                });
            }

            if ($("#menuBtn")) {
                function openSB(){
                    $("#sidebar").classList.add("open");
                    $("#sidebarOverlay").classList.add("open");
                }

                function closeSB(){
                    $("#sidebar").classList.remove("open");
                    $("#sidebarOverlay").classList.remove("open");
                }

                $("#menuBtn").addEventListener("click", openSB);

                if ($("#sidebarClose")) {
                    $("#sidebarClose").addEventListener("click", closeSB);
                }

                if ($("#sidebarOverlay")) {
                    $("#sidebarOverlay").addEventListener("click", closeSB);
                }
            }
        })();
    </script>
</body>
</html>
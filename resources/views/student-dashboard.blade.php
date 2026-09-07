<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>مشترياتي | إدراك</title>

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
            --surface-alt:#EEF2F9;
            --text:#1E293B;
            --text-secondary:#546580;
            --text-muted:#8696AD;
            --border:#D4DEE8;
            --border-light:#E2EAF2;
            --card-bg:#FFFFFF;
            --radius:12px;
            --radius-lg:20px;
            --shadow-md:0 4px 12px rgba(10,22,40,.06),0 1px 3px rgba(10,22,40,.04);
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
            --text:#E2E8F0;
            --text-secondary:#94A3B8;
            --text-muted:#64748B;
            --border:#1E293B;
            --border-light:#1E293B;
            --card-bg:#151F32;
            --shadow-md:0 4px 6px rgba(0,0,0,.3);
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

        .topbar-title{font-size:20px;font-weight:700;color:var(--ink)}
        .topbar-user{font-size:14px;color:var(--text-secondary)}
        .mobile-menu-btn{display:none;background:none;border:none;cursor:pointer;color:var(--text);padding:4px}
        .mobile-menu-btn svg{width:24px;height:24px}
        .content{padding:32px}
        .sidebar-overlay{position:fixed;inset:0;z-index:45;background:rgba(0,0,0,.4);opacity:0;pointer-events:none;transition:opacity .3s}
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
            border-radius:999px;
            padding:3px;
            cursor:pointer;
            user-select:none;
        }

        .lang-opt{
            font-size:11px;
            font-weight:600;
            padding:5px 12px;
            border-radius:999px;
            color:var(--text-muted);
            transition:all .25s;
        }

        .lang-opt.active{color:var(--primary);background:var(--surface);box-shadow:0 1px 3px rgba(10,22,40,.05)}

        .welcome-card{
            background:linear-gradient(135deg,var(--primary),#0A1628);
            color:white;
            border-radius:var(--radius-lg);
            padding:28px;
            margin-bottom:24px;
            box-shadow:var(--shadow-md);
        }

        .welcome-title{font-size:24px;font-weight:800;margin-bottom:6px}
        .welcome-subtitle{font-size:14px;opacity:.86}

        .stats-grid{
            display:grid;
            grid-template-columns:repeat(3,minmax(0,1fr));
            gap:16px;
            margin-bottom:24px;
        }

        .stat-card{
            background:var(--card-bg);
            border:1px solid var(--border-light);
            border-radius:var(--radius-lg);
            padding:20px;
            box-shadow:var(--shadow-md);
        }

        .stat-label{font-size:13px;color:var(--text-secondary);margin-bottom:8px}
        .stat-value{font-size:28px;font-weight:800;color:var(--ink)}

        .section-head{
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:16px;
            margin-bottom:16px;
        }

        .section-title{font-size:18px;font-weight:800;color:var(--ink)}
        .section-link{font-size:14px;font-weight:700;color:var(--primary)}

        .purchase-grid{
            display:grid;
            grid-template-columns:repeat(auto-fill,minmax(290px,1fr));
            gap:18px;
        }

        .purchase-card{
            background:var(--card-bg);
            border:1px solid var(--border-light);
            border-radius:var(--radius-lg);
            overflow:hidden;
            box-shadow:var(--shadow-md);
        }

        .purchase-cover{
            height:140px;
            background:
                radial-gradient(circle at 25% 20%,rgba(30,111,217,.35),transparent 30%),
                linear-gradient(135deg,#0A1628,#1E6FD9);
            display:flex;
            align-items:center;
            justify-content:center;
            color:white;
            font-size:38px;
        }

        .purchase-body{padding:18px}
        .purchase-meta{
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:10px;
            margin-bottom:10px;
        }

        .badge{
            display:inline-flex;
            align-items:center;
            padding:5px 10px;
            border-radius:999px;
            font-size:12px;
            font-weight:700;
        }

        .badge-lesson{background:var(--primary-light);color:var(--primary)}
        .badge-course{background:var(--warn-light);color:var(--warn)}
        .badge-active{background:var(--success-light);color:var(--success)}
        .badge-expired{background:var(--error-light);color:var(--error)}

        .purchase-title{
            font-size:17px;
            font-weight:800;
            color:var(--ink);
            margin-bottom:8px;
            line-height:1.45;
        }

        .purchase-desc{
            font-size:13px;
            color:var(--text-secondary);
            margin-bottom:14px;
            min-height:38px;
        }

        .purchase-info{
            display:grid;
            gap:8px;
            margin-bottom:16px;
            font-size:13px;
            color:var(--text-secondary);
        }

        .purchase-info-row{
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:12px;
            border-top:1px solid var(--border-light);
            padding-top:8px;
        }

        .purchase-info-row strong{color:var(--text);font-weight:700}

        .btn-primary{
            width:100%;
            display:flex;
            align-items:center;
            justify-content:center;
            gap:8px;
            background:var(--primary);
            color:#fff;
            border:none;
            border-radius:var(--radius);
            padding:12px 16px;
            font-size:14px;
            font-weight:800;
            cursor:pointer;
            font-family:inherit;
            transition:.2s;
        }

        .btn-primary:hover{background:var(--primary-hover)}
        .btn-muted{background:var(--surface-alt);color:var(--text-muted);cursor:not-allowed}

        .empty-state{
            background:var(--card-bg);
            border:1px dashed var(--border);
            border-radius:var(--radius-lg);
            padding:36px 24px;
            text-align:center;
            color:var(--text-secondary);
        }

        .empty-icon{font-size:42px;margin-bottom:12px}
        .empty-title{font-size:18px;font-weight:800;color:var(--ink);margin-bottom:6px}
        .empty-text{font-size:14px;margin-bottom:18px}

        @media(max-width:900px){
            .stats-grid{grid-template-columns:1fr}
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
            .topbar-user{display:none}
            .purchase-grid{grid-template-columns:1fr}
        }
    </style>
</head>

<body data-lang="ar" data-theme="light">
@php
    $user = $user ?? auth()->user();
    $purchases = $purchases ?? collect();

    $totalPurchases = $totalPurchases ?? $purchases->count();
    $lessonsCount = $lessonsCount ?? $purchases->whereNotNull('lesson_id')->count();
    $coursesCount = $coursesCount ?? $purchases->whereNotNull('course_id')->count();
@endphp

<div class="dash">
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <a href="/" class="sidebar-brand">
                <span class="ar-only">إدراك</span>
                <span class="en-only">Idraak</span>
            </a>

            <button class="sidebar-close" id="sidebarClose" type="button">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <line x1="18" y1="6" x2="6" y2="18"/>
                    <line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>
        </div>

        <nav class="sidebar-nav">
            <a href="/dashboard" class="sidebar-link active">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <rect x="3" y="3" width="7" height="7" rx="1"/>
                    <rect x="14" y="3" width="7" height="7" rx="1"/>
                    <rect x="3" y="14" width="7" height="7" rx="1"/>
                    <rect x="14" y="14" width="7" height="7" rx="1"/>
                </svg>
                <span class="ar-only">مشترياتي</span>
                <span class="en-only">My Purchases</span>
            </a>

            <a href="/profile" class="sidebar-link">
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

            <a href="/courses" class="sidebar-link">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path d="M4 19.5A2.5 2.5 0 016.5 17H20"/>
                    <path d="M4 4.5A2.5 2.5 0 016.5 2H20v20H6.5A2.5 2.5 0 014 19.5z"/>
                </svg>
                <span class="ar-only">تصفح الكورسات</span>
                <span class="en-only">Browse Courses</span>
            </a>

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

    <main class="main">
        <div class="topbar">
            <div style="display:flex;align-items:center;gap:12px">
                <button class="mobile-menu-btn" id="menuBtn" type="button">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round">
                        <line x1="3" y1="6" x2="21" y2="6"/>
                        <line x1="3" y1="12" x2="21" y2="12"/>
                        <line x1="3" y1="18" x2="21" y2="18"/>
                    </svg>
                </button>

                <div class="topbar-title">
                    <span class="ar-only">مشترياتي</span>
                    <span class="en-only">My Purchases</span>
                </div>
            </div>

            <div class="topbar-user">
                <span class="ar-only">مرحبًا، {{ $user?->name }}</span>
                <span class="en-only">Welcome, {{ $user?->name }}</span>
            </div>
        </div>

        <div class="content">
            <section class="welcome-card">
                <div class="welcome-title">
                    <span class="ar-only">أهلًا {{ $user?->name }} 👋</span>
                    <span class="en-only">Hi {{ $user?->name }} 👋</span>
                </div>
                <div class="welcome-subtitle">
                    <span class="ar-only">هنا هتلاقي كل الكورسات والدروس اللي اشتريتها والمفعّلة على حسابك.</span>
                    <span class="en-only">Here are all courses and lessons available on your account.</span>
                </div>
            </section>

            <section class="stats-grid">
                <div class="stat-card">
                    <div class="stat-label">
                        <span class="ar-only">إجمالي المشتريات</span>
                        <span class="en-only">Total purchases</span>
                    </div>
                    <div class="stat-value">{{ $totalPurchases }}</div>
                </div>

                <div class="stat-card">
                    <div class="stat-label">
                        <span class="ar-only">الدروس المشتراة</span>
                        <span class="en-only">Purchased lessons</span>
                    </div>
                    <div class="stat-value">{{ $lessonsCount }}</div>
                </div>

                <div class="stat-card">
                    <div class="stat-label">
                        <span class="ar-only">الكورسات المشتراة</span>
                        <span class="en-only">Purchased courses</span>
                    </div>
                    <div class="stat-value">{{ $coursesCount }}</div>
                </div>
            </section>

            <section>
                <div class="section-head">
                    <h2 class="section-title">
                        <span class="ar-only">المحتوى المتاح لك</span>
                        <span class="en-only">Available content</span>
                    </h2>

                    <a href="/lessons" class="section-link">
                        <span class="ar-only">تصفح دروس أخرى</span>
                        <span class="en-only">Browse more</span>
                    </a>
                </div>

                @if ($purchases->isEmpty())
                    <div class="empty-state">
                        <div class="empty-icon">📚</div>
                        <div class="empty-title">
                            <span class="ar-only">لسه مفيش مشتريات على حسابك</span>
                            <span class="en-only">No purchases yet</span>
                        </div>
                        <div class="empty-text">
                            <span class="ar-only">ابدأ بتصفح الدروس والكورسات المتاحة واشترِ أول درس.</span>
                            <span class="en-only">Browse available lessons and courses to start learning.</span>
                        </div>
                        <a href="/lessons" class="btn-primary" style="max-width:220px;margin:0 auto">
                            <span class="ar-only">تصفح الدروس</span>
                            <span class="en-only">Browse Lessons</span>
                        </a>
                    </div>
                @else
                    <div class="purchase-grid">
                        @foreach ($purchases as $purchase)
                            @php
                                $lesson = $purchase->lesson;
                                $course = $purchase->course;
                                $item = $lesson ?: $course;
                                $isLesson = !is_null($lesson);
                                $isCourse = !is_null($course);
                                $isActive = method_exists($purchase, 'isActive') ? $purchase->isActive() : ($purchase->status === 'confirmed');

                                $title = $item?->title_ar ?? $item?->title_en ?? 'محتوى غير متاح';
                                $desc = $item?->description_ar ?? $item?->description_en ?? 'لا يوجد وصف متاح.';
                                $teacherName = $item?->teacher?->name ?? 'غير محدد';
                                $categoryName = $item?->category?->name_ar ?? $item?->category?->name_en ?? 'عام';
                                $url = $isLesson && $lesson ? route('lessons.show', $lesson) : ($isCourse && $course ? route('courses.show', $course) : '#');
                            @endphp

                            <article class="purchase-card">
                                <div class="purchase-cover">
                                    {{ $isLesson ? '▶️' : '🎓' }}
                                </div>

                                <div class="purchase-body">
                                    <div class="purchase-meta">
                                        <span class="badge {{ $isLesson ? 'badge-lesson' : 'badge-course' }}">
                                            {{ $isLesson ? 'درس' : 'كورس' }}
                                        </span>

                                        <span class="badge {{ $isActive ? 'badge-active' : 'badge-expired' }}">
                                            {{ $isActive ? 'نشط' : 'منتهي' }}
                                        </span>
                                    </div>

                                    <h3 class="purchase-title">{{ $title }}</h3>

                                    <p class="purchase-desc">
                                        {{ \Illuminate\Support\Str::limit($desc, 95) }}
                                    </p>

                                    <div class="purchase-info">
                                        <div class="purchase-info-row">
                                            <span>المدرس</span>
                                            <strong>{{ $teacherName }}</strong>
                                        </div>

                                        <div class="purchase-info-row">
                                            <span>التصنيف</span>
                                            <strong>{{ $categoryName }}</strong>
                                        </div>

                                        <div class="purchase-info-row">
                                            <span>تاريخ الشراء</span>
                                            <strong>{{ $purchase->created_at?->format('Y-m-d') }}</strong>
                                        </div>

                                        <div class="purchase-info-row">
                                            <span>انتهاء الوصول</span>
                                            <strong>
                                                {{ $purchase->access_expires_at ? $purchase->access_expires_at->format('Y-m-d') : 'مدى الحياة' }}
                                            </strong>
                                        </div>
                                    </div>

                                    @if ($isActive && $item)
                                        <a href="{{ $url }}" class="btn-primary">
                                            <span class="ar-only">{{ $isLesson ? 'مشاهدة الدرس' : 'فتح الكورس' }}</span>
                                            <span class="en-only">{{ $isLesson ? 'Watch Lesson' : 'Open Course' }}</span>
                                        </a>
                                    @else
                                        <button class="btn-primary btn-muted" type="button" disabled>
                                            <span class="ar-only">الوصول غير متاح</span>
                                            <span class="en-only">Access unavailable</span>
                                        </button>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>
    </main>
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
            document.body.style.fontFamily = l === "ar"
                ? "'IBM Plex Sans Arabic',system-ui,sans-serif"
                : "'Inter',system-ui,sans-serif";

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

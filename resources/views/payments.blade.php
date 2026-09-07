<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>سجل المدفوعات | إدراك</title>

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
            --success:#4ADE80;
            --success-light:rgba(74,222,128,.1);
            --warn:#FBBF24;
            --warn-light:rgba(251,191,36,.1);
            --error:#F87171;
            --error-light:rgba(248,113,113,.1);
        }

        .dash{display:flex;min-height:100vh}
        .sidebar{width:var(--sidebar-w);position:fixed;top:0;bottom:0;background:var(--card-bg);border-inline-end:1px solid var(--border-light);display:flex;flex-direction:column;z-index:50;transition:transform .3s}
        .sidebar-header{padding:24px 20px;display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid var(--border-light)}
        .sidebar-brand{font-size:20px;font-weight:700;color:var(--ink)}
        .sidebar-close{display:none;background:none;border:none;cursor:pointer;color:var(--text-muted);padding:4px}
        .sidebar-close svg{width:20px;height:20px}
        .sidebar-nav{flex:1;padding:16px 12px;display:flex;flex-direction:column;gap:4px}
        .sidebar-link{display:flex;align-items:center;gap:12px;padding:11px 14px;border-radius:var(--radius);font-size:14px;font-weight:500;color:var(--text-secondary);transition:all .2s;background:transparent;border:none;width:100%;cursor:pointer;font-family:inherit;text-align:inherit}
        .sidebar-link:hover{background:var(--surface-alt);color:var(--text)}
        .sidebar-link.active{background:var(--primary-light);color:var(--primary);font-weight:600}
        .sidebar-link svg{width:20px;height:20px;flex-shrink:0}
        .sidebar-divider{height:1px;background:var(--border-light);margin:8px 0}
        .sidebar-footer{padding:16px 12px;border-top:1px solid var(--border-light)}
        .sidebar-controls{display:flex;align-items:center;gap:8px;justify-content:center}

        .main{margin-inline-start:var(--sidebar-w);flex:1;min-width:0}
        .topbar{position:sticky;top:0;z-index:40;background:var(--surface);border-bottom:1px solid var(--border-light);padding:16px 32px;display:flex;align-items:center;justify-content:space-between}
        [data-theme="dark"] .topbar{background:rgba(11,17,32,.9)}
        .topbar-title{font-size:20px;font-weight:700;color:var(--ink)}
        .mobile-menu-btn{display:none;background:none;border:none;cursor:pointer;color:var(--text);padding:4px}
        .mobile-menu-btn svg{width:24px;height:24px}
        .content{padding:32px}

        .sidebar-overlay{position:fixed;inset:0;z-index:45;background:rgba(0,0,0,.4);opacity:0;pointer-events:none;transition:opacity .3s}
        .sidebar-overlay.open{opacity:1;pointer-events:auto}

        .theme-toggle{width:52px;height:28px;border-radius:14px;background:var(--border);border:1.5px solid var(--border);cursor:pointer;position:relative;transition:all .35s;flex-shrink:0}
        [data-theme="dark"] .theme-toggle{background:#1E3A5F;border-color:#2D4A6F}
        .theme-knob{position:absolute;top:2px;width:22px;height:22px;border-radius:50%;background:#fff;box-shadow:0 1px 4px rgba(0,0,0,.18);transition:all .35s cubic-bezier(.68,-.15,.265,1.35);display:flex;align-items:center;justify-content:center;font-size:11px}
        .theme-knob.is-light{left:3px}
        .theme-knob.is-dark{left:25px;background:#1E3A5F}
        .lang-toggle{display:flex;background:var(--card-bg);border:1px solid var(--border);border-radius:var(--radius-full);padding:3px;cursor:pointer;user-select:none}
        .lang-opt{font-size:11px;font-weight:600;padding:5px 12px;border-radius:var(--radius-full);color:var(--text-muted);transition:all .25s}
        .lang-opt.active{color:var(--primary);background:var(--surface);box-shadow:var(--shadow-sm)}
        [data-theme="dark"] .lang-opt.active{background:var(--surface-alt)}

        .stats-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px;margin-bottom:24px}
        .stat-card{background:var(--card-bg);border:1px solid var(--border-light);border-radius:var(--radius-lg);padding:20px;box-shadow:var(--shadow-sm)}
        .stat-label{font-size:13px;color:var(--text-muted);margin-bottom:8px}
        .stat-value{font-size:24px;font-weight:700;color:var(--ink)}

        .table-wrap{background:var(--card-bg);border:1px solid var(--border-light);border-radius:var(--radius-lg);overflow-x:auto;box-shadow:var(--shadow-sm)}
        table{width:100%;border-collapse:collapse;min-width:760px}
        th{text-align:start;padding:14px 20px;font-size:12px;font-weight:600;color:var(--text-muted);background:var(--surface-alt);border-bottom:1px solid var(--border-light);text-transform:uppercase;letter-spacing:.04em}
        td{padding:14px 20px;font-size:14px;border-bottom:1px solid var(--border-light);color:var(--text-secondary);vertical-align:middle}
        tr:last-child td{border-bottom:none}
        tr:hover td{background:var(--surface-alt)}
        .td-title{font-weight:600;color:var(--ink)}
        .td-sub{display:block;font-size:12px;color:var(--text-muted);margin-top:2px}
        .badge{display:inline-flex;padding:4px 10px;border-radius:var(--radius-full);font-size:11px;font-weight:700;white-space:nowrap}
        .badge-green{background:var(--success-light);color:var(--success)}
        .badge-yellow{background:var(--warn-light);color:var(--warn)}
        .badge-red{background:var(--error-light);color:var(--error)}
        .badge-gray{background:var(--surface-alt);color:var(--text-muted)}
        .empty-state{background:var(--card-bg);border:1px dashed var(--border);border-radius:var(--radius-lg);padding:40px 24px;text-align:center;color:var(--text-secondary)}
        .empty-state h3{color:var(--ink);font-size:18px;margin-bottom:8px}
        .empty-state p{font-size:14px;margin-bottom:20px}
        .btn{display:inline-flex;align-items:center;gap:8px;font-weight:600;font-size:14px;border-radius:var(--radius);padding:10px 18px;border:none;cursor:pointer;transition:all .2s;font-family:inherit;text-decoration:none}
        .btn-primary{background:var(--primary);color:#fff}
        .btn-primary:hover{background:var(--primary-hover)}

        @media(max-width:900px){.stats-grid{grid-template-columns:1fr}}
        @media(max-width:768px){.sidebar{transform:translateX(100%)}[dir="ltr"] .sidebar{transform:translateX(-100%)}.sidebar.open{transform:translateX(0)}.sidebar-close{display:block}.main{margin-inline-start:0}.mobile-menu-btn{display:block}.topbar{padding:12px 16px}.content{padding:16px}}
    </style>
</head>

<body data-lang="ar" data-theme="light">
    <div class="dash">
        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <a href="{{ route('home') }}" class="sidebar-brand">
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
                <a href="{{ route('dashboard') }}" class="sidebar-link">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                    <span class="ar-only">مشترياتي</span><span class="en-only">My Purchases</span>
                </a>

                <a href="{{ route('profile.show') }}" class="sidebar-link">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    <span class="ar-only">البروفايل</span><span class="en-only">Profile</span>
                </a>

                <a href="{{ route('payments') }}" class="sidebar-link active">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
                    <span class="ar-only">سجل المدفوعات</span><span class="en-only">Payment History</span>
                </a>

                <div class="sidebar-divider"></div>

                <a href="{{ route('lessons.index') }}" class="sidebar-link">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><polygon points="10,8 16,12 10,16" fill="currentColor" stroke="none"/></svg>
                    <span class="ar-only">تصفح الدروس</span><span class="en-only">Browse Lessons</span>
                </a>

                <a href="{{ route('home') }}" class="sidebar-link">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><path d="M3 10.5L12 3l9 7.5"/><path d="M5 10v10h14V10"/></svg>
                    <span class="ar-only">الموقع الرئيسي</span><span class="en-only">Main Site</span>
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="sidebar-link">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><path d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4"/><polyline points="10,17 15,12 10,7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
                        <span class="ar-only">تسجيل الخروج</span><span class="en-only">Logout</span>
                    </button>
                </form>
            </nav>

            <div class="sidebar-footer">
                <div class="sidebar-controls">
                    <div class="theme-toggle" id="themeToggle"><div class="theme-knob is-light" id="themeKnob">☀️</div></div>
                    <div class="lang-toggle" id="langToggle"><span class="lang-opt active" data-l="ar">ع</span><span class="lang-opt" data-l="en">En</span></div>
                </div>
            </div>
        </aside>

        <div class="main">
            <div class="topbar">
                <div style="display:flex;align-items:center;gap:12px">
                    <button class="mobile-menu-btn" id="menuBtn" type="button">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
                    </button>
                    <div class="topbar-title"><span class="ar-only">سجل المدفوعات</span><span class="en-only">Payment History</span></div>
                </div>
            </div>

            <div class="content">
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-label"><span class="ar-only">إجمالي المدفوع</span><span class="en-only">Total paid</span></div>
                        <div class="stat-value">{{ number_format((float) $totalPaid, 2) }} <span style="font-size:14px">EGP</span></div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-label"><span class="ar-only">عدد العمليات</span><span class="en-only">Transactions</span></div>
                        <div class="stat-value">{{ $payments->count() }}</div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-label"><span class="ar-only">المستخدم</span><span class="en-only">User</span></div>
                        <div class="stat-value" style="font-size:18px">{{ $user->name }}</div>
                    </div>
                </div>


                @if(($pendingCount ?? $payments->where('status', 'pending')->count()) > 0)
                    <div style="background:var(--warn-light);border:1px solid rgba(245,158,11,.35);color:var(--warn);padding:16px 18px;border-radius:var(--radius-lg);margin-bottom:18px;font-weight:600;line-height:1.8">
                        <span class="ar-only">
                            لديك طلب دفع قيد المراجعة. برجاء إرسال صورة إثبات التحويل على واتساب، وسيتم فتح المحتوى بعد موافقة الإدارة.
                        </span>
                        <span class="en-only">
                            You have a payment request under review. Please send the transfer proof on WhatsApp. Access will be unlocked after admin approval.
                        </span>
                    </div>
                @endif

                @if ($payments->count())
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th><span class="ar-only">المحتوى</span><span class="en-only">Content</span></th>
                                    <th><span class="ar-only">المبلغ</span><span class="en-only">Amount</span></th>
                                    <th><span class="ar-only">الطريقة</span><span class="en-only">Method</span></th>
                                    <th><span class="ar-only">المرجع</span><span class="en-only">Reference</span></th>
                                    <th><span class="ar-only">التاريخ</span><span class="en-only">Date</span></th>
                                    <th><span class="ar-only">الحالة</span><span class="en-only">Status</span></th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($payments as $payment)
                                    @php
                                        $item = $payment->lesson ?: $payment->course;
                                        $itemTypeAr = $payment->lesson ? 'درس' : ($payment->course ? 'كورس' : 'محتوى');
                                        $itemTypeEn = $payment->lesson ? 'Lesson' : ($payment->course ? 'Course' : 'Content');

                                        $statusClass = match ($payment->status) {
                                            'confirmed' => 'badge-green',
                                            'pending' => 'badge-yellow',
                                            'failed', 'refunded' => 'badge-red',
                                            default => 'badge-gray',
                                        };

                                        $statusAr = match ($payment->status) {
                                            'confirmed' => 'مؤكد',
                                            'pending' => 'قيد المراجعة',
                                            'failed' => 'مرفوض',
                                            'refunded' => 'تم الاسترداد',
                                            default => $payment->status,
                                        };

                                        $statusEn = match ($payment->status) {
                                            'confirmed' => 'Confirmed',
                                            'pending' => 'Pending',
                                            'failed' => 'Failed',
                                            'refunded' => 'Refunded',
                                            default => $payment->status,
                                        };
                                    @endphp

                                    <tr>
                                        <td class="td-title">
                                            {{ $item ? $item->title() : 'محتوى محذوف' }}
                                            <span class="td-sub">
                                                <span class="ar-only">{{ $itemTypeAr }}</span>
                                                <span class="en-only">{{ $itemTypeEn }}</span>
                                            </span>
                                        </td>

                                        <td>{{ number_format((float) $payment->amount, 2) }} EGP</td>

                                        <td>{{ $payment->payment_method ?: '—' }}</td>

                                        <td dir="ltr">{{ $payment->payment_reference ?: '—' }}</td>

                                        <td>{{ $payment->created_at ? $payment->created_at->format('d/m/Y') : '—' }}</td>

                                        <td>
                                            <span class="badge {{ $statusClass }}">
                                                <span class="ar-only">{{ $statusAr }}</span>
                                                <span class="en-only">{{ $statusEn }}</span>
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="empty-state">
                        <h3><span class="ar-only">لا توجد مدفوعات حتى الآن</span><span class="en-only">No payments yet</span></h3>
                        <p><span class="ar-only">لما تشتري درس أو كورس، العملية هتظهر هنا.</span><span class="en-only">When you buy a lesson or course, it will appear here.</span></p>
                        <a href="{{ route('lessons.index') }}" class="btn btn-primary">
                            <span class="ar-only">تصفح الدروس</span>
                            <span class="en-only">Browse Lessons</span>
                        </a>
                    </div>
                @endif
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
                $("#themeToggle").addEventListener("click", () => setTheme(theme === "light" ? "dark" : "light"));
            }

            function setLang(l){
                lang = l;
                document.documentElement.lang = l === "ar" ? "ar" : "en";
                document.documentElement.dir = l === "ar" ? "rtl" : "ltr";
                document.body.setAttribute("data-lang", l);
                document.body.style.fontFamily = l === "ar" ? "var(--font-ar)" : "var(--font-en)";
                $$(".lang-opt").forEach(o => o.classList.toggle("active", o.dataset.l === l));
            }

            if ($("#langToggle")) {
                $("#langToggle").addEventListener("click", () => setLang(lang === "ar" ? "en" : "ar"));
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
                if ($("#sidebarClose")) $("#sidebarClose").addEventListener("click", closeSB);
                if ($("#sidebarOverlay")) $("#sidebarOverlay").addEventListener("click", closeSB);
            }
        })();
    </script>
</body>
</html>

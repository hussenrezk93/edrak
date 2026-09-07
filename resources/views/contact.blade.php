@php
    $settings = \App\Models\Setting::allAsArray();

    $platformNameAr = $settings['platform_name_ar'] ?? 'إدراك';
    $platformNameEn = $settings['platform_name_en'] ?? 'Idraak';
    $supportEmail = $settings['support_email'] ?? '';
    $supportPhone = $settings['support_phone'] ?? '';
    $whatsappNumber = $settings['whatsapp_number'] ?? '';
    $whatsappUrl = \App\Models\Setting::whatsappUrl('مرحبًا، أحتاج مساعدة من منصة ' . $platformNameAr);
@endphp

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>تواصل معنا | {{ $platformNameAr }}</title>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        *,*::before,*::after{margin:0;padding:0;box-sizing:border-box}
        html{scroll-behavior:smooth}
        body{background:var(--surface);color:var(--text);line-height:1.6;font-family:var(--font-ar);transition:background .4s,color .4s}
        a{text-decoration:none;color:inherit}
        [data-lang="ar"] .en-only{display:none!important}
        [data-lang="en"] .ar-only{display:none!important}

        :root{
            --ink:#0A1628;--primary:#1E6FD9;--primary-hover:#1559B2;--primary-light:#E8F1FD;
            --surface:#F7F9FC;--surface-alt:#EEF2F9;--text:#1E293B;--text-secondary:#546580;
            --text-muted:#8696AD;--border:#D4DEE8;--border-light:#E2EAF2;--card-bg:#FFFFFF;
            --radius:12px;--radius-lg:20px;--radius-full:9999px;--shadow-sm:0 1px 3px rgba(10,22,40,.05);
            --font-ar:'IBM Plex Sans Arabic',system-ui,sans-serif;--font-en:'Inter',system-ui,sans-serif;
            --nav-bg:rgba(247,249,252,.88);--success:#16A34A;--success-light:#F0FDF4
        }
        [data-theme="dark"]{
            --ink:#F1F5F9;--primary:#60A5FA;--primary-hover:#93C5FD;--primary-light:rgba(96,165,250,.1);
            --surface:#0B1120;--surface-alt:#111827;--text:#E2E8F0;--text-secondary:#94A3B8;
            --text-muted:#64748B;--border:#1E293B;--border-light:#1E293B;--card-bg:#151F32;
            --nav-bg:rgba(11,17,32,.92);--success:#4ADE80;--success-light:rgba(74,222,128,.1)
        }

        .container{max-width:1200px;margin:0 auto;padding:0 24px}
        .nav{position:sticky;top:0;z-index:100;padding:14px 0;background:var(--nav-bg);backdrop-filter:blur(12px);border-bottom:1px solid var(--border-light)}
        .nav-inner{display:flex;align-items:center;justify-content:space-between;max-width:1200px;margin:0 auto;padding:0 24px}
        .nav-brand{font-size:22px;font-weight:700;color:var(--ink)}
        .nav-actions{display:flex;align-items:center;gap:10px}

        .theme-toggle{width:52px;height:28px;border-radius:14px;background:var(--border);border:1.5px solid var(--border);cursor:pointer;position:relative;transition:all .35s;flex-shrink:0}
        [data-theme="dark"] .theme-toggle{background:#1E3A5F;border-color:#2D4A6F}
        .theme-knob{position:absolute;top:2px;width:22px;height:22px;border-radius:50%;background:#fff;box-shadow:0 1px 4px rgba(0,0,0,.18);transition:all .35s cubic-bezier(.68,-.15,.265,1.35);display:flex;align-items:center;justify-content:center;font-size:11px}
        .theme-knob.is-light{left:3px}
        .theme-knob.is-dark{left:25px;background:#1E3A5F}

        .lang-toggle{display:flex;background:var(--card-bg);border:1px solid var(--border);border-radius:var(--radius-full);padding:3px;cursor:pointer;user-select:none}
        .lang-opt{font-size:11px;font-weight:600;padding:5px 12px;border-radius:var(--radius-full);color:var(--text-muted);transition:all .25s}
        .lang-opt.active{color:var(--primary);background:var(--surface);box-shadow:var(--shadow-sm)}
        [data-theme="dark"] .lang-opt.active{background:var(--surface-alt)}

        .btn-nav{display:inline-flex;align-items:center;gap:6px;font-weight:600;font-size:13px;border-radius:var(--radius);padding:8px 18px;border:none;cursor:pointer;font-family:inherit;background:var(--primary);color:#fff;transition:all .2s}
        .btn-nav:hover{background:var(--primary-hover)}

        .page-content{max-width:760px;margin:0 auto;padding:60px 24px}
        .page-title{font-size:30px;font-weight:800;color:var(--ink);margin-bottom:8px;text-align:center}
        .page-subtitle{font-size:15px;color:var(--text-secondary);text-align:center;margin-bottom:32px;line-height:1.8}

        .contact-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px;margin-bottom:20px}
        .info-card{background:var(--card-bg);border:1px solid var(--border-light);border-radius:var(--radius-lg);padding:18px;text-align:center}
        .info-label{font-size:12px;color:var(--text-muted);margin-bottom:8px}
        .info-value{font-weight:700;color:var(--text);word-break:break-word}

        .form-card{background:var(--card-bg);border:1px solid var(--border-light);border-radius:var(--radius-lg);padding:32px}
        .form-group{margin-bottom:20px}
        .form-label{display:block;font-size:13px;font-weight:600;color:var(--text);margin-bottom:8px}
        .form-input,.form-textarea{width:100%;padding:12px 16px;font-size:14px;font-family:inherit;color:var(--text);background:var(--surface);border:1.5px solid var(--border);border-radius:var(--radius);outline:none;transition:all .25s}
        .form-input:focus,.form-textarea:focus{border-color:var(--primary);box-shadow:0 0 0 3px var(--primary-light);background:var(--card-bg)}
        .form-input::placeholder,.form-textarea::placeholder{color:var(--text-muted)}
        .form-textarea{resize:vertical;min-height:120px;line-height:1.6}

        .btn-submit{width:100%;padding:14px;font-size:16px;font-weight:600;font-family:inherit;color:#fff;background:var(--primary);border:none;border-radius:var(--radius);cursor:pointer;transition:all .25s}
        .btn-submit:hover{background:var(--primary-hover)}
        .wa-link{display:flex;align-items:center;justify-content:center;gap:10px;margin-top:16px;padding:16px;background:var(--success-light);border-radius:var(--radius);font-size:15px;font-weight:600;color:var(--success);transition:all .2s}
        .wa-link:hover{opacity:.85}
        .footer{padding:32px 0;border-top:1px solid var(--border-light);text-align:center;font-size:13px;color:var(--text-muted)}

        @media(max-width:760px){
            .contact-grid{grid-template-columns:1fr}
            .page-content{padding:36px 18px}
            .nav-inner{padding:0 16px}
        }
    </style>
</head>

<body data-lang="ar" data-theme="light">

<nav class="nav">
    <div class="nav-inner">
        <a href="{{ route('home') }}" class="nav-brand">
            <span class="ar-only">{{ $platformNameAr }}</span>
            <span class="en-only">{{ $platformNameEn }}</span>
        </a>

        <div class="nav-actions">
            <div class="theme-toggle" id="themeToggle">
                <div class="theme-knob is-light" id="themeKnob">☀️</div>
            </div>

            <div class="lang-toggle" id="langToggle">
                <span class="lang-opt active" data-l="ar">ع</span>
                <span class="lang-opt" data-l="en">En</span>
            </div>

            <a href="{{ route('register') }}" class="btn-nav">
                <span class="ar-only">حساب جديد</span>
                <span class="en-only">Sign up</span>
            </a>
        </div>
    </div>
</nav>

<div class="page-content">
    <h1 class="page-title">
        <span class="ar-only">تواصل معنا</span>
        <span class="en-only">Contact Us</span>
    </h1>

    <p class="page-subtitle">
        <span class="ar-only">عندك سؤال أو مشكلة؟ ابعتلنا رسالة أو كلمنا على واتساب.</span>
        <span class="en-only">Have a question or issue? Send us a message or reach out on WhatsApp.</span>
    </p>

    <div class="contact-grid">
        <div class="info-card">
            <div class="info-label">WhatsApp</div>
            <div class="info-value" dir="ltr">{{ $whatsappNumber ?: '—' }}</div>
        </div>

        <div class="info-card">
            <div class="info-label">Email</div>
            <div class="info-value" dir="ltr">{{ $supportEmail ?: '—' }}</div>
        </div>

        <div class="info-card">
            <div class="info-label">Phone</div>
            <div class="info-value" dir="ltr">{{ $supportPhone ?: '—' }}</div>
        </div>
    </div>

    <div class="form-card">
        <form id="contactForm">
            <div class="form-group">
                <label class="form-label">
                    <span class="ar-only">الاسم</span>
                    <span class="en-only">Name</span>
                </label>
                <input class="form-input" id="contactName" required>
            </div>

            <div class="form-group">
                <label class="form-label">
                    <span class="ar-only">البريد الإلكتروني</span>
                    <span class="en-only">Email</span>
                </label>
                <input class="form-input" id="contactEmail" type="email" placeholder="you@example.com">
            </div>

            <div class="form-group">
                <label class="form-label">
                    <span class="ar-only">الرسالة</span>
                    <span class="en-only">Message</span>
                </label>
                <textarea class="form-textarea" id="contactMessage" required></textarea>
            </div>

            <button class="btn-submit" type="submit">
                <span class="ar-only">إرسال على واتساب</span>
                <span class="en-only">Send on WhatsApp</span>
            </button>
        </form>

        @if($whatsappUrl)
            <a href="{{ $whatsappUrl }}" class="wa-link" target="_blank" rel="noopener">
                💬
                <span class="ar-only">تواصل مباشر عبر واتساب</span>
                <span class="en-only">Chat directly on WhatsApp</span>
            </a>
        @endif

        @if(!empty($supportEmail))
            <a href="mailto:{{ $supportEmail }}" class="wa-link" style="background:var(--primary-light);color:var(--primary)">
                ✉️
                <span class="ar-only">راسلنا على البريد الإلكتروني</span>
                <span class="en-only">Email support</span>
            </a>
        @endif
    </div>
</div>

<footer class="footer">
    <div class="container">
        <span class="ar-only">© ٢٠٢٦ {{ $platformNameAr }}</span>
        <span class="en-only">© 2026 {{ $platformNameEn }}</span>
    </div>
</footer>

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

    if($("#themeToggle")) {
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

    if($("#langToggle")) {
        $("#langToggle").addEventListener("click", () => setLang(lang === "ar" ? "en" : "ar"));
    }

    const contactForm = $("#contactForm");
    if(contactForm){
        contactForm.addEventListener("submit", function(e){
            e.preventDefault();

            const baseUrl = @json($whatsappUrl);
            const email = @json($supportEmail);

            const name = $("#contactName").value || "-";
            const contactEmail = $("#contactEmail").value || "-";
            const message = $("#contactMessage").value || "-";

            const fullMessage =
                "مرحبًا، لدي رسالة من صفحة تواصل معنا.\n\n" +
                "الاسم: " + name + "\n" +
                "الإيميل: " + contactEmail + "\n" +
                "الرسالة: " + message;

            if(baseUrl){
                const url = baseUrl.split("?")[0] + "?text=" + encodeURIComponent(fullMessage);
                window.open(url, "_blank");
                return;
            }

            if(email){
                window.location.href = "mailto:" + email + "?subject=Contact request&body=" + encodeURIComponent(fullMessage);
                return;
            }

            alert("لم يتم إضافة رقم واتساب أو إيميل دعم بعد.");
        });
    }
})();
</script>

</body>
</html>

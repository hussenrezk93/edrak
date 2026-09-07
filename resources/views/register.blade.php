<!DOCTYPE html>
<html lang="ar" dir="rtl" data-theme="light">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="color-scheme" content="light dark" />
  <meta name="supported-color-schemes" content="light dark" />
  <title>حساب جديد | إدراك</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
  <style>
    *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
    html {
      scroll-behavior: smooth;
      background: var(--surface);
      color-scheme: only light;
    }

    html[data-theme="light"] {
      color-scheme: only light;
    }

    html[data-theme="dark"] {
      color-scheme: dark;
    }

    :root {
      --ink: #0A1628;
      --primary: #1E6FD9;
      --primary-hover: #1559B2;
      --primary-light: #E8F1FD;
      --surface: #F7F9FC;
      --surface-alt: #EEF2F9;
      --surface-blue: #E4ECF7;
      --text: #1E293B;
      --text-secondary: #546580;
      --text-muted: #8696AD;
      --border: #D4DEE8;
      --border-light: #E2EAF2;
      --card-bg: #FFFFFF;
      --radius: 12px;
      --radius-lg: 20px;
      --radius-full: 9999px;
      --shadow-sm: 0 1px 3px rgba(10,22,40,0.05);
      --shadow-md: 0 4px 12px rgba(10,22,40,0.06), 0 1px 3px rgba(10,22,40,0.04);
      --shadow-lg: 0 12px 32px rgba(10,22,40,0.08), 0 4px 8px rgba(10,22,40,0.04);
      --shadow-xl: 0 20px 48px rgba(30,111,217,0.12), 0 8px 16px rgba(10,22,40,0.06);
      --font-ar: 'IBM Plex Sans Arabic', 'Noto Sans Arabic', system-ui, sans-serif;
      --font-en: 'Inter', system-ui, sans-serif;
      --error: #DC2626;
      --error-light: #FEF2F2;
      --success: #16A34A;
      --success-light: #F0FDF4;
    }

    [data-theme="dark"] {
      --ink: #F1F5F9;
      --primary: #60A5FA;
      --primary-hover: #93C5FD;
      --primary-light: rgba(96,165,250,0.1);
      --surface: #0B1120;
      --surface-alt: #111827;
      --surface-blue: #0F1A2E;
      --text: #E2E8F0;
      --text-secondary: #94A3B8;
      --text-muted: #64748B;
      --border: #1E293B;
      --border-light: #1E293B;
      --card-bg: #151F32;
      --shadow-sm: 0 1px 2px rgba(0,0,0,0.2);
      --shadow-md: 0 4px 6px -1px rgba(0,0,0,0.3);
      --shadow-lg: 0 10px 25px rgba(0,0,0,0.4);
      --shadow-xl: 0 20px 48px rgba(0,0,0,0.4);
      --error: #F87171;
      --error-light: rgba(248,113,113,0.1);
      --success: #4ADE80;
      --success-light: rgba(74,222,128,0.1);
    }

    body {
      background: var(--surface);
      color: var(--text);
      line-height: 1.6;
      font-family: var(--font-ar);
      transition: background 0.4s ease, color 0.4s ease;
      min-height: 100vh;
    }

    a { text-decoration: none; color: inherit; }

    [data-lang="ar"] .en-only { display: none !important; }
    [data-lang="en"] .ar-only { display: none !important; }

    /*
      Browser auto/force dark guard:
      The page uses its own data-theme colors, so these rules tell the browser
      not to auto-invert the light theme and to respect the explicit dark theme.
    */
    body,
    .auth-wrapper,
    .auth-form-side,
    .auth-brand-side,
    .auth-card,
    .form-input,
    .lang-toggle,
    .theme-toggle,
    .btn-submit {
      forced-color-adjust: none;
    }

    .form-input:-webkit-autofill,
    .form-input:-webkit-autofill:hover,
    .form-input:-webkit-autofill:focus {
      -webkit-text-fill-color: var(--text);
      caret-color: var(--text);
      -webkit-box-shadow: 0 0 0 1000px var(--card-bg) inset;
      box-shadow: 0 0 0 1000px var(--card-bg) inset;
      transition: background-color 9999s ease-in-out 0s;
    }

    /* ═══ LAYOUT ═══ */
    .auth-wrapper {
      display: grid;
      grid-template-columns: 1fr 1fr;
      min-height: 100vh;
    }

    /* ── LEFT: BRAND SIDE (flipped from login) ── */
    .auth-brand-side {
      background: linear-gradient(160deg, #0A1628 0%, #132B4D 50%, #1E6FD9 100%);
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      padding: 60px;
      position: relative;
      overflow: hidden;
    }
    .auth-brand-side::before {
      content: ''; position: absolute; top: -20%; left: -15%;
      width: 500px; height: 500px; border-radius: 50%;
      background: radial-gradient(circle, rgba(96,165,250,0.15) 0%, transparent 70%);
    }
    .auth-brand-side::after {
      content: ''; position: absolute; bottom: -25%; right: -10%;
      width: 400px; height: 400px; border-radius: 50%;
      background: radial-gradient(circle, rgba(30,111,217,0.2) 0%, transparent 70%);
    }
    .brand-content {
      position: relative; z-index: 1;
      text-align: center; max-width: 380px;
    }
    .brand-logo {
      font-size: 48px; font-weight: 700; color: white;
      margin-bottom: 16px; letter-spacing: -0.03em;
    }
    .brand-tagline {
      font-size: 20px; font-weight: 500; color: rgba(255,255,255,0.85);
      margin-bottom: 48px; line-height: 1.5;
    }

    /* Persona cards */
    .persona-cards { display: flex; flex-direction: column; gap: 14px; width: 100%; }
    .persona-card {
      display: flex; align-items: center; gap: 14px;
      background: rgba(255,255,255,0.06);
      border: 1px solid rgba(255,255,255,0.08);
      border-radius: 14px;
      padding: 16px 18px;
      backdrop-filter: blur(8px);
      transition: all 0.3s ease;
    }
    .persona-card:hover {
      background: rgba(255,255,255,0.1);
      transform: translateY(-2px);
    }
    .persona-avatar {
      width: 40px; height: 40px; border-radius: 50%;
      background: rgba(255,255,255,0.12);
      display: flex; align-items: center; justify-content: center;
      font-size: 18px; flex-shrink: 0;
    }
    .persona-info { text-align: start; }
    .persona-name { font-size: 14px; font-weight: 600; color: white; }
    .persona-role { font-size: 12px; color: rgba(255,255,255,0.55); margin-top: 2px; }
    .persona-quote {
      font-size: 12px; color: rgba(255,255,255,0.7);
      margin-top: 4px; font-style: italic; line-height: 1.4;
    }

    /* ── RIGHT: FORM SIDE ── */
    .auth-form-side {
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      padding: 40px;
      position: relative;
      overflow-y: auto;
    }

    .auth-topbar {
      position: absolute;
      top: 0; left: 0; right: 0;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 24px 40px;
    }
    .auth-brand-text {
      font-size: 22px; font-weight: 700; color: var(--ink);
      letter-spacing: -0.02em;
    }
    .auth-controls { display: flex; align-items: center; gap: 10px; }

    .theme-toggle {
      width: 52px; height: 28px; border-radius: 14px;
      background: var(--border); border: 1.5px solid var(--border);
      cursor: pointer; position: relative;
      transition: all 0.35s ease; flex-shrink: 0;
    }
    [data-theme="dark"] .theme-toggle { background: #1E3A5F; border-color: #2D4A6F; }
    .theme-knob {
      position: absolute; top: 2px;
      width: 22px; height: 22px; border-radius: 50%;
      background: white;
      box-shadow: 0 1px 4px rgba(0,0,0,0.18);
      transition: all 0.35s cubic-bezier(0.68, -0.15, 0.265, 1.35);
      display: flex; align-items: center; justify-content: center;
      font-size: 11px; line-height: 1;
    }
    .theme-knob.is-light { left: 3px; }
    .theme-knob.is-dark { left: 25px; background: #1E3A5F; box-shadow: 0 1px 4px rgba(0,0,0,0.4); }

    .lang-toggle {
      display: flex; align-items: center;
      background: var(--card-bg); border: 1px solid var(--border);
      border-radius: var(--radius-full); padding: 3px;
      cursor: pointer; user-select: none;
    }
    .lang-opt {
      font-size: 11px; font-weight: 600; padding: 5px 12px;
      border-radius: var(--radius-full); transition: all 0.25s ease;
      color: var(--text-muted); line-height: 1;
    }
    .lang-opt.active {
      color: var(--primary); background: var(--surface); box-shadow: var(--shadow-sm);
    }
    [data-theme="dark"] .lang-opt.active { background: var(--surface-alt); }

    /* Form card */
    .auth-card {
      width: 100%;
      max-width: 440px;
    }
    .auth-title {
      font-size: 28px; font-weight: 700; color: var(--ink);
      margin-bottom: 8px; letter-spacing: -0.02em;
    }
    .auth-subtitle {
      font-size: 15px; color: var(--text-secondary);
      margin-bottom: 32px; line-height: 1.6;
    }

    /* Row layout */
    .form-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 16px;
    }

    .form-group { margin-bottom: 18px; }
    .form-label {
      display: block;
      font-size: 13px; font-weight: 600; color: var(--text);
      margin-bottom: 8px;
    }
    .form-input {
      width: 100%;
      padding: 13px 16px;
      font-size: 15px;
      font-family: inherit;
      color: var(--text);
      background: var(--card-bg);
      border: 1.5px solid var(--border);
      border-radius: var(--radius);
      outline: none;
      transition: all 0.25s ease;
    }
    .form-input::placeholder { color: var(--text-muted); }
    .form-input:focus {
      border-color: var(--primary);
      box-shadow: 0 0 0 3px var(--primary-light);
    }
    .form-input.error { border-color: var(--error); box-shadow: 0 0 0 3px var(--error-light); }
    .form-input.valid { border-color: var(--success); }
    .form-error {
      font-size: 12px; color: var(--error);
      margin-top: 6px; display: none;
    }
    .form-error.visible { display: block; }

    /* Password wrapper */
    .password-wrapper { position: relative; }
    .password-wrapper .form-input { padding-inline-end: 48px; }
    .password-toggle {
      position: absolute; top: 50%; transform: translateY(-50%);
      background: none; border: none; cursor: pointer;
      color: var(--text-muted); padding: 8px;
      transition: color 0.2s ease;
    }
    [dir="rtl"] .password-toggle { left: 8px; }
    [dir="ltr"] .password-toggle { right: 8px; }
    .password-toggle:hover { color: var(--primary); }
    .password-toggle svg { width: 20px; height: 20px; display: block; }

    /* Password strength */
    .pass-strength {
      display: flex; gap: 4px; margin-top: 8px;
    }
    .pass-bar {
      flex: 1; height: 4px; border-radius: 2px;
      background: var(--border);
      transition: background 0.3s ease;
    }
    .pass-bar.filled-weak { background: #EF4444; }
    .pass-bar.filled-medium { background: #F59E0B; }
    .pass-bar.filled-strong { background: #22C55E; }
    .pass-strength-text {
      font-size: 11px; color: var(--text-muted);
      margin-top: 4px;
    }

    /* Terms */
    .form-terms {
      display: flex; align-items: flex-start; gap: 10px;
      margin: 24px 0;
      font-size: 13px; color: var(--text-secondary);
      line-height: 1.5;
    }
    .form-terms input[type="checkbox"] {
      width: 18px; height: 18px; accent-color: var(--primary);
      border-radius: 4px; cursor: pointer; flex-shrink: 0;
      margin-top: 2px;
    }
    .form-terms a { color: var(--primary); font-weight: 600; }
    .form-terms a:hover { color: var(--primary-hover); }

    .btn-submit {
      width: 100%;
      padding: 15px 24px;
      font-size: 16px; font-weight: 600;
      font-family: inherit;
      color: white;
      background: var(--primary);
      border: none;
      border-radius: var(--radius);
      cursor: pointer;
      transition: all 0.25s ease;
      box-shadow: 0 1px 3px rgba(30,111,217,0.3);
      display: flex; align-items: center; justify-content: center; gap: 8px;
    }
    .btn-submit:hover {
      background: var(--primary-hover);
      transform: translateY(-1px);
      box-shadow: 0 4px 16px rgba(30,111,217,0.3);
    }
    .btn-submit:active { transform: translateY(0); }

    .auth-switch {
      text-align: center;
      font-size: 14px; color: var(--text-secondary);
      margin-top: 24px;
    }
    .auth-switch a {
      font-weight: 600; color: var(--primary);
      transition: color 0.2s ease;
    }
    .auth-switch a:hover { color: var(--primary-hover); }

    /* ═══ RESPONSIVE ═══ */
    @media (max-width: 900px) {
      .auth-wrapper { grid-template-columns: 1fr; }
      .auth-brand-side { display: none; }
      .auth-form-side { padding: 24px; }
      .auth-topbar { padding: 16px 24px; }
    }
    @media (max-width: 480px) {
      .auth-title { font-size: 24px; }
      .auth-card { max-width: 100%; }
      .form-row { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body data-lang="ar" data-theme="light">

  <div class="auth-wrapper">
    <!-- ═══ BRAND SIDE ═══ -->
    <div class="auth-brand-side">
      <div class="brand-content">
        <div class="brand-logo">
          <span class="ar-only">إدراك</span>
          <span class="en-only">Idraak</span>
        </div>
        <div class="brand-tagline">
          <span class="ar-only">تعلّم اللي محتاجه. بس.<br>بأبسط طريقة ممكنة.</span>
          <span class="en-only">Learn what you need. Only.<br>In the simplest way possible.</span>
        </div>

        <div class="persona-cards">
          <div class="persona-card">
            <div class="persona-avatar">👩‍🎨</div>
            <div class="persona-info">
              <div class="persona-name"><span class="ar-only">نور</span><span class="en-only">Nour</span></div>
              <div class="persona-role"><span class="ar-only">مصممة جرافيك، القاهرة</span><span class="en-only">Graphic Designer, Cairo</span></div>
              <div class="persona-quote"><span class="ar-only">"أخيرًا بتعلم حاجة واحدة من غير كورس كامل"</span><span class="en-only">"Finally learning one thing without a full course"</span></div>
            </div>
          </div>
          <div class="persona-card">
            <div class="persona-avatar">👨‍💻</div>
            <div class="persona-info">
              <div class="persona-name"><span class="ar-only">كريم</span><span class="en-only">Karim</span></div>
              <div class="persona-role"><span class="ar-only">مطور ويب، عمّان</span><span class="en-only">Web Developer, Amman</span></div>
              <div class="persona-quote"><span class="ar-only">"رفعت 3 دروس وبدأت أكسب من أول يوم"</span><span class="en-only">"Uploaded 3 lessons and started earning day one"</span></div>
            </div>
          </div>
          <div class="persona-card">
            <div class="persona-avatar">👨‍🎓</div>
            <div class="persona-info">
              <div class="persona-name"><span class="ar-only">عمر</span><span class="en-only">Omar</span></div>
              <div class="persona-role"><span class="ar-only">طالب جامعي، الإسكندرية</span><span class="en-only">Student, Alexandria</span></div>
              <div class="persona-quote"><span class="ar-only">"معايا 30 جنيه وقدرت أتعلم حاجة مفيدة"</span><span class="en-only">"Had 30 EGP and learned something useful"</span></div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- ═══ FORM SIDE ═══ -->
    <div class="auth-form-side">
      <div class="auth-topbar">
        <a href="/" class="auth-brand-text">
          <span class="ar-only">إدراك</span>
          <span class="en-only">Idraak</span>
        </a>
        <div class="auth-controls">
          <div class="theme-toggle" id="themeToggle">
            <div class="theme-knob is-light" id="themeKnob">☀️</div>
          </div>
          <div class="lang-toggle" id="langToggle">
            <span class="lang-opt active" data-l="ar">ع</span>
            <span class="lang-opt" data-l="en">En</span>
          </div>
        </div>
      </div>

      <div class="auth-card">
        <h1 class="auth-title">
          <span class="ar-only">سجّل حساب جديد</span>
          <span class="en-only">Create your account</span>
        </h1>
        <p class="auth-subtitle">
          <span class="ar-only">ابدأ رحلة التعلم في دقيقة واحدة.</span>
          <span class="en-only">Start your learning journey in one minute.</span>
        </p>

        <form method="POST" action="/register" id="registerForm">
  @csrf

        <!-- Name row -->
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">
              <span class="ar-only">الاسم الأول</span>
              <span class="en-only">First name</span>
            </label>
<input type="text" class="form-input" id="firstName" name="first_name" autocomplete="given-name">            <div class="form-error" id="firstNameError">
              <span class="ar-only">الاسم الأول مطلوب</span>
              <span class="en-only">First name is required</span>
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">
              <span class="ar-only">الاسم الأخير</span>
              <span class="en-only">Last name</span>
            </label>
            <input type="text" class="form-input" id="lastName" name="last_name" autocomplete="family-name">
            <div class="form-error" id="lastNameError">
              <span class="ar-only">الاسم الأخير مطلوب</span>
              <span class="en-only">Last name is required</span>
            </div>
          </div>
        </div>

        <!-- Email -->
        <div class="form-group">
          <label class="form-label">
            <span class="ar-only">البريد الإلكتروني</span>
            <span class="en-only">Email address</span>
          </label>
<input type="email" class="form-input" id="email" name="email" placeholder="you@example.com" autocomplete="email">          <div class="form-error" id="emailError">
            <span class="ar-only">البريد الإلكتروني غير صالح</span>
            <span class="en-only">Please enter a valid email</span>
          </div>
        </div>

        <!-- Password -->
        <div class="form-group">
          <label class="form-label">
            <span class="ar-only">كلمة المرور</span>
            <span class="en-only">Password</span>
          </label>
          <div class="password-wrapper">
            <input type="password" class="form-input" id="password" name="password" placeholder="8 &#1581;&#1585;&#1608;&#1601; &#1593;&#1604;&#1609; &#1575;&#1604;&#1571;&#1602;&#1604;" autocomplete="new-password">
            <button type="button" class="password-toggle" id="passToggle1" aria-label="Toggle password">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
            </button>
          </div>
          <div class="pass-strength" id="passStrength">
            <div class="pass-bar" id="bar1"></div>
            <div class="pass-bar" id="bar2"></div>
            <div class="pass-bar" id="bar3"></div>
            <div class="pass-bar" id="bar4"></div>
          </div>
          <div class="pass-strength-text" id="passStrengthText"></div>
          <div class="form-error" id="passError">
            <span class="ar-only">كلمة المرور لازم تكون 8 حروف على الأقل</span>
            <span class="en-only">Password must be at least 8 characters</span>
          </div>
        </div>

        <!-- Confirm Password -->
        <div class="form-group">
          <label class="form-label">
            <span class="ar-only">تأكيد كلمة المرور</span>
            <span class="en-only">Confirm password</span>
          </label>
          <div class="password-wrapper">
            <input type="password" class="form-input" id="confirmPassword" name="password_confirmation" autocomplete="new-password">
            <button type="button" class="password-toggle" id="passToggle2" aria-label="Toggle password">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
            </button>
          </div>
          <div class="form-error" id="confirmError">
            <span class="ar-only">كلمتين المرور مش متطابقين</span>
            <span class="en-only">Passwords don't match</span>
          </div>
        </div>

        <!-- Terms -->
        <div class="form-terms">
          <input type="checkbox" id="terms" name="terms" value="1">
          <label for="terms">
            <span class="ar-only">بالتسجيل، أنت موافق على <a href="/terms">شروط الاستخدام</a> و <a href="/privacy">سياسة الخصوصية</a></span>
            <span class="en-only">By signing up, you agree to our <a href="/terms">Terms of Service</a> and <a href="/privacy">Privacy Policy</a></span>
          </label>
        </div>

<button type="submit" class="btn-submit" id="submitBtn">
            <span class="ar-only">إنشاء الحساب</span>
          <span class="en-only">Create account</span>
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12,5 19,12 12,19"/></svg>
        </button>
        </form>
        <div class="auth-switch">
          <span class="ar-only">عندك حساب؟ <a href="/login">سجّل دخول</a></span>
          <span class="en-only">Already have an account? <a href="/login">Log in</a></span>
        </div>
      </div>
    </div>
  </div>

  <script>
    (function () {
      const $ = (s) => document.querySelector(s);
      const $$ = (s) => document.querySelectorAll(s);
      let lang = "ar", theme = "light";

      // Theme
      function setTheme(t) {
        theme = t;
        document.documentElement.setAttribute("data-theme", t);
        document.documentElement.style.colorScheme = t === "dark" ? "dark" : "only light";
        document.body.setAttribute("data-theme", t);
        const d = t === "dark";
        $$(".theme-knob").forEach(k => { k.className = "theme-knob " + (d ? "is-dark" : "is-light"); k.textContent = d ? "🌙" : "☀️"; });
      }
      $("#themeToggle").addEventListener("click", () => setTheme(theme === "light" ? "dark" : "light"));

      // Language
      function setLang(l) {
        lang = l;
        document.documentElement.setAttribute("lang", l === "ar" ? "ar" : "en");
        document.documentElement.setAttribute("dir", l === "ar" ? "rtl" : "ltr");
        document.body.setAttribute("data-lang", l);
        document.body.style.fontFamily = l === "ar" ? "var(--font-ar)" : "var(--font-en)";
        $$(".lang-opt").forEach(o => o.classList.toggle("active", o.getAttribute("data-l") === l));
        // Update password placeholder
        $("#password").placeholder = l === "ar" ? "8 حروف على الأقل" : "At least 8 characters";
      }
      $("#langToggle").addEventListener("click", () => setLang(lang === "ar" ? "en" : "ar"));

      // Password toggles
      const eyeOpen = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>';
      const eyeOff = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19m-6.72-1.07a3 3 0 11-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>';

      function setupPassToggle(btnId, inputId) {
        $(btnId).addEventListener("click", function () {
          const inp = $(inputId);
          const show = inp.type === "password";
          inp.type = show ? "text" : "password";
          this.innerHTML = show ? eyeOff : eyeOpen;
        });
      }
      setupPassToggle("#passToggle1", "#password");
      setupPassToggle("#passToggle2", "#confirmPassword");

      // Password strength
      const strengthLabels = {
        ar: ["", "ضعيفة", "متوسطة", "جيدة", "قوية"],
        en: ["", "Weak", "Fair", "Good", "Strong"]
      };
      const strengthClasses = ["", "filled-weak", "filled-medium", "filled-medium", "filled-strong"];

      $("#password").addEventListener("input", function () {
        const v = this.value;
        let score = 0;
        if (v.length >= 8) score++;
        if (/[a-z]/.test(v) && /[A-Z]/.test(v)) score++;
        if (/[0-9]/.test(v)) score++;
        if (/[^a-zA-Z0-9]/.test(v)) score++;

        for (let i = 1; i <= 4; i++) {
          const bar = $(`#bar${i}`);
          bar.className = "pass-bar" + (i <= score ? " " + strengthClasses[score] : "");
        }
        $("#passStrengthText").textContent = v.length > 0 ? strengthLabels[lang][score] : "";
        this.classList.remove("error");
        $("#passError").classList.remove("visible");
      });

      // Validation
      $("#registerForm").addEventListener("submit", function (event) {
        let valid = true;
        const fields = [
          { id: "firstName", err: "firstNameError", test: v => v.trim().length > 0 },
          { id: "lastName", err: "lastNameError", test: v => v.trim().length > 0 },
          { id: "email", err: "emailError", test: v => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v) },
          { id: "password", err: "passError", test: v => v.length >= 8 },
          { id: "confirmPassword", err: "confirmError", test: v => v === $("#password").value && v.length > 0 },
        ];

        fields.forEach(f => {
          const inp = $(`#${f.id}`), errEl = $(`#${f.err}`);
          if (!f.test(inp.value)) {
            inp.classList.add("error");
            errEl.classList.add("visible");
            valid = false;
          } else {
            inp.classList.remove("error");
            errEl.classList.remove("visible");
          }
        });

        if (!$("#terms").checked) {
          valid = false;
        }

        if (!valid) {
          event.preventDefault();
        }
      });

      // Clear errors on input
      ["firstName", "lastName", "email", "password", "confirmPassword"].forEach(id => {
        $(`#${id}`).addEventListener("input", function () {
          this.classList.remove("error");
          const errEl = this.closest(".form-group").querySelector(".form-error");
          if (errEl) errEl.classList.remove("visible");
        });
      });
    })();
  </script>
</body>
</html>

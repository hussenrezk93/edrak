<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>الدروس | إدراك</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
  <style>
    *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
    html { scroll-behavior: smooth; }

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
      --nav-bg: rgba(247,249,252,0.88);
    }
    [data-theme="dark"] {
      --ink: #F1F5F9; --primary: #60A5FA; --primary-hover: #93C5FD;
      --primary-light: rgba(96,165,250,0.1);
      --surface: #0B1120; --surface-alt: #111827; --surface-blue: #0F1A2E;
      --text: #E2E8F0; --text-secondary: #94A3B8; --text-muted: #64748B;
      --border: #1E293B; --border-light: #1E293B;
      --card-bg: #151F32;
      --shadow-sm: 0 1px 2px rgba(0,0,0,0.2);
      --shadow-md: 0 4px 6px rgba(0,0,0,0.3);
      --shadow-lg: 0 10px 25px rgba(0,0,0,0.4);
      --shadow-xl: 0 20px 48px rgba(0,0,0,0.4);
      --nav-bg: rgba(11,17,32,0.92);
    }
    body {
      background: var(--surface); color: var(--text);
      line-height: 1.6; font-family: var(--font-ar);
      transition: background 0.4s ease, color 0.4s ease;
    }
    a { text-decoration: none; color: inherit; }
    [data-lang="ar"] .en-only { display: none !important; }
    [data-lang="en"] .ar-only { display: none !important; }
    .container { max-width: 1200px; margin: 0 auto; padding: 0 24px; }

    /* ═══ NAV ═══ */
    .nav {
      position: sticky; top: 0; z-index: 100; padding: 14px 0;
      background: var(--nav-bg); backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border-bottom: 1px solid var(--border-light);
    }
    .nav-inner {
      display: flex; align-items: center; justify-content: space-between;
      max-width: 1200px; margin: 0 auto; padding: 0 24px;
    }
    .nav-brand { font-size: 22px; font-weight: 700; color: var(--ink); letter-spacing: -0.02em; }
    .nav-links { display: flex; align-items: center; gap: 28px; }
    .nav-link { font-size: 14px; font-weight: 500; color: var(--text-secondary); transition: color 0.2s; }
    .nav-link:hover { color: var(--text); }
    .nav-link.active { color: var(--primary); font-weight: 600; }
    .nav-actions { display: flex; align-items: center; gap: 10px; }

    .theme-toggle {
      width: 52px; height: 28px; border-radius: 14px;
      background: var(--border); border: 1.5px solid var(--border);
      cursor: pointer; position: relative; transition: all 0.35s ease; flex-shrink: 0;
    }
    [data-theme="dark"] .theme-toggle { background: #1E3A5F; border-color: #2D4A6F; }
    .theme-knob {
      position: absolute; top: 2px; width: 22px; height: 22px; border-radius: 50%;
      background: white; box-shadow: 0 1px 4px rgba(0,0,0,0.18);
      transition: all 0.35s cubic-bezier(0.68,-0.15,0.265,1.35);
      display: flex; align-items: center; justify-content: center; font-size: 11px;
    }
    .theme-knob.is-light { left: 3px; }
    .theme-knob.is-dark { left: 25px; background: #1E3A5F; box-shadow: 0 1px 4px rgba(0,0,0,0.4); }

    .lang-toggle {
      display: flex; background: var(--card-bg); border: 1px solid var(--border);
      border-radius: var(--radius-full); padding: 3px; cursor: pointer; user-select: none;
    }
    .lang-opt {
      font-size: 11px; font-weight: 600; padding: 5px 12px;
      border-radius: var(--radius-full); transition: all 0.25s; color: var(--text-muted);
    }
    .lang-opt.active { color: var(--primary); background: var(--surface); box-shadow: var(--shadow-sm); }
    [data-theme="dark"] .lang-opt.active { background: var(--surface-alt); }

    .btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; font-weight: 600; font-size: 13px; border-radius: var(--radius); padding: 8px 18px; border: none; cursor: pointer; transition: all 0.2s; font-family: inherit; }
    .btn-primary { background: var(--primary); color: white; }
    .btn-primary:hover { background: var(--primary-hover); }
    .btn-ghost { background: var(--card-bg); color: var(--text); border: 1.5px solid var(--border); }

    .mobile-btn { display: none; background: none; border: none; cursor: pointer; color: var(--text); }
    .mobile-btn svg { width: 24px; height: 24px; }

    /* ═══ PAGE HEADER ═══ */
    .page-header {
      padding: 48px 0 0;
      background: linear-gradient(180deg, var(--surface-alt) 0%, var(--surface) 100%);
    }
    .page-title { font-size: 32px; font-weight: 700; color: var(--ink); margin-bottom: 8px; }
    .page-subtitle { font-size: 15px; color: var(--text-secondary); margin-bottom: 32px; }

    /* ═══ SEARCH & FILTERS ═══ */
    .search-bar {
      display: flex; gap: 12px; margin-bottom: 24px;
    }
    .search-input-wrap {
      flex: 1; position: relative;
    }
    .search-input {
      width: 100%; padding: 14px 16px 14px 48px;
      font-size: 15px; font-family: inherit; color: var(--text);
      background: var(--card-bg); border: 1.5px solid var(--border);
      border-radius: var(--radius); outline: none; transition: all 0.25s;
    }
    [dir="rtl"] .search-input { padding: 14px 48px 14px 16px; }
    .search-input::placeholder { color: var(--text-muted); }
    .search-input:focus { border-color: var(--primary); box-shadow: 0 0 0 3px var(--primary-light); }
    .search-icon {
      position: absolute; top: 50%; transform: translateY(-50%);
      color: var(--text-muted); pointer-events: none;
    }
    [dir="rtl"] .search-icon { right: 16px; }
    [dir="ltr"] .search-icon { left: 16px; }
    .search-icon svg { width: 20px; height: 20px; }

    .sort-select {
      padding: 14px 16px; font-size: 14px; font-family: inherit;
      color: var(--text); background: var(--card-bg);
      border: 1.5px solid var(--border); border-radius: var(--radius);
      outline: none; cursor: pointer; min-width: 180px;
      transition: border-color 0.25s;
    }
    .sort-select:focus { border-color: var(--primary); }

    /* Category pills */
    .cat-pills {
      display: flex; gap: 8px; flex-wrap: wrap;
      padding-bottom: 32px;
    }
    .cat-pill {
      padding: 8px 20px; font-size: 13px; font-weight: 600;
      border-radius: var(--radius-full); cursor: pointer;
      border: 1.5px solid var(--border); background: var(--card-bg);
      color: var(--text-secondary); transition: all 0.25s; font-family: inherit;
    }
    .cat-pill:hover { border-color: var(--primary); color: var(--primary); }
    .cat-pill.active {
      background: var(--primary); color: white; border-color: var(--primary);
    }

    /* ═══ RESULTS ═══ */
    .results-bar {
      display: flex; align-items: center; justify-content: space-between;
      padding: 16px 0; margin-bottom: 8px;
    }
    .results-count { font-size: 14px; color: var(--text-muted); }
    .results-count strong { color: var(--text); }

    /* ═══ LESSONS GRID ═══ */
    .lessons-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 24px;
      padding-bottom: 80px;
    }
    .lesson-card {
      background: var(--card-bg);
      border: 1px solid var(--border-light);
      border-radius: var(--radius-lg);
      overflow: hidden;
      transition: all 0.35s cubic-bezier(0.25,0.46,0.45,0.94);
      cursor: pointer;
    }
    .lesson-card:hover {
      transform: translateY(-6px);
      box-shadow: var(--shadow-xl);
      border-color: var(--primary);
    }

    /* Thumbnail */
    .lesson-thumb {
      width: 100%; aspect-ratio: 16/9;
      background: var(--surface-blue);
      position: relative; overflow: hidden;
    }
    .lesson-thumb-img {
      width: 100%; height: 100%; object-fit: cover;
      display: block;
    }
    .lesson-thumb-placeholder {
      width: 100%; height: 100%;
      display: flex; align-items: center; justify-content: center;
      font-size: 48px; background: linear-gradient(135deg, var(--surface-blue), var(--surface-alt));
    }
    .lesson-play-badge {
      position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);
      width: 48px; height: 48px; border-radius: 50%;
      background: rgba(255,255,255,0.9); color: var(--primary);
      display: flex; align-items: center; justify-content: center;
      opacity: 0; transition: opacity 0.3s ease;
      box-shadow: 0 4px 16px rgba(0,0,0,0.15);
    }
    .lesson-card:hover .lesson-play-badge { opacity: 1; }
    .lesson-play-badge svg { width: 20px; height: 20px; margin-inline-start: 2px; }

    .lesson-cat-badge {
      position: absolute; top: 12px;
      padding: 4px 12px; font-size: 11px; font-weight: 600;
      background: rgba(255,255,255,0.9); color: var(--primary);
      border-radius: var(--radius-full);
      backdrop-filter: blur(8px);
    }
    [dir="rtl"] .lesson-cat-badge { right: 12px; }
    [dir="ltr"] .lesson-cat-badge { left: 12px; }
    [data-theme="dark"] .lesson-cat-badge { background: rgba(15,26,46,0.85); }

    /* Card body */
    .lesson-body { padding: 20px; }
    .lesson-title {
      font-size: 16px; font-weight: 600; color: var(--ink);
      margin-bottom: 8px; line-height: 1.4;
      display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
    }
    .lesson-teacher {
      display: flex; align-items: center; gap: 8px;
      font-size: 13px; color: var(--text-secondary); margin-bottom: 16px;
    }
    .lesson-teacher-avatar {
      width: 24px; height: 24px; border-radius: 50%;
      background: var(--primary-light); color: var(--primary);
      display: flex; align-items: center; justify-content: center;
      font-size: 11px; font-weight: 700;
    }

    /* Card footer */
    .lesson-footer {
      display: flex; align-items: center; justify-content: space-between;
      padding: 16px 20px;
      border-top: 1px solid var(--border-light);
    }
    .lesson-price {
      font-size: 20px; font-weight: 700; color: var(--primary);
    }
    .lesson-price-currency { font-size: 13px; font-weight: 500; color: var(--text-muted); margin-inline-start: 4px; }
    .lesson-buy-btn {
      padding: 8px 20px; font-size: 13px; font-weight: 600;
      background: var(--primary); color: white;
      border: none; border-radius: var(--radius); cursor: pointer;
      transition: all 0.2s; font-family: inherit;
    }
    .lesson-buy-btn:hover { background: var(--primary-hover); transform: translateY(-1px); }

    /* ═══ EMPTY STATE ═══ */
    .empty-state {
      text-align: center; padding: 80px 24px;
      color: var(--text-muted);
    }
    .empty-state-icon { font-size: 56px; margin-bottom: 16px; }
    .empty-state-title { font-size: 18px; font-weight: 600; color: var(--text); margin-bottom: 8px; }

    /* ═══ FOOTER ═══ */
    .footer {
      padding: 32px 0; border-top: 1px solid var(--border-light);
      text-align: center; font-size: 13px; color: var(--text-muted);
    }

    /* ═══ RESPONSIVE ═══ */
    @media (max-width: 1024px) {
      .lessons-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 768px) {
      .nav-links { display: none; }
      .mobile-btn { display: block; }
      .lessons-grid { grid-template-columns: 1fr; }
      .search-bar { flex-direction: column; }
      .sort-select { min-width: auto; }
      .page-title { font-size: 26px; }
    }
  </style>
</head>
<body data-lang="ar" data-theme="light">

  <!-- ═══ NAV ═══ -->
  <nav class="nav">
    <div class="nav-inner">
      <a href="/" class="nav-brand"><span class="ar-only">إدراك</span><span class="en-only">Idraak</span></a>
      <div class="nav-links">
        <a href="/courses" class="nav-link"><span class="ar-only">الكورسات</span><span class="en-only">Courses</span></a>
        <a href="/lessons" class="nav-link active"><span class="ar-only">الدروس</span><span class="en-only">Lessons</span></a>
        <a href="/login" class="nav-link"><span class="ar-only">تسجيل دخول</span><span class="en-only">Log in</span></a>
      </div>
      <div class="nav-actions">
        <div class="theme-toggle" id="themeToggle"><div class="theme-knob is-light" id="themeKnob">☀️</div></div>
        <div class="lang-toggle" id="langToggle"><span class="lang-opt active" data-l="ar">ع</span><span class="lang-opt" data-l="en">En</span></div>
        <a href="/register" class="btn btn-primary"><span class="ar-only">حساب جديد</span><span class="en-only">Sign up</span></a>
        <button class="mobile-btn" id="mobileOpen"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg></button>
      </div>
    </div>
  </nav>

  <!-- ═══ PAGE HEADER ═══ -->
  <div class="page-header">
    <div class="container">
      <h1 class="page-title"><span class="ar-only">تصفّح الدروس</span><span class="en-only">Browse Lessons</span></h1>
      <p class="page-subtitle"><span class="ar-only">اختار الدرس اللي محتاجه وابدأ اتعلم فورًا.</span><span class="en-only">Pick the lesson you need and start learning instantly.</span></p>

      <div class="search-bar">
        <div class="search-input-wrap">
          <span class="search-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg></span>
          <input type="text" class="search-input" id="searchInput">
        </div>
        <select class="sort-select" id="sortSelect">
          <option value="newest" class="ar-only">الأحدث أولاً</option>
          <option value="price-low" class="ar-only">السعر: من الأقل</option>
          <option value="price-high" class="ar-only">السعر: من الأعلى</option>
          <option value="newest" class="en-only">Newest first</option>
          <option value="price-low" class="en-only">Price: Low to high</option>
          <option value="price-high" class="en-only">Price: High to low</option>
        </select>
      </div>

      <div class="cat-pills">
        <button class="cat-pill active"><span class="ar-only">الكل</span><span class="en-only">All</span></button>
        <button class="cat-pill"><span class="ar-only">برمجة</span><span class="en-only">Programming</span></button>
        <button class="cat-pill"><span class="ar-only">تصميم</span><span class="en-only">Design</span></button>
        <button class="cat-pill"><span class="ar-only">تسويق</span><span class="en-only">Marketing</span></button>
        <button class="cat-pill"><span class="ar-only">لغات</span><span class="en-only">Languages</span></button>
        <button class="cat-pill"><span class="ar-only">أعمال</span><span class="en-only">Business</span></button>
        <button class="cat-pill"><span class="ar-only">تصوير</span><span class="en-only">Photography</span></button>
      </div>
    </div>
  </div>

  <!-- ═══ RESULTS ═══ -->
  <main>
    <div class="container">
      <div class="results-bar">
        <div class="results-count">
          <span class="ar-only"><strong>{{ $lessons->count() }}</strong> درس متاح</span>
          <span class="en-only"><strong>{{ $lessons->count() }}</strong> lessons available</span>
        </div>
      </div>

      <div class="lessons-grid" id="lessonsGrid">
        @forelse ($lessons as $lesson)
          <a href="{{ route('lessons.show', $lesson) }}" class="lesson-card">
            <div class="lesson-thumb">
              @if ($lesson->thumbnail)
                <img src="{{ $lesson->thumbnail }}" alt="{{ $lesson->title_ar }}" style="width:100%;height:100%;object-fit:cover;border-radius:16px;">
              @else
                <div class="lesson-thumb-placeholder">🎬</div>
              @endif

              <span class="lesson-cat-badge">
                <span class="ar-only">{{ $lesson->category?->name_ar ?? 'عام' }}</span>
                <span class="en-only">{{ $lesson->category?->name_en ?? 'General' }}</span>
              </span>

              <div class="lesson-play-badge">
                <svg viewBox="0 0 24 24" fill="currentColor"><polygon points="8,5 20,12 8,19"/></svg>
              </div>
            </div>

            <div class="lesson-body">
              <div class="lesson-title">
                <span class="ar-only">{{ $lesson->title_ar }}</span>
                <span class="en-only">{{ $lesson->title_en ?? $lesson->title_ar }}</span>
              </div>

              <div class="lesson-teacher">
                <div class="lesson-teacher-avatar">{{ mb_substr($lesson->teacher?->name ?? 'م', 0, 1) }}</div>
                <span>{{ $lesson->teacher?->name ?? 'مدرس إدراك' }}</span>
              </div>
            </div>

            <div class="lesson-footer">
              <div class="lesson-price">
                {{ number_format($lesson->price, 0) }}
                <span class="lesson-price-currency">
                  <span class="ar-only">جنيه</span>
                  <span class="en-only">EGP</span>
                </span>
              </div>

              <span class="lesson-buy-btn">
                <span class="ar-only">تفاصيل</span>
                <span class="en-only">Details</span>
              </span>
            </div>
          </a>
        @empty
          <div class="lesson-card" style="padding:32px;text-align:center;grid-column:1/-1;">
            <div class="lesson-title">
              <span class="ar-only">لا توجد دروس متاحة حاليًا</span>
              <span class="en-only">No lessons available right now</span>
            </div>
          </div>
        @endforelse
      </div>
    </div>
  </main>

  <footer class="footer">
    <div class="container">
      <span class="ar-only">© ٢٠٢٦ إدراك. كل الحقوق محفوظة.</span>
      <span class="en-only">© 2026 Idraak. All rights reserved.</span>
    </div>
  </footer>

  <script>
    (function(){
      const $=s=>document.querySelector(s),$$=s=>document.querySelectorAll(s);
      let lang="ar",theme="light";
      function setTheme(t){theme=t;document.body.setAttribute("data-theme",t);const d=t==="dark";$$(".theme-knob").forEach(k=>{k.className="theme-knob "+(d?"is-dark":"is-light");k.textContent=d?"🌙":"☀️"});}
      $("#themeToggle").addEventListener("click",()=>setTheme(theme==="light"?"dark":"light"));
      function setLang(l){lang=l;document.documentElement.setAttribute("lang",l==="ar"?"ar":"en");document.documentElement.setAttribute("dir",l==="ar"?"rtl":"ltr");document.body.setAttribute("data-lang",l);document.body.style.fontFamily=l==="ar"?"var(--font-ar)":"var(--font-en)";$$(".lang-opt").forEach(o=>o.classList.toggle("active",o.getAttribute("data-l")===l));$("#searchInput").placeholder=l==="ar"?"ابحث عن درس...":"Search lessons...";}
      $("#langToggle").addEventListener("click",()=>setLang(lang==="ar"?"en":"ar"));
      setLang("ar");
      // Category pills
      $$(".cat-pill").forEach(pill=>{pill.addEventListener("click",function(){$$(".cat-pill").forEach(p=>p.classList.remove("active"));this.classList.add("active");});});
    })();
  </script>
</body>
</html>

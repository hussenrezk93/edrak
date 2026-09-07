<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>الكورسات | إدراك</title>
<link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
*,*::before,*::after{margin:0;padding:0;box-sizing:border-box}html{scroll-behavior:smooth}
:root{--ink:#0A1628;--primary:#1E6FD9;--primary-hover:#1559B2;--primary-light:#E8F1FD;--surface:#F7F9FC;--surface-alt:#EEF2F9;--surface-blue:#E4ECF7;--text:#1E293B;--text-secondary:#546580;--text-muted:#8696AD;--border:#D4DEE8;--border-light:#E2EAF2;--card-bg:#FFFFFF;--radius:12px;--radius-lg:20px;--radius-full:9999px;--shadow-sm:0 1px 3px rgba(10,22,40,.05);--shadow-md:0 4px 12px rgba(10,22,40,.06),0 1px 3px rgba(10,22,40,.04);--shadow-lg:0 12px 32px rgba(10,22,40,.08),0 4px 8px rgba(10,22,40,.04);--shadow-xl:0 20px 48px rgba(30,111,217,.12),0 8px 16px rgba(10,22,40,.06);--font-ar:'IBM Plex Sans Arabic',system-ui,sans-serif;--font-en:'Inter',system-ui,sans-serif;--nav-bg:rgba(247,249,252,.88);--success:#16A34A;--success-light:#F0FDF4}
[data-theme="dark"]{--ink:#F1F5F9;--primary:#60A5FA;--primary-hover:#93C5FD;--primary-light:rgba(96,165,250,.1);--surface:#0B1120;--surface-alt:#111827;--surface-blue:#0F1A2E;--text:#E2E8F0;--text-secondary:#94A3B8;--text-muted:#64748B;--border:#1E293B;--border-light:#1E293B;--card-bg:#151F32;--shadow-sm:0 1px 2px rgba(0,0,0,.2);--shadow-md:0 4px 6px rgba(0,0,0,.3);--shadow-lg:0 10px 25px rgba(0,0,0,.4);--shadow-xl:0 20px 48px rgba(0,0,0,.4);--nav-bg:rgba(11,17,32,.92);--success:#4ADE80;--success-light:rgba(74,222,128,.1)}
body{background:var(--surface);color:var(--text);line-height:1.6;font-family:var(--font-ar);transition:background .4s,color .4s}a{text-decoration:none;color:inherit}
[data-lang="ar"] .en-only{display:none!important}[data-lang="en"] .ar-only{display:none!important}
.container{max-width:1200px;margin:0 auto;padding:0 24px}
.nav{position:sticky;top:0;z-index:100;padding:14px 0;background:var(--nav-bg);backdrop-filter:blur(12px);border-bottom:1px solid var(--border-light)}
.nav-inner{display:flex;align-items:center;justify-content:space-between;max-width:1200px;margin:0 auto;padding:0 24px}
.nav-brand{font-size:22px;font-weight:700;color:var(--ink)}.nav-links{display:flex;gap:28px}.nav-link{font-size:14px;font-weight:500;color:var(--text-secondary);transition:color .2s}.nav-link:hover{color:var(--text)}.nav-link.active{color:var(--primary);font-weight:600}
.nav-actions{display:flex;align-items:center;gap:10px}
.theme-toggle{width:52px;height:28px;border-radius:14px;background:var(--border);border:1.5px solid var(--border);cursor:pointer;position:relative;transition:all .35s;flex-shrink:0}[data-theme="dark"] .theme-toggle{background:#1E3A5F;border-color:#2D4A6F}
.theme-knob{position:absolute;top:2px;width:22px;height:22px;border-radius:50%;background:#fff;box-shadow:0 1px 4px rgba(0,0,0,.18);transition:all .35s cubic-bezier(.68,-.15,.265,1.35);display:flex;align-items:center;justify-content:center;font-size:11px}.theme-knob.is-light{left:3px}.theme-knob.is-dark{left:25px;background:#1E3A5F}
.lang-toggle{display:flex;background:var(--card-bg);border:1px solid var(--border);border-radius:var(--radius-full);padding:3px;cursor:pointer;user-select:none}
.lang-opt{font-size:11px;font-weight:600;padding:5px 12px;border-radius:var(--radius-full);color:var(--text-muted);transition:all .25s}.lang-opt.active{color:var(--primary);background:var(--surface);box-shadow:var(--shadow-sm)}[data-theme="dark"] .lang-opt.active{background:var(--surface-alt)}
.btn{display:inline-flex;align-items:center;gap:8px;font-weight:600;font-size:13px;border-radius:var(--radius);padding:8px 18px;border:none;cursor:pointer;transition:all .2s;font-family:inherit}.btn-primary{background:var(--primary);color:#fff}.btn-primary:hover{background:var(--primary-hover)}
.mobile-btn{display:none;background:none;border:none;cursor:pointer;color:var(--text)}.mobile-btn svg{width:24px;height:24px}
.page-header{padding:48px 0 0;background:linear-gradient(180deg,var(--surface-alt),var(--surface))}
.page-title{font-size:32px;font-weight:700;color:var(--ink);margin-bottom:8px}.page-subtitle{font-size:15px;color:var(--text-secondary);margin-bottom:32px}
.search-bar{display:flex;gap:12px;margin-bottom:32px}.search-wrap{flex:1;position:relative}
.search-input{width:100%;padding:14px 16px 14px 48px;font-size:15px;font-family:inherit;color:var(--text);background:var(--card-bg);border:1.5px solid var(--border);border-radius:var(--radius);outline:none;transition:all .25s}
[dir="rtl"] .search-input{padding:14px 48px 14px 16px}.search-input::placeholder{color:var(--text-muted)}.search-input:focus{border-color:var(--primary);box-shadow:0 0 0 3px var(--primary-light)}
.search-icon{position:absolute;top:50%;transform:translateY(-50%);color:var(--text-muted);pointer-events:none}[dir="rtl"] .search-icon{right:16px}[dir="ltr"] .search-icon{left:16px}.search-icon svg{width:20px;height:20px}
.courses-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:24px;padding-bottom:80px}
.course-card{background:var(--card-bg);border:1px solid var(--border-light);border-radius:var(--radius-lg);overflow:hidden;transition:all .35s cubic-bezier(.25,.46,.45,.94);cursor:pointer}
.course-card:hover{transform:translateY(-6px);box-shadow:var(--shadow-xl);border-color:var(--primary)}
.course-thumb{width:100%;aspect-ratio:2.2/1;background:linear-gradient(135deg,var(--surface-blue),var(--surface-alt));display:flex;align-items:center;justify-content:center;font-size:56px;position:relative}
.course-badge{position:absolute;top:12px;padding:5px 14px;font-size:11px;font-weight:600;background:rgba(255,255,255,.9);color:var(--primary);border-radius:var(--radius-full)}[dir="rtl"] .course-badge{right:12px}[dir="ltr"] .course-badge{left:12px}[data-theme="dark"] .course-badge{background:rgba(15,26,46,.85)}
.course-lesson-count{position:absolute;bottom:12px;padding:5px 12px;font-size:11px;font-weight:600;background:rgba(0,0,0,.6);color:#fff;border-radius:var(--radius-full);backdrop-filter:blur(4px)}[dir="rtl"] .course-lesson-count{left:12px}[dir="ltr"] .course-lesson-count{right:12px}
.course-body{padding:20px}
.course-title{font-size:18px;font-weight:600;color:var(--ink);margin-bottom:8px;line-height:1.4}
.course-teacher{display:flex;align-items:center;gap:8px;font-size:13px;color:var(--text-secondary);margin-bottom:12px}
.course-teacher-av{width:24px;height:24px;border-radius:50%;background:var(--primary-light);color:var(--primary);display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700}
.course-desc{font-size:13px;color:var(--text-muted);line-height:1.5;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.course-footer{display:flex;align-items:center;justify-content:space-between;padding:16px 20px;border-top:1px solid var(--border-light)}
.course-price{display:flex;align-items:baseline;gap:6px}
.course-price-amount{font-size:22px;font-weight:700;color:var(--primary)}.course-price-cur{font-size:12px;color:var(--text-muted)}
.course-original{font-size:13px;color:var(--text-muted);text-decoration:line-through}
.course-buy{padding:8px 20px;font-size:13px;font-weight:600;background:var(--primary);color:#fff;border:none;border-radius:var(--radius);cursor:pointer;transition:all .2s;font-family:inherit}.course-buy:hover{background:var(--primary-hover)}
.footer{padding:32px 0;border-top:1px solid var(--border-light);text-align:center;font-size:13px;color:var(--text-muted)}
@media(max-width:768px){.nav-links{display:none}.mobile-btn{display:block}.courses-grid{grid-template-columns:1fr}.search-bar{flex-direction:column}.page-title{font-size:26px}}
</style>
</head>
<body data-lang="ar" data-theme="light">
<nav class="nav"><div class="nav-inner">
  <a href="/" class="nav-brand"><span class="ar-only">إدراك</span><span class="en-only">Idraak</span></a>
  <div class="nav-links"><a href="/courses" class="nav-link active"><span class="ar-only">الكورسات</span><span class="en-only">Courses</span></a><a href="/lessons" class="nav-link"><span class="ar-only">الدروس</span><span class="en-only">Lessons</span></a><a href="/login" class="nav-link"><span class="ar-only">تسجيل دخول</span><span class="en-only">Log in</span></a></div>
  <div class="nav-actions"><div class="theme-toggle" id="themeToggle"><div class="theme-knob is-light" id="themeKnob">☀️</div></div><div class="lang-toggle" id="langToggle"><span class="lang-opt active" data-l="ar">ع</span><span class="lang-opt" data-l="en">En</span></div><a href="/register" class="btn btn-primary"><span class="ar-only">حساب جديد</span><span class="en-only">Sign up</span></a><button class="mobile-btn" id="mobileOpen"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg></button></div>
</div></nav>

<div class="page-header"><div class="container">
  <h1 class="page-title"><span class="ar-only">الكورسات</span><span class="en-only">Courses</span></h1>
  <p class="page-subtitle"><span class="ar-only">حزم دروس بسعر مخفض. وفّر واتعلم أكتر.</span><span class="en-only">Lesson bundles at discounted prices. Save more, learn more.</span></p>
  <div class="search-bar"><div class="search-wrap"><span class="search-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg></span><input type="text" class="search-input" id="searchInput"></div></div>
</div></div>

<main><div class="container">
  <div class="courses-grid">
    @forelse ($courses as $course)
      <a href="{{ route('courses.show', $course) }}" class="course-card">
        <div class="course-thumb">
          @if ($course->thumbnail)
            <img src="{{ $course->thumbnail }}" alt="{{ $course->title_ar }}" style="width:100%;height:100%;object-fit:cover;border-radius:16px;">
          @else
            📚
          @endif

          <span class="course-badge">
            <span class="ar-only">{{ $course->category?->name_ar ?? 'عام' }}</span>
            <span class="en-only">{{ $course->category?->name_en ?? 'General' }}</span>
          </span>

          <span class="course-lesson-count">
            <span class="ar-only">{{ $course->lessons->count() }} دروس</span>
            <span class="en-only">{{ $course->lessons->count() }} lessons</span>
          </span>
        </div>

        <div class="course-body">
          <div class="course-title">
            <span class="ar-only">{{ $course->title_ar }}</span>
            <span class="en-only">{{ $course->title_en ?? $course->title_ar }}</span>
          </div>

          <div class="course-teacher">
            <div class="course-teacher-av">{{ mb_substr($course->teacher?->name ?? 'م', 0, 1) }}</div>
            <span>{{ $course->teacher?->name ?? 'مدرس إدراك' }}</span>
          </div>

          <div class="course-desc">
            <span class="ar-only">{{ $course->description_ar }}</span>
            <span class="en-only">{{ $course->description_en ?? $course->description_ar }}</span>
          </div>
        </div>

        <div class="course-footer">
          <div class="course-price">
            <span class="course-price-amount">{{ number_format($course->price, 0) }}</span>
            <span class="course-price-cur">
              <span class="ar-only">ج.م</span>
              <span class="en-only">EGP</span>
            </span>

            @if ($course->original_price)
              <span class="course-original">{{ number_format($course->original_price, 0) }}</span>
            @endif
          </div>

          <span class="course-buy">
            <span class="ar-only">تفاصيل</span>
            <span class="en-only">Details</span>
          </span>
        </div>
      </a>
    @empty
      <div class="course-card" style="padding:32px;text-align:center;grid-column:1/-1;">
        <div class="course-title">
          <span class="ar-only">لا توجد كورسات متاحة حاليًا</span>
          <span class="en-only">No courses available right now</span>
        </div>
      </div>
    @endforelse
  </div>
</div></main>
<footer class="footer"><div class="container"><span class="ar-only">© ٢٠٢٦ إدراك. كل الحقوق محفوظة.</span><span class="en-only">© 2026 Idraak. All rights reserved.</span></div></footer>
<script>
(function(){const $=s=>document.querySelector(s),$$=s=>document.querySelectorAll(s);let lang="ar",theme="light";
function setTheme(t){theme=t;document.body.setAttribute("data-theme",t);$$(".theme-knob").forEach(k=>{k.className="theme-knob "+(t==="dark"?"is-dark":"is-light");k.textContent=t==="dark"?"🌙":"☀️"});}
$("#themeToggle").addEventListener("click",()=>setTheme(theme==="light"?"dark":"light"));
function setLang(l){lang=l;document.documentElement.lang=l==="ar"?"ar":"en";document.documentElement.dir=l==="ar"?"rtl":"ltr";document.body.setAttribute("data-lang",l);document.body.style.fontFamily=l==="ar"?"var(--font-ar)":"var(--font-en)";$$(".lang-opt").forEach(o=>o.classList.toggle("active",o.dataset.l===l));$("#searchInput").placeholder=l==="ar"?"ابحث عن كورس...":"Search courses...";}
$("#langToggle").addEventListener("click",()=>setLang(lang==="ar"?"en":"ar"));setLang("ar");
})();
</script>
</body></html>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>{{ $course->title_ar ?? 'تفاصيل الكورس' }} | إدراك</title>
<link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
*,*::before,*::after{margin:0;padding:0;box-sizing:border-box}html{scroll-behavior:smooth}
:root{--ink:#0A1628;--primary:#1E6FD9;--primary-hover:#1559B2;--primary-light:#E8F1FD;--surface:#F7F9FC;--surface-alt:#EEF2F9;--surface-blue:#E4ECF7;--text:#1E293B;--text-secondary:#546580;--text-muted:#8696AD;--border:#D4DEE8;--border-light:#E2EAF2;--card-bg:#FFFFFF;--radius:12px;--radius-lg:20px;--radius-full:9999px;--shadow-sm:0 1px 3px rgba(10,22,40,.05);--shadow-md:0 4px 12px rgba(10,22,40,.06),0 1px 3px rgba(10,22,40,.04);--shadow-lg:0 12px 32px rgba(10,22,40,.08);--font-ar:'IBM Plex Sans Arabic',system-ui,sans-serif;--font-en:'Inter',system-ui,sans-serif;--nav-bg:rgba(247,249,252,.88);--success:#16A34A;--success-light:#F0FDF4;--error:#DC2626;--error-light:#FEF2F2}
[data-theme="dark"]{--ink:#F1F5F9;--primary:#60A5FA;--primary-hover:#93C5FD;--primary-light:rgba(96,165,250,.1);--surface:#0B1120;--surface-alt:#111827;--surface-blue:#0F1A2E;--text:#E2E8F0;--text-secondary:#94A3B8;--text-muted:#64748B;--border:#1E293B;--border-light:#1E293B;--card-bg:#151F32;--shadow-sm:0 1px 2px rgba(0,0,0,.2);--shadow-md:0 4px 6px rgba(0,0,0,.3);--shadow-lg:0 10px 25px rgba(0,0,0,.4);--nav-bg:rgba(11,17,32,.92);--success:#4ADE80;--success-light:rgba(74,222,128,.1);--error:#F87171;--error-light:rgba(248,113,113,.1)}
body{background:var(--surface);color:var(--text);line-height:1.6;font-family:var(--font-ar);transition:background .4s,color .4s}a{text-decoration:none;color:inherit}
[data-lang="ar"] .en-only{display:none!important}[data-lang="en"] .ar-only{display:none!important}
.container{max-width:1200px;margin:0 auto;padding:0 24px}
.nav{position:sticky;top:0;z-index:100;padding:14px 0;background:var(--nav-bg);backdrop-filter:blur(12px);border-bottom:1px solid var(--border-light)}
.nav-inner{display:flex;align-items:center;justify-content:space-between;max-width:1200px;margin:0 auto;padding:0 24px}
.nav-brand{font-size:22px;font-weight:700;color:var(--ink)}.nav-links{display:flex;gap:28px}.nav-link{font-size:14px;font-weight:500;color:var(--text-secondary);transition:color .2s}.nav-link:hover,.nav-link.active{color:var(--primary);font-weight:600}
.nav-actions{display:flex;align-items:center;gap:10px}
.theme-toggle{width:52px;height:28px;border-radius:14px;background:var(--border);border:1.5px solid var(--border);cursor:pointer;position:relative;transition:all .35s;flex-shrink:0}[data-theme="dark"] .theme-toggle{background:#1E3A5F;border-color:#2D4A6F}
.theme-knob{position:absolute;top:2px;width:22px;height:22px;border-radius:50%;background:#fff;box-shadow:0 1px 4px rgba(0,0,0,.18);transition:all .35s cubic-bezier(.68,-.15,.265,1.35);display:flex;align-items:center;justify-content:center;font-size:11px}.theme-knob.is-light{left:3px}.theme-knob.is-dark{left:25px;background:#1E3A5F}
.lang-toggle{display:flex;background:var(--card-bg);border:1px solid var(--border);border-radius:var(--radius-full);padding:3px;cursor:pointer;user-select:none}
.lang-opt{font-size:11px;font-weight:600;padding:5px 12px;border-radius:var(--radius-full);color:var(--text-muted);transition:all .25s}.lang-opt.active{color:var(--primary);background:var(--surface);box-shadow:var(--shadow-sm)}
.btn-nav{display:inline-flex;align-items:center;gap:6px;font-weight:600;font-size:13px;border-radius:var(--radius);padding:8px 18px;border:none;cursor:pointer;transition:all .2s;font-family:inherit;background:var(--primary);color:#fff}.btn-nav:hover{background:var(--primary-hover)}
.mobile-btn{display:none;background:none;border:none;cursor:pointer;color:var(--text)}.mobile-btn svg{width:24px;height:24px}
.breadcrumb{padding:20px 0;font-size:13px;color:var(--text-muted);display:flex;align-items:center;gap:8px;flex-wrap:wrap}.breadcrumb a{color:var(--text-secondary);transition:color .2s}.breadcrumb a:hover{color:var(--primary)}.breadcrumb svg{width:14px;height:14px;opacity:.5}[dir="rtl"] .breadcrumb svg{transform:scaleX(-1)}
.course-hero{background:var(--surface-alt);padding:40px 0 48px;margin-bottom:40px;border-bottom:1px solid var(--border-light)}
.course-hero-inner{display:grid;grid-template-columns:1fr 380px;gap:40px;align-items:start}
.course-meta{display:flex;align-items:center;gap:12px;margin-bottom:12px;flex-wrap:wrap}
.meta-badge{padding:4px 14px;font-size:12px;font-weight:600;border-radius:var(--radius-full);background:var(--primary-light);color:var(--primary)}
.course-title-main{font-size:clamp(24px,3.5vw,32px);font-weight:700;color:var(--ink);line-height:1.3;margin-bottom:16px}
.course-desc-hero{font-size:15px;color:var(--text-secondary);line-height:1.7;margin-bottom:20px;white-space:pre-line}
.teacher-row{display:flex;align-items:center;gap:12px}
.teacher-av{width:40px;height:40px;border-radius:50%;background:linear-gradient(135deg,var(--primary-light),var(--surface-blue));color:var(--primary);display:flex;align-items:center;justify-content:center;font-weight:700}
.teacher-name{font-size:14px;font-weight:600;color:var(--ink)}.teacher-label{font-size:12px;color:var(--text-muted)}
.purchase-card{background:var(--card-bg);border:1px solid var(--border-light);border-radius:var(--radius-lg);padding:28px;box-shadow:var(--shadow-md);position:sticky;top:80px}
.price-row{display:flex;align-items:baseline;gap:10px;margin-bottom:6px}
.price-big{font-size:36px;font-weight:700;color:var(--primary);line-height:1}.price-cur{font-size:14px;color:var(--text-muted)}
.price-original{font-size:16px;color:var(--text-muted);text-decoration:line-through}
.price-save{font-size:13px;color:var(--success);font-weight:600;margin-bottom:20px}
.buy-btn{width:100%;padding:15px;font-size:16px;font-weight:700;font-family:inherit;color:#fff;background:var(--primary);border:none;border-radius:var(--radius);cursor:pointer;transition:all .25s;box-shadow:0 2px 8px rgba(30,111,217,.3);display:flex;align-items:center;justify-content:center;gap:8px}
.buy-btn:hover{background:var(--primary-hover);transform:translateY(-2px)}
.watch-btn{width:100%;padding:15px;font-size:16px;font-weight:700;font-family:inherit;color:#fff;background:var(--success);border:none;border-radius:var(--radius);cursor:pointer;transition:all .25s;display:flex;align-items:center;justify-content:center;gap:8px}
.purchase-info{margin-top:20px;display:flex;flex-direction:column;gap:10px}
.purchase-info-row{display:flex;align-items:center;gap:10px;font-size:13px;color:var(--text-secondary)}.purchase-info-row svg{width:18px;height:18px;color:var(--text-muted);flex-shrink:0}
.payment-methods{margin-top:16px;padding-top:16px;border-top:1px solid var(--border-light);text-align:center}
.payment-label{font-size:12px;color:var(--text-muted);margin-bottom:8px}.payment-icons{display:flex;justify-content:center;gap:12px}
.payment-icon{padding:4px 12px;border-radius:6px;background:var(--surface-alt);border:1px solid var(--border-light);font-size:11px;font-weight:600;color:var(--text-secondary)}
.alert-success{background:var(--success-light);color:var(--success);border:1px solid rgba(22,163,74,.25);padding:12px 14px;border-radius:12px;font-size:14px;margin-bottom:18px;font-weight:600;text-align:center}
.alert-error{background:var(--error-light);color:var(--error);border:1px solid rgba(220,38,38,.25);padding:12px 14px;border-radius:12px;font-size:14px;margin-bottom:18px;font-weight:600;text-align:center}
.section-title{font-size:20px;font-weight:700;color:var(--ink);margin-bottom:20px}
.lessons-list{background:var(--card-bg);border:1px solid var(--border-light);border-radius:var(--radius-lg);overflow:hidden;margin-bottom:40px}
.lesson-list-item{display:flex;align-items:center;gap:16px;padding:18px 24px;border-bottom:1px solid var(--border-light);transition:background .2s}
.lesson-list-item:last-child{border-bottom:none}.lesson-list-item:hover{background:var(--surface-alt)}
.lesson-num{width:32px;height:32px;border-radius:50%;background:var(--surface-alt);color:var(--text-muted);display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:700;flex-shrink:0}
.lesson-list-info{flex:1}.lesson-list-title{font-size:14px;font-weight:600;color:var(--ink)}.lesson-list-dur{font-size:12px;color:var(--text-muted);margin-top:2px}
.lesson-list-price{font-size:14px;font-weight:600;color:var(--primary)}
.owned-badge{padding:3px 10px;border-radius:var(--radius-full);font-size:11px;font-weight:600;background:var(--success-light);color:var(--success)}
.lock-icon{color:var(--text-muted)}.lock-icon svg{width:16px;height:16px}
.empty-state{background:var(--card-bg);border:1px dashed var(--border);border-radius:var(--radius-lg);padding:32px;text-align:center;color:var(--text-muted)}
.footer{padding:32px 0;border-top:1px solid var(--border-light);text-align:center;font-size:13px;color:var(--text-muted)}
@media(max-width:900px){.course-hero-inner{grid-template-columns:1fr}.purchase-card{position:static}.payment-methods{display:block}}
@media(max-width:768px){.nav-links{display:none}.mobile-btn{display:block}.course-title-main{font-size:24px}.course-hero{padding:28px 0}.lesson-list-item{padding:16px;gap:12px}.lesson-list-price{display:none}}
</style>
</head>

@php
    $courseTitleAr = $course->title_ar ?? 'تفاصيل الكورس';
    $courseTitleEn = $course->title_en ?? $courseTitleAr;
    $courseDescAr = $course->description_ar ?? 'لا يوجد وصف متاح لهذا الكورس حالياً.';
    $courseDescEn = $course->description_en ?? $courseDescAr;
    $categoryNameAr = optional($course->category)->name_ar ?? 'عام';
    $categoryNameEn = optional($course->category)->name_en ?? $categoryNameAr;
    $teacherName = optional($course->teacher)->name ?? 'مدرس إدراك';
    $teacherInitial = mb_substr($teacherName, 0, 1);
    $lessonsCount = $course->lessons->count();
    $totalMinutes = $course->lessons->sum('duration_minutes');
    $price = number_format((float) $course->price, 0);
    $originalPrice = $course->original_price ? number_format((float) $course->original_price, 0) : null;
    $discount = method_exists($course, 'discount') ? $course->discount() : 0;
@endphp

<body data-lang="ar" data-theme="light">
<nav class="nav">
  <div class="nav-inner">
    <a href="/" class="nav-brand"><span class="ar-only">إدراك</span><span class="en-only">Idraak</span></a>
    <div class="nav-links">
      <a href="/courses" class="nav-link active"><span class="ar-only">الكورسات</span><span class="en-only">Courses</span></a>
      <a href="/lessons" class="nav-link"><span class="ar-only">الدروس</span><span class="en-only">Lessons</span></a>
      @auth
        <a href="/dashboard" class="nav-link"><span class="ar-only">لوحتي</span><span class="en-only">Dashboard</span></a>
      @else
        <a href="/login" class="nav-link"><span class="ar-only">تسجيل دخول</span><span class="en-only">Log in</span></a>
      @endauth
    </div>
    <div class="nav-actions">
      <div class="theme-toggle" id="themeToggle"><div class="theme-knob is-light" id="themeKnob">☀️</div></div>
      <div class="lang-toggle" id="langToggle"><span class="lang-opt active" data-l="ar">ع</span><span class="lang-opt" data-l="en">En</span></div>
      @guest
        <a href="/register" class="btn-nav"><span class="ar-only">حساب جديد</span><span class="en-only">Sign up</span></a>
      @endguest
      <button class="mobile-btn"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg></button>
    </div>
  </div>
</nav>

<div class="container">
  <div class="breadcrumb">
    <a href="/"><span class="ar-only">الرئيسية</span><span class="en-only">Home</span></a>
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="9,18 15,12 9,6"/></svg>
    <a href="/courses"><span class="ar-only">الكورسات</span><span class="en-only">Courses</span></a>
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="9,18 15,12 9,6"/></svg>
    <span><span class="ar-only">{{ $courseTitleAr }}</span><span class="en-only">{{ $courseTitleEn }}</span></span>
  </div>
</div>

<div class="course-hero">
  <div class="container">
    <div class="course-hero-inner">
      <div>
        <div class="course-meta">
          <span class="meta-badge"><span class="ar-only">{{ $categoryNameAr }}</span><span class="en-only">{{ $categoryNameEn }}</span></span>
          <span style="font-size:13px;color:var(--text-muted)">
            <span class="ar-only">{{ $lessonsCount }} دروس</span>
            <span class="en-only">{{ $lessonsCount }} lessons</span>
          </span>
          <span style="font-size:13px;color:var(--text-muted)">
            <span class="ar-only">{{ $totalMinutes }} دقيقة</span>
            <span class="en-only">{{ $totalMinutes }} min</span>
          </span>
        </div>

        <h1 class="course-title-main">
          <span class="ar-only">{{ $courseTitleAr }}</span>
          <span class="en-only">{{ $courseTitleEn }}</span>
        </h1>

        <p class="course-desc-hero">
          <span class="ar-only">{{ $courseDescAr }}</span>
          <span class="en-only">{{ $courseDescEn }}</span>
        </p>

        <div class="teacher-row">
          <div class="teacher-av">{{ $teacherInitial }}</div>
          <div>
            <div class="teacher-name">{{ $teacherName }}</div>
            <div class="teacher-label">
              <span class="ar-only">مدرس الكورس</span>
              <span class="en-only">Course instructor</span>
            </div>
          </div>
        </div>
      </div>

      <div class="purchase-card">
        @if (session('success'))
          <div class="alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
          <div class="alert-error">{{ $errors->first() }}</div>
        @endif

        <div class="price-row">
          <span class="price-big">{{ $price }}</span>
          <span class="price-cur"><span class="ar-only">ج.م</span><span class="en-only">EGP</span></span>
          @if($originalPrice)
            <span class="price-original">{{ $originalPrice }}</span>
          @endif
        </div>

        @if($discount > 0)
          <div class="price-save">
            <span class="ar-only">وفّر {{ number_format((float)($course->original_price - $course->price), 0) }} جنيه ({{ $discount }}٪ خصم)</span>
            <span class="en-only">Save {{ number_format((float)($course->original_price - $course->price), 0) }} EGP ({{ $discount }}% off)</span>
          </div>
        @endif

        @if ($owned)
  <a href="{{ route('dashboard') }}" class="watch-btn">
    <span class="ar-only">أنت مشترك — اذهب للوحة التحكم</span>
    <span class="en-only">Owned — go to dashboard</span>
  </a>
@elseif($pending)
  <a href="{{ route('payments') }}" class="watch-btn" style="background:#f59e0b">
    <span class="ar-only">طلبك قيد المراجعة — تابع المدفوعات</span>
    <span class="en-only">Payment pending — view payments</span>
  </a>
@else
  @auth
    <form method="POST" action="{{ route('courses.purchase', $course) }}">
      @csrf
      <button type="submit" class="buy-btn">
        <span class="ar-only">ادفع يدويًا وفعّل الكورس</span>
        <span class="en-only">Pay manually and unlock course</span>
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12,5 19,12 12,19"/></svg>
      </button>
    </form>
  @endauth

  @guest
    <a href="{{ route('login') }}" class="buy-btn">
      <span class="ar-only">سجّل دخول للشراء</span>
      <span class="en-only">Log in to buy</span>
    </a>
  @endguest
@endif

        <div class="purchase-info">
          <div class="purchase-info-row"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><polygon points="13,2 3,14 12,14 11,22 21,10 12,10"/></svg><span><span class="ar-only">الوصول يتم بعد موافقة الإدارة
</span><span class="en-only">Instant access after purchase</span></span></div>
          <div class="purchase-info-row"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg><span><span class="ar-only">الدفع يدوي وإثبات التحويل يُرسل عبر واتساب</span><span class="en-only">Demo purchase inside the project</span></span></div>
        </div>

        <div class="payment-methods">
          <div class="payment-label"><span class="ar-only">طرق الدفع</span><span class="en-only">Payment methods</span></div>
          <div class="payment-icons"><span class="payment-icon">InstaPay</span><span class="payment-icon"><span class="ar-only">محفظة</span><span class="en-only">Wallet</span></span><span class="payment-icon">Visa</span></div>
        </div>
      </div>
    </div>
  </div>
</div>

<main>
  <div class="container">
    <h2 class="section-title"><span class="ar-only">محتوى الكورس</span><span class="en-only">Course Content</span></h2>

    @if($course->lessons->count())
      <div class="lessons-list">
        @foreach($course->lessons as $lesson)
          @php
            $lessonOwned = $owned || $lesson->isOwnedBy(auth()->user());
            $lessonTitleAr = $lesson->title_ar ?? 'درس بدون عنوان';
            $lessonTitleEn = $lesson->title_en ?? $lessonTitleAr;
          @endphp

          <a href="{{ route('lessons.show', $lesson) }}" class="lesson-list-item">
            <div class="lesson-num">{{ $loop->iteration }}</div>

            <div class="lesson-list-info">
              <div class="lesson-list-title">
                <span class="ar-only">{{ $lessonTitleAr }}</span>
                <span class="en-only">{{ $lessonTitleEn }}</span>
              </div>
              <div class="lesson-list-dur">
                <span class="ar-only">{{ $lesson->duration_minutes ?? 0 }} دقيقة</span>
                <span class="en-only">{{ $lesson->duration_minutes ?? 0 }} min</span>
              </div>
            </div>

            <div class="lesson-list-price">{{ number_format((float) $lesson->price, 0) }} ج.م</div>

            @if($lessonOwned)
              <span class="owned-badge"><span class="ar-only">متاح</span><span class="en-only">Owned</span></span>
            @else
              <span class="lock-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg></span>
            @endif
          </a>
        @endforeach
      </div>
    @else
      <div class="empty-state">
        <span class="ar-only">لا توجد دروس منشورة داخل هذا الكورس حاليًا.</span>
        <span class="en-only">No published lessons are available in this course yet.</span>
      </div>
    @endif
  </div>
</main>

<footer class="footer"><div class="container"><span class="ar-only">© ٢٠٢٦ إدراك</span><span class="en-only">© 2026 Idraak</span></div></footer>

<script>
(function(){
  const $=s=>document.querySelector(s),$$=s=>document.querySelectorAll(s);
  let lang="ar",theme="light";

  function setTheme(t){
    theme=t;
    document.body.setAttribute("data-theme",t);
    $$(".theme-knob").forEach(k=>{
      k.className="theme-knob "+(t==="dark"?"is-dark":"is-light");
      k.textContent=t==="dark"?"🌙":"☀️";
    });
  }

  if($("#themeToggle")){
    $("#themeToggle").addEventListener("click",()=>setTheme(theme==="light"?"dark":"light"));
  }

  function setLang(l){
    lang=l;
    document.documentElement.lang=l==="ar"?"ar":"en";
    document.documentElement.dir=l==="ar"?"rtl":"ltr";
    document.body.setAttribute("data-lang",l);
    document.body.style.fontFamily=l==="ar"?"var(--font-ar)":"var(--font-en)";
    $$(".lang-opt").forEach(o=>o.classList.toggle("active",o.dataset.l===l));
  }

  if($("#langToggle")){
    $("#langToggle").addEventListener("click",()=>setLang(lang==="ar"?"en":"ar"));
  }
})();
</script>
</body>
</html>

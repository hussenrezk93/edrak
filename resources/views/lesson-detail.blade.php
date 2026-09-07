<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>{{ $lesson->title_ar ?? 'تفاصيل الدرس' }} | إدراك</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
  <style>
    *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
    html { scroll-behavior: smooth; }
    :root {
      --ink: #0A1628; --primary: #1E6FD9; --primary-hover: #1559B2;
      --primary-light: #E8F1FD; --surface: #F7F9FC; --surface-alt: #EEF2F9;
      --surface-blue: #E4ECF7; --text: #1E293B; --text-secondary: #546580;
      --text-muted: #8696AD; --border: #D4DEE8; --border-light: #E2EAF2;
      --card-bg: #FFFFFF; --radius: 12px; --radius-lg: 20px; --radius-full: 9999px;
      --shadow-sm: 0 1px 3px rgba(10,22,40,0.05);
      --shadow-md: 0 4px 12px rgba(10,22,40,0.06), 0 1px 3px rgba(10,22,40,0.04);
      --shadow-lg: 0 12px 32px rgba(10,22,40,0.08), 0 4px 8px rgba(10,22,40,0.04);
      --shadow-xl: 0 20px 48px rgba(30,111,217,0.12), 0 8px 16px rgba(10,22,40,0.06);
      --font-ar: 'IBM Plex Sans Arabic', 'Noto Sans Arabic', system-ui, sans-serif;
      --font-en: 'Inter', system-ui, sans-serif;
      --nav-bg: rgba(247,249,252,0.88);
      --success: #16A34A; --success-light: #F0FDF4;
      --error:#DC2626; --error-light:#FEF2F2;
    }
    [data-theme="dark"] {
      --ink: #F1F5F9; --primary: #60A5FA; --primary-hover: #93C5FD;
      --primary-light: rgba(96,165,250,0.1);
      --surface: #0B1120; --surface-alt: #111827; --surface-blue: #0F1A2E;
      --text: #E2E8F0; --text-secondary: #94A3B8; --text-muted: #64748B;
      --border: #1E293B; --border-light: #1E293B; --card-bg: #151F32;
      --shadow-sm: 0 1px 2px rgba(0,0,0,0.2); --shadow-md: 0 4px 6px rgba(0,0,0,0.3);
      --shadow-lg: 0 10px 25px rgba(0,0,0,0.4); --shadow-xl: 0 20px 48px rgba(0,0,0,0.4);
      --nav-bg: rgba(11,17,32,0.92);
      --success: #4ADE80; --success-light: rgba(74,222,128,0.1);
      --error:#F87171; --error-light:rgba(248,113,113,.1);
    }
    body { background: var(--surface); color: var(--text); line-height: 1.6; font-family: var(--font-ar); transition: background 0.4s ease, color 0.4s ease; }
    a { text-decoration: none; color: inherit; }
    [data-lang="ar"] .en-only { display: none !important; }
    [data-lang="en"] .ar-only { display: none !important; }
    .container { max-width: 1200px; margin: 0 auto; padding: 0 24px; }

    .nav { position: sticky; top: 0; z-index: 100; padding: 14px 0; background: var(--nav-bg); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); border-bottom: 1px solid var(--border-light); }
    .nav-inner { display: flex; align-items: center; justify-content: space-between; max-width: 1200px; margin: 0 auto; padding: 0 24px; }
    .nav-brand { font-size: 22px; font-weight: 700; color: var(--ink); }
    .nav-links { display: flex; align-items: center; gap: 28px; }
    .nav-link { font-size: 14px; font-weight: 500; color: var(--text-secondary); transition: color 0.2s; }
    .nav-link:hover, .nav-link.active { color: var(--primary); font-weight: 600; }
    .nav-actions { display: flex; align-items: center; gap: 10px; }
    .theme-toggle { width: 52px; height: 28px; border-radius: 14px; background: var(--border); border: 1.5px solid var(--border); cursor: pointer; position: relative; transition: all 0.35s; flex-shrink: 0; }
    [data-theme="dark"] .theme-toggle { background: #1E3A5F; border-color: #2D4A6F; }
    .theme-knob { position: absolute; top: 2px; width: 22px; height: 22px; border-radius: 50%; background: white; box-shadow: 0 1px 4px rgba(0,0,0,0.18); transition: all 0.35s cubic-bezier(0.68,-0.15,0.265,1.35); display: flex; align-items: center; justify-content: center; font-size: 11px; }
    .theme-knob.is-light { left: 3px; }
    .theme-knob.is-dark { left: 25px; background: #1E3A5F; }
    .lang-toggle { display: flex; background: var(--card-bg); border: 1px solid var(--border); border-radius: var(--radius-full); padding: 3px; cursor: pointer; user-select: none; }
    .lang-opt { font-size: 11px; font-weight: 600; padding: 5px 12px; border-radius: var(--radius-full); transition: all 0.25s; color: var(--text-muted); }
    .lang-opt.active { color: var(--primary); background: var(--surface); box-shadow: var(--shadow-sm); }
    [data-theme="dark"] .lang-opt.active { background: var(--surface-alt); }
    .btn-nav { display: inline-flex; align-items: center; gap: 6px; font-weight: 600; font-size: 13px; border-radius: var(--radius); padding: 8px 18px; border: none; cursor: pointer; transition: all 0.2s; font-family: inherit; background: var(--primary); color: white; }
    .btn-nav:hover { background: var(--primary-hover); }
    .mobile-btn { display: none; background: none; border: none; cursor: pointer; color: var(--text); }
    .mobile-btn svg { width: 24px; height: 24px; }

    .breadcrumb {
      padding: 20px 0; font-size: 13px; color: var(--text-muted);
      display: flex; align-items: center; gap: 8px; flex-wrap:wrap;
    }
    .breadcrumb a { color: var(--text-secondary); transition: color 0.2s; }
    .breadcrumb a:hover { color: var(--primary); }
    .breadcrumb svg { width: 14px; height: 14px; opacity: 0.5; }
    [dir="rtl"] .breadcrumb svg { transform: scaleX(-1); }

    .lesson-layout {
      display: grid;
      grid-template-columns: 1fr 380px;
      gap: 40px;
      padding-bottom: 80px;
    }

    .video-container {
      width: 100%; aspect-ratio: 16/9;
      border-radius: var(--radius-lg);
      overflow: hidden; position: relative;
      background: #0A1628;
      box-shadow: var(--shadow-lg);
    }
    .video-locked {
      width: 100%; height: 100%;
      display: flex; flex-direction: column;
      align-items: center; justify-content: center;
      background: linear-gradient(135deg, #0A1628, #132B4D);
      color: white; text-align: center; padding: 40px;
    }
    .video-lock-icon {
      width: 72px; height: 72px; border-radius: 50%;
      background: rgba(255,255,255,0.08);
      border: 2px solid rgba(255,255,255,0.15);
      display: flex; align-items: center; justify-content: center;
      margin-bottom: 20px;
    }
    .video-lock-icon svg { width: 32px; height: 32px; color: rgba(255,255,255,0.6); }
    .video-lock-title { font-size: 18px; font-weight: 600; margin-bottom: 8px; }
    .video-lock-text { font-size: 14px; color: rgba(255,255,255,0.5); }
    .video-unlocked { display: block; width: 100%; height: 100%; }
    .video-unlocked iframe { width: 100%; height: 100%; border: none; }
    .video-placeholder{width:100%;height:100%;display:flex;flex-direction:column;align-items:center;justify-content:center;color:white;text-align:center;padding:30px;background:linear-gradient(135deg,#0A1628,#173B69)}
    .video-placeholder-title{font-size:18px;font-weight:700;margin-bottom:8px}
    .video-placeholder-text{font-size:14px;color:rgba(255,255,255,.65)}

    .lesson-meta {
      display: flex; align-items: center; gap: 12px;
      margin: 24px 0 12px; flex-wrap: wrap;
    }
    .meta-badge {
      padding: 4px 14px; font-size: 12px; font-weight: 600;
      border-radius: var(--radius-full);
      background: var(--primary-light); color: var(--primary);
    }
    .meta-dot { width: 4px; height: 4px; border-radius: 50%; background: var(--border); }

    .lesson-title-main {
      font-size: clamp(24px, 3.5vw, 32px); font-weight: 700;
      color: var(--ink); line-height: 1.3; margin-bottom: 16px;
    }

    .teacher-row {
      display: flex; align-items: center; gap: 12px;
      padding: 16px 0; border-bottom: 1px solid var(--border-light);
      margin-bottom: 32px;
    }
    .teacher-avatar {
      width: 44px; height: 44px; border-radius: 50%;
      background: linear-gradient(135deg, var(--primary-light), var(--surface-blue));
      color: var(--primary); display: flex; align-items: center; justify-content: center;
      font-weight: 700; font-size: 18px;
    }
    .teacher-name { font-size: 15px; font-weight: 600; color: var(--ink); }
    .teacher-label { font-size: 12px; color: var(--text-muted); }

    .section-heading {
      font-size: 18px; font-weight: 700; color: var(--ink);
      margin-bottom: 12px;
    }
    .lesson-description {
      font-size: 15px; color: var(--text-secondary); line-height: 1.8;
      margin-bottom: 40px; white-space: pre-line;
    }

    .learn-list { list-style: none; margin-bottom: 40px; }
    .learn-item {
      display: flex; align-items: flex-start; gap: 12px;
      padding: 10px 0; font-size: 14px; color: var(--text-secondary);
    }
    .learn-check {
      width: 22px; height: 22px; border-radius: 50%;
      background: var(--success-light); color: var(--success);
      display: flex; align-items: center; justify-content: center;
      flex-shrink: 0; margin-top: 1px;
    }
    .learn-check svg { width: 12px; height: 12px; }

    .sidebar { position: sticky; top: 80px; }
    .purchase-card {
      background: var(--card-bg);
      border: 1px solid var(--border-light);
      border-radius: var(--radius-lg);
      padding: 32px;
      box-shadow: var(--shadow-md);
    }
    .price-display {
      display: flex; align-items: baseline; gap: 8px;
      margin-bottom: 24px;
    }
    .price-amount {
      font-size: 40px; font-weight: 700; color: var(--primary);
      line-height: 1;
    }
    .price-currency { font-size: 16px; color: var(--text-muted); font-weight: 500; }

    .buy-btn {
      width: 100%; padding: 16px; font-size: 16px; font-weight: 700;
      font-family: inherit; color: white; background: var(--primary);
      border: none; border-radius: var(--radius); cursor: pointer;
      transition: all 0.25s;
      box-shadow: 0 2px 8px rgba(30,111,217,0.3);
      display: flex; align-items: center; justify-content: center; gap: 8px;
    }
    .buy-btn:hover { background: var(--primary-hover); transform: translateY(-2px); box-shadow: 0 6px 20px rgba(30,111,217,0.3); }
    .buy-btn:active { transform: translateY(0); }

    .watch-btn {
      width: 100%; padding: 16px; font-size: 16px; font-weight: 700;
      font-family: inherit; color: white; background: var(--success);
      border: none; border-radius: var(--radius); cursor: pointer;
      transition: all 0.25s;
      display: flex; align-items: center; justify-content: center; gap: 8px;
    }
    .watch-btn:hover { opacity: 0.9; }

    .purchase-info {
      margin-top: 24px; display: flex; flex-direction: column; gap: 14px;
    }
    .purchase-info-row {
      display: flex; align-items: center; gap: 10px;
      font-size: 13px; color: var(--text-secondary);
    }
    .purchase-info-row svg { width: 18px; height: 18px; color: var(--text-muted); flex-shrink: 0; }

    .payment-methods {
      margin-top: 20px; padding-top: 20px; border-top: 1px solid var(--border-light);
      text-align: center;
    }
    .payment-label { font-size: 12px; color: var(--text-muted); margin-bottom: 10px; }
    .payment-icons { display: flex; justify-content: center; gap: 16px; }
    .payment-icon {
      padding: 6px 14px; border-radius: 8px;
      background: var(--surface-alt); border: 1px solid var(--border-light);
      font-size: 11px; font-weight: 600; color: var(--text-secondary);
    }
    .course-link-box{margin-top:16px;padding:14px;border-radius:var(--radius);background:var(--surface-alt);border:1px solid var(--border-light);font-size:13px;color:var(--text-secondary)}
    .course-link-box a{color:var(--primary);font-weight:700}
    .alert-success{background:var(--success-light);color:var(--success);border:1px solid rgba(22,163,74,.25);padding:12px 14px;border-radius:12px;font-size:14px;margin-bottom:18px;font-weight:600;text-align:center}
    .alert-error{background:var(--error-light);color:var(--error);border:1px solid rgba(220,38,38,.25);padding:12px 14px;border-radius:12px;font-size:14px;margin-bottom:18px;font-weight:600;text-align:center}
    .footer { padding: 32px 0; border-top: 1px solid var(--border-light); text-align: center; font-size: 13px; color: var(--text-muted); }

    @media (max-width: 900px) {
      .lesson-layout { grid-template-columns: 1fr; }
      .sidebar { position: static; }
      .purchase-card { position: static; }
    }
    @media (max-width: 768px) {
      .nav-links { display: none; }
      .mobile-btn { display: block; }
      .lesson-title-main { font-size: 24px; }
    }
  </style>
</head>

@php
    $lessonTitleAr = $lesson->title_ar ?? 'تفاصيل الدرس';
    $lessonTitleEn = $lesson->title_en ?? $lessonTitleAr;
    $lessonDescAr = $lesson->description_ar ?? 'لا يوجد وصف متاح لهذا الدرس حالياً.';
    $lessonDescEn = $lesson->description_en ?? $lessonDescAr;
    $categoryNameAr = optional($lesson->category)->name_ar ?? 'عام';
    $categoryNameEn = optional($lesson->category)->name_en ?? $categoryNameAr;
    $teacherName = optional($lesson->teacher)->name ?? 'مدرس إدراك';
    $teacherInitial = mb_substr($teacherName, 0, 1);
    $levelMapAr = [
        'beginner' => 'مبتدئ',
        'intermediate' => 'متوسط',
        'advanced' => 'متقدم',
    ];
    $levelMapEn = [
        'beginner' => 'Beginner',
        'intermediate' => 'Intermediate',
        'advanced' => 'Advanced',
    ];
    $levelAr = $levelMapAr[$lesson->level] ?? ($lesson->level ?? 'عام');
    $levelEn = $levelMapEn[$lesson->level] ?? ($lesson->level ?? 'General');
    $price = number_format((float) $lesson->price, 0);
    $duration = $lesson->duration_minutes ?? 0;
    $accessDays = $lesson->access_days ?? 365;

    $videoUrl = trim($lesson->video_url ?? '');
    $videoType = 'none';
    $videoEmbedUrl = null;

    if ($videoUrl !== '') {
        if (preg_match('/youtu\.be\/([A-Za-z0-9_-]+)/', $videoUrl, $m)) {
            $videoType = 'iframe';
            $videoEmbedUrl = 'https://www.youtube.com/embed/' . $m[1];
        } elseif (preg_match('/youtube\.com\/watch\?v=([A-Za-z0-9_-]+)/', $videoUrl, $m)) {
            $videoType = 'iframe';
            $videoEmbedUrl = 'https://www.youtube.com/embed/' . $m[1];
        } elseif (preg_match('/youtube\.com\/embed\/([A-Za-z0-9_-]+)/', $videoUrl, $m)) {
            $videoType = 'iframe';
            $videoEmbedUrl = $videoUrl;
        } elseif (preg_match('/vimeo\.com\/(?:video\/)?([0-9]+)/', $videoUrl, $m)) {
            $videoType = 'iframe';
            $videoEmbedUrl = 'https://player.vimeo.com/video/' . $m[1];
        } else {
            $videoType = 'direct';
            $videoEmbedUrl = $videoUrl;
        }
    }
@endphp

<body data-lang="ar" data-theme="light">
  <nav class="nav">
    <div class="nav-inner">
      <a href="/" class="nav-brand"><span class="ar-only">إدراك</span><span class="en-only">Idraak</span></a>
      <div class="nav-links">
        <a href="/courses" class="nav-link"><span class="ar-only">الكورسات</span><span class="en-only">Courses</span></a>
        <a href="/lessons" class="nav-link active"><span class="ar-only">الدروس</span><span class="en-only">Lessons</span></a>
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

  <main>
    <div class="container">
      <div class="breadcrumb">
        <a href="/"><span class="ar-only">الرئيسية</span><span class="en-only">Home</span></a>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="9,18 15,12 9,6"/></svg>
        <a href="/lessons"><span class="ar-only">الدروس</span><span class="en-only">Lessons</span></a>
        @if($lesson->course)
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="9,18 15,12 9,6"/></svg>
          <a href="{{ route('courses.show', $lesson->course) }}">
            <span class="ar-only">{{ $lesson->course->title_ar }}</span>
            <span class="en-only">{{ $lesson->course->title_en ?? $lesson->course->title_ar }}</span>
          </a>
        @endif
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="9,18 15,12 9,6"/></svg>
        <span><span class="ar-only">{{ $lessonTitleAr }}</span><span class="en-only">{{ $lessonTitleEn }}</span></span>
      </div>

      <div class="lesson-layout">
        <div class="video-section">
          <div class="video-container">
            @if($owned)
              @if($videoType === 'iframe' && $videoEmbedUrl)
                <div class="video-unlocked">
                  <iframe
                    src="{{ $videoEmbedUrl }}"
                    title="{{ $lessonTitleAr }}"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                    allowfullscreen>
                  </iframe>
                </div>
              @elseif($videoType === 'direct' && $videoEmbedUrl)
                <video class="video-unlocked" controls controlsList="nodownload" preload="metadata">
                  <source src="{{ $videoEmbedUrl }}">
                  متصفحك لا يدعم تشغيل الفيديو.
                </video>
              @else
                <div class="video-placeholder">
                  <div class="video-placeholder-title">
                    <span class="ar-only">لم يتم إضافة فيديو لهذا الدرس بعد</span>
                    <span class="en-only">No video has been added for this lesson yet</span>
                  </div>
                  <div class="video-placeholder-text">
                    <span class="ar-only">سيظهر الفيديو هنا بعد إضافة رابط الفيديو من لوحة الأدمن.</span>
                    <span class="en-only">The video will appear here after the admin adds a video URL.</span>
                  </div>
                </div>
              @endif
            @else
              <div class="video-locked" id="videoLocked">
                <div class="video-lock-icon">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round">
                    <rect x="5" y="11" width="14" height="10" rx="2"/>
                    <path d="M8 11V8a4 4 0 0 1 8 0v3"/>
                  </svg>
                </div>
                <div class="video-lock-title">
                  <span class="ar-only">{{ $pending ? 'طلبك قيد المراجعة' : 'الدرس مقفول' }}</span>
                  <span class="en-only">{{ $pending ? 'Payment pending' : 'Lesson locked' }}</span>
                </div>
                <div class="video-lock-text">
                  <span class="ar-only">{{ $pending ? 'سيتم فتح الفيديو بعد موافقة الإدارة على الدفع.' : 'ادفع يدويًا وسيتم فتح الفيديو بعد الموافقة.' }}</span>
                  <span class="en-only">{{ $pending ? 'The video will unlock after admin approval.' : 'Pay manually and the video will unlock after approval.' }}</span>
                </div>
              </div>
            @endif
          </div>

          <div class="lesson-meta">
            <span class="meta-badge"><span class="ar-only">{{ $categoryNameAr }}</span><span class="en-only">{{ $categoryNameEn }}</span></span>
            <span class="meta-dot"></span>
            <span style="font-size:13px;color:var(--text-muted)"><span class="ar-only">{{ $duration }} دقيقة</span><span class="en-only">{{ $duration }} minutes</span></span>
            <span class="meta-dot"></span>
            <span style="font-size:13px;color:var(--text-muted)"><span class="ar-only">مستوى {{ $levelAr }}</span><span class="en-only">{{ $levelEn }} level</span></span>
          </div>

          <h1 class="lesson-title-main">
            <span class="ar-only">{{ $lessonTitleAr }}</span>
            <span class="en-only">{{ $lessonTitleEn }}</span>
          </h1>

          <div class="teacher-row">
            <div class="teacher-avatar">{{ $teacherInitial }}</div>
            <div>
              <div class="teacher-name">{{ $teacherName }}</div>
              <div class="teacher-label"><span class="ar-only">مدرس الدرس</span><span class="en-only">Lesson instructor</span></div>
            </div>
          </div>

          <h2 class="section-heading"><span class="ar-only">عن الدرس</span><span class="en-only">About this lesson</span></h2>
          <div class="lesson-description">
            <span class="ar-only">{{ $lessonDescAr }}</span>
            <span class="en-only">{{ $lessonDescEn }}</span>
          </div>

          <h2 class="section-heading"><span class="ar-only">هتتعلم إيه</span><span class="en-only">What you'll learn</span></h2>
          <ul class="learn-list">
            <li class="learn-item">
              <span class="learn-check"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><polyline points="20,6 9,17 4,12"/></svg></span>
              <span><span class="ar-only">فهم فكرة الدرس وتطبيقها عمليًا.</span><span class="en-only">Understand the lesson concept and apply it practically.</span></span>
            </li>
            <li class="learn-item">
              <span class="learn-check"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><polyline points="20,6 9,17 4,12"/></svg></span>
              <span><span class="ar-only">خطوات منظمة تناسب مستوى {{ $levelAr }}.</span><span class="en-only">Structured steps suitable for {{ $levelEn }} level.</span></span>
            </li>
            <li class="learn-item">
              <span class="learn-check"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><polyline points="20,6 9,17 4,12"/></svg></span>
              <span><span class="ar-only">تقدر ترجع للمحتوى طول مدة الوصول.</span><span class="en-only">Access the content during your access period.</span></span>
            </li>
          </ul>
        </div>

        <aside class="sidebar">
          <div class="purchase-card" id="purchaseCard">
            @if (session('success'))
              <div class="alert-success">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
              <div class="alert-error">{{ $errors->first() }}</div>
            @endif

            <div class="price-display">
              <span class="price-amount">{{ $price }}</span>
              <span class="price-currency"><span class="ar-only">جنيه مصري</span><span class="en-only">EGP</span></span>
            </div>

            @if($owned)
              <button type="button" class="watch-btn" id="watchBtn">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><polygon points="8,5 20,12 8,19"/></svg>
                <span class="ar-only">شاهد الدرس</span><span class="en-only">Watch lesson</span>
              </button>

              <div style="margin-top:12px; padding:10px 14px; background:var(--success-light); border-radius:var(--radius); font-size:13px; color:var(--success); font-weight:600; text-align:center;">
                <span class="ar-only">✓ الدرس متاح لحسابك</span>
                <span class="en-only">✓ Lesson available in your account</span>
              </div>

            @elseif($pending)
              <a href="{{ route('payments') }}" class="watch-btn" style="background:#f59e0b">
                <span class="ar-only">طلبك قيد المراجعة</span>
                <span class="en-only">Payment pending</span>
              </a>

              <div style="margin-top:12px; padding:10px 14px; background:#fff7ed; border-radius:var(--radius); font-size:13px; color:#c2410c; font-weight:600; text-align:center;">
                <span class="ar-only">تم تسجيل طلب الدفع. سيتم فتح الدرس بعد موافقة الإدارة.</span>
                <span class="en-only">Your payment request is under review.</span>
              </div>

            @else
              @if(auth()->check())
                <form method="POST" action="{{ route('lessons.purchase', $lesson) }}">
                  @csrf
                  <button type="submit" class="buy-btn">
                    <span class="ar-only">ادفع يدويًا وفعّل الدرس</span><span class="en-only">Pay manually and unlock lesson</span>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12,5 19,12 12,19"/></svg>
                  </button>
                </form>
              @else
                <a href="{{ route('login') }}" class="buy-btn">
                  <span class="ar-only">سجّل دخول للشراء</span>
                  <span class="en-only">Log in to buy</span>
                </a>
              @endif
            @endif

            @if($lesson->course)
              <div class="course-link-box">
                <span class="ar-only">هذا الدرس ضمن كورس: </span>
                <span class="en-only">This lesson is part of: </span>
                <a href="{{ route('courses.show', $lesson->course) }}">
                  <span class="ar-only">{{ $lesson->course->title_ar }}</span>
                  <span class="en-only">{{ $lesson->course->title_en ?? $lesson->course->title_ar }}</span>
                </a>
              </div>
            @endif

            <div class="purchase-info">
              <div class="purchase-info-row">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><polygon points="13,2 3,14 12,14 11,22 21,10 12,10"/></svg>
                <span><span class="ar-only">الوصول يتم بعد موافقة الإدارة</span><span class="en-only">Access unlocks after admin approval</span></span>
              </div>
              <div class="purchase-info-row">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><polyline points="12,6 12,12 16,14"/></svg>
                <span><span class="ar-only">{{ $duration }} دقيقة محتوى</span><span class="en-only">{{ $duration }} minutes of content</span></span>
              </div>
              <div class="purchase-info-row">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                <span><span class="ar-only">وصول لمدة {{ $accessDays }} يوم</span><span class="en-only">{{ $accessDays }}-day access</span></span>
              </div>
              <div class="purchase-info-row">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><rect x="5" y="2" width="14" height="20" rx="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>
                <span><span class="ar-only">اتفرج من أي جهاز</span><span class="en-only">Watch from any device</span></span>
              </div>
            </div>

            <div class="payment-methods">
              <div class="payment-label"><span class="ar-only">طرق الدفع المتاحة</span><span class="en-only">Available payment methods</span></div>
              <div class="payment-icons">
                <span class="payment-icon">InstaPay</span>
                <span class="payment-icon"><span class="ar-only">محفظة</span><span class="en-only">Wallet</span></span>
                <span class="payment-icon">WhatsApp</span>
              </div>
            </div>
          </div>
        </aside>
      </div>
    </div>
  </main>

  <footer class="footer"><div class="container"><span class="ar-only">© ٢٠٢٦ إدراك. كل الحقوق محفوظة.</span><span class="en-only">© 2026 Idraak. All rights reserved.</span></div></footer>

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
        document.documentElement.setAttribute("lang",l==="ar"?"ar":"en");
        document.documentElement.setAttribute("dir",l==="ar"?"rtl":"ltr");
        document.body.setAttribute("data-lang",l);
        document.body.style.fontFamily=l==="ar"?"var(--font-ar)":"var(--font-en)";
        $$(".lang-opt").forEach(o=>o.classList.toggle("active",o.getAttribute("data-l")===l));
      }

      if($("#langToggle")){
        $("#langToggle").addEventListener("click",()=>setLang(lang==="ar"?"en":"ar"));
      }

      if($("#watchBtn")){
        $("#watchBtn").addEventListener("click", function(){
          const video = $(".video-container"); if(video){ video.scrollIntoView({ behavior: "smooth", block: "center" }); }
        });
      }
    })();
  </script>
</body>
</html>

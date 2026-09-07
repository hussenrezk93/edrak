<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'لوحة التحكم') — إدراك</title>
<link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
/* ═══ RESET & VARIABLES ═══ */
*,*::before,*::after{margin:0;padding:0;box-sizing:border-box}
:root{
  --primary:#1E6FD9;--primary-hover:#1559B2;--primary-light:#E8F1FD;--primary-dark:#0F3D7A;
  --success:#16A34A;--success-light:#F0FDF4;--warning:#F59E0B;--warning-light:#FFFBEB;
  --danger:#DC2626;--danger-light:#FEF2F2;--info:#0EA5E9;--info-light:#F0F9FF;
  --ink:#0A1628;--text:#1E293B;--text-secondary:#546580;--text-muted:#8696AD;
  --surface:#F0F4F8;--card:#FFFFFF;--border:#D4DEE8;--border-light:#E8EDF2;
  --sidebar-w:260px;--topbar-h:64px;
  --shadow-sm:0 1px 3px rgba(10,22,40,.06);--shadow-md:0 4px 12px rgba(10,22,40,.08);
  --shadow-lg:0 8px 24px rgba(10,22,40,.1);
  --radius:10px;--radius-lg:14px;--radius-full:9999px;
  --font:'IBM Plex Sans Arabic',system-ui,sans-serif;
}
html{scroll-behavior:smooth}
body{font-family:var(--font);background:var(--surface);color:var(--text);line-height:1.6;min-height:100vh}
a{text-decoration:none;color:inherit}
img{max-width:100%;display:block}

/* ═══ SIDEBAR ═══ */
.sidebar{
  position:fixed;top:0;bottom:0;right:0;width:var(--sidebar-w);
  background:var(--ink);color:#fff;z-index:100;
  display:flex;flex-direction:column;transition:transform .3s ease;
  overflow-y:auto;
}
.sidebar-brand{
  padding:20px 24px;font-size:22px;font-weight:700;
  border-bottom:1px solid rgba(255,255,255,.08);
  display:flex;align-items:center;gap:10px;
}
.sidebar-brand span{color:var(--primary);font-size:12px;font-weight:500;background:rgba(30,111,217,.2);padding:2px 8px;border-radius:var(--radius-full)}
.sidebar-nav{flex:1;padding:12px 0}
.sidebar-section{padding:8px 24px 6px;font-size:11px;color:rgba(255,255,255,.35);text-transform:uppercase;letter-spacing:.06em;font-weight:600}
.sidebar-link{
  display:flex;align-items:center;gap:12px;padding:10px 24px;
  font-size:14px;font-weight:500;color:rgba(255,255,255,.65);
  transition:all .2s;border-radius:0;position:relative;
}
.sidebar-link:hover{background:rgba(255,255,255,.06);color:#fff}
.sidebar-link.active{background:rgba(30,111,217,.15);color:var(--primary);font-weight:600}
.sidebar-link.active::before{content:'';position:absolute;right:0;top:6px;bottom:6px;width:3px;background:var(--primary);border-radius:0 3px 3px 0}
.sidebar-link svg{width:20px;height:20px;flex-shrink:0;opacity:.7}
.sidebar-link.active svg{opacity:1}
.sidebar-divider{height:1px;background:rgba(255,255,255,.06);margin:8px 16px}
.sidebar-footer{padding:16px 24px;border-top:1px solid rgba(255,255,255,.06)}
.sidebar-footer .sidebar-link{padding:10px 0;color:rgba(255,255,255,.5);font-size:13px}
.sidebar-footer .sidebar-link:hover{color:#fff;background:none}
.sidebar-footer .logout-form{margin:0;padding:0}
.sidebar-footer .logout-btn{background:none;border:none;color:rgba(255,255,255,.5);font-family:var(--font);font-size:13px;cursor:pointer;display:flex;align-items:center;gap:12px;padding:10px 0;width:100%;transition:color .2s}
.sidebar-footer .logout-btn:hover{color:#fff}

/* ═══ MAIN ═══ */
.main{margin-right:var(--sidebar-w);min-height:100vh;display:flex;flex-direction:column}

/* ═══ TOPBAR ═══ */
.topbar{
  position:sticky;top:0;z-index:50;height:var(--topbar-h);
  background:var(--card);border-bottom:1px solid var(--border-light);
  display:flex;align-items:center;justify-content:space-between;
  padding:0 32px;box-shadow:var(--shadow-sm);
}
.topbar-title{font-size:18px;font-weight:700;color:var(--ink)}
.topbar-user{display:flex;align-items:center;gap:10px;font-size:14px;color:var(--text-secondary)}
.topbar-avatar{width:36px;height:36px;border-radius:50%;background:var(--primary-light);color:var(--primary);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:14px}
.mobile-toggle{display:none;background:none;border:none;cursor:pointer;color:var(--ink);padding:4px}
.mobile-toggle svg{width:24px;height:24px}

/* ═══ CONTENT ═══ */
.content{flex:1;padding:28px 32px}

/* ═══ ALERTS ═══ */
.alert{padding:14px 20px;border-radius:var(--radius);margin-bottom:20px;font-size:14px;font-weight:500;display:flex;align-items:center;gap:10px}
.alert-success{background:var(--success-light);color:var(--success);border:1px solid rgba(22,163,74,.15)}
.alert-danger{background:var(--danger-light);color:var(--danger);border:1px solid rgba(220,38,38,.15)}
.alert-warning{background:var(--warning-light);color:var(--warning);border:1px solid rgba(245,158,11,.15)}

/* ═══ CARDS ═══ */
.card{background:var(--card);border:1px solid var(--border-light);border-radius:var(--radius-lg);box-shadow:var(--shadow-sm)}
.card-header{padding:20px 24px;border-bottom:1px solid var(--border-light);display:flex;align-items:center;justify-content:space-between}
.card-title{font-size:16px;font-weight:700;color:var(--ink)}
.card-body{padding:24px}

/* ═══ KPI CARDS ═══ */
.kpi-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:28px}
.kpi-card{background:var(--card);border:1px solid var(--border-light);border-radius:var(--radius-lg);padding:20px 24px;box-shadow:var(--shadow-sm);transition:all .3s}
.kpi-card:hover{transform:translateY(-2px);box-shadow:var(--shadow-md)}
.kpi-icon{width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:22px;margin-bottom:12px}
.kpi-icon.blue{background:var(--primary-light)}.kpi-icon.green{background:var(--success-light)}
.kpi-icon.yellow{background:var(--warning-light)}.kpi-icon.red{background:var(--danger-light)}.kpi-icon.info{background:var(--info-light)}
.kpi-label{font-size:13px;color:var(--text-muted);font-weight:500;margin-bottom:4px}
.kpi-value{font-size:28px;font-weight:700;color:var(--ink);line-height:1}

/* ═══ TABLE ═══ */
.table-wrap{overflow-x:auto}
table{width:100%;border-collapse:collapse;min-width:700px}
th{text-align:start;padding:12px 16px;font-size:12px;font-weight:600;color:var(--text-muted);background:var(--surface);border-bottom:1px solid var(--border-light);text-transform:uppercase;letter-spacing:.04em;white-space:nowrap}
td{padding:12px 16px;font-size:14px;border-bottom:1px solid var(--border-light);color:var(--text-secondary);vertical-align:middle}
tr:hover td{background:rgba(30,111,217,.02)}
.td-title{font-weight:600;color:var(--ink)}
.td-thumb{width:48px;height:32px;border-radius:6px;background:var(--surface);object-fit:cover}
.td-thumb-placeholder{width:48px;height:32px;border-radius:6px;background:var(--primary-light);display:flex;align-items:center;justify-content:center;font-size:16px}

/* ═══ BADGES ═══ */
.badge{display:inline-flex;padding:3px 10px;border-radius:var(--radius-full);font-size:11px;font-weight:600;white-space:nowrap}
.badge-success,.badge-confirmed,.badge-published{background:var(--success-light);color:var(--success)}
.badge-warning,.badge-pending{background:var(--warning-light);color:var(--warning)}
.badge-danger,.badge-failed,.badge-rejected{background:var(--danger-light);color:var(--danger)}
.badge-info,.badge-draft{background:var(--info-light);color:var(--info)}
.badge-admin{background:#EDE9FE;color:#7C3AED}
.badge-teacher{background:var(--primary-light);color:var(--primary)}
.badge-student{background:var(--success-light);color:var(--success)}

/* ═══ BUTTONS ═══ */
.btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;font-weight:600;font-size:14px;border-radius:var(--radius);padding:10px 20px;border:none;cursor:pointer;transition:all .2s;font-family:var(--font);white-space:nowrap}
.btn-sm{padding:6px 14px;font-size:12px;border-radius:8px}
.btn-xs{padding:4px 10px;font-size:11px;border-radius:6px}
.btn-primary{background:var(--primary);color:#fff;box-shadow:0 1px 3px rgba(30,111,217,.25)}
.btn-primary:hover{background:var(--primary-hover);transform:translateY(-1px)}
.btn-success{background:var(--success);color:#fff}.btn-success:hover{opacity:.9}
.btn-warning{background:var(--warning);color:#fff}.btn-warning:hover{opacity:.9}
.btn-danger{background:var(--danger);color:#fff}.btn-danger:hover{opacity:.9}
.btn-secondary{background:var(--card);color:var(--text);border:1.5px solid var(--border)}
.btn-secondary:hover{border-color:var(--primary);color:var(--primary)}
.btn-ghost{background:transparent;color:var(--text-secondary);border:none;padding:6px 10px}
.btn-ghost:hover{color:var(--primary)}
.btn svg{width:16px;height:16px}

/* ═══ FORMS ═══ */
.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:20px}
.form-group{margin-bottom:20px}
.form-group.full{grid-column:1/-1}
.form-label{display:block;font-size:13px;font-weight:600;color:var(--text);margin-bottom:8px}
.form-label .req{color:var(--danger);margin-right:2px}
.form-hint{font-size:12px;color:var(--text-muted);margin-top:4px}
.form-input,.form-select,.form-textarea{
  width:100%;padding:11px 14px;font-size:14px;font-family:var(--font);
  color:var(--text);background:var(--card);
  border:1.5px solid var(--border);border-radius:var(--radius);
  outline:none;transition:all .25s;
}
.form-input::placeholder,.form-textarea::placeholder{color:var(--text-muted)}
.form-input:focus,.form-select:focus,.form-textarea:focus{border-color:var(--primary);box-shadow:0 0 0 3px var(--primary-light)}
.form-textarea{resize:vertical;min-height:100px;line-height:1.6}
.form-select{cursor:pointer;appearance:auto}
.form-check{display:flex;align-items:center;gap:10px;font-size:14px;cursor:pointer}
.form-check input[type="checkbox"]{width:18px;height:18px;accent-color:var(--primary);cursor:pointer}
.form-actions{display:flex;align-items:center;gap:12px;justify-content:flex-end;padding-top:24px;border-top:1px solid var(--border-light)}
.form-errors{margin-bottom:20px;padding:16px;background:var(--danger-light);border:1px solid rgba(220,38,38,.15);border-radius:var(--radius)}
.form-errors ul{list-style:none;display:flex;flex-direction:column;gap:4px}
.form-errors li{font-size:13px;color:var(--danger);font-weight:500}

/* ═══ FILTERS ═══ */
.filters{display:flex;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:20px}
.filter-input{padding:9px 14px;font-size:13px;font-family:var(--font);border:1.5px solid var(--border);border-radius:var(--radius);background:var(--card);color:var(--text);outline:none;min-width:200px}
.filter-input:focus{border-color:var(--primary)}
.filter-select{padding:9px 14px;font-size:13px;font-family:var(--font);border:1.5px solid var(--border);border-radius:var(--radius);background:var(--card);color:var(--text);cursor:pointer;outline:none}

/* ═══ EMPTY STATE ═══ */
.empty-state{text-align:center;padding:60px 24px}
.empty-icon{font-size:48px;margin-bottom:12px}
.empty-title{font-size:16px;font-weight:600;color:var(--text);margin-bottom:6px}
.empty-text{font-size:14px;color:var(--text-muted);margin-bottom:20px}

/* ═══ TABS ═══ */
.tabs{display:flex;gap:4px;margin-bottom:24px;border-bottom:2px solid var(--border-light);padding-bottom:0}
.tab{padding:10px 20px;font-size:14px;font-weight:600;color:var(--text-muted);cursor:pointer;border-bottom:2px solid transparent;margin-bottom:-2px;transition:all .2s;background:none;border-top:none;border-left:none;border-right:none;font-family:var(--font)}
.tab:hover{color:var(--text)}
.tab.active{color:var(--primary);border-bottom-color:var(--primary)}

/* ═══ MODAL ═══ */
.modal-overlay{position:fixed;inset:0;z-index:200;background:rgba(0,0,0,.5);backdrop-filter:blur(4px);display:none;align-items:center;justify-content:center}
.modal-overlay.open{display:flex}
.modal{background:var(--card);border-radius:var(--radius-lg);box-shadow:var(--shadow-lg);width:90%;max-width:560px;max-height:80vh;overflow-y:auto}
.modal-header{padding:20px 24px;border-bottom:1px solid var(--border-light);display:flex;align-items:center;justify-content:space-between}
.modal-title{font-size:18px;font-weight:700;color:var(--ink)}
.modal-close{background:none;border:none;cursor:pointer;color:var(--text-muted);font-size:20px;padding:4px}
.modal-body{padding:24px}
.modal-footer{padding:16px 24px;border-top:1px solid var(--border-light);display:flex;gap:12px;justify-content:flex-end}

/* ═══ ACTION GROUP ═══ */
.action-group{display:flex;gap:6px;align-items:center}
.action-group form{margin:0;padding:0;display:inline}

/* ═══ QUICK ACTIONS ═══ */
.quick-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:16px}
.quick-card{background:var(--card);border:1px solid var(--border-light);border-radius:var(--radius-lg);padding:24px;text-align:center;transition:all .3s;cursor:pointer;display:block}
.quick-card:hover{transform:translateY(-3px);box-shadow:var(--shadow-md);border-color:var(--primary)}
.quick-card-icon{font-size:32px;margin-bottom:12px}
.quick-card-title{font-size:14px;font-weight:600;color:var(--ink)}

/* ═══ NOTES / TEXTAREA INLINE ═══ */
.inline-notes{width:100%;padding:8px 10px;font-size:13px;font-family:var(--font);border:1.5px solid var(--border);border-radius:8px;resize:none;min-height:60px;outline:none}
.inline-notes:focus{border-color:var(--primary)}

/* ═══ SCREENSHOT PLACEHOLDER ═══ */
.screenshot-box{width:100%;max-width:300px;aspect-ratio:4/3;background:var(--surface);border:2px dashed var(--border);border-radius:var(--radius);display:flex;align-items:center;justify-content:center;color:var(--text-muted);font-size:13px;margin-bottom:12px}

/* ═══ TOGGLE SWITCH ═══ */
.toggle{position:relative;width:48px;height:26px;border-radius:13px;background:var(--border);cursor:pointer;transition:background .3s}
.toggle.on{background:var(--success)}
.toggle::after{content:'';position:absolute;top:3px;right:3px;width:20px;height:20px;border-radius:50%;background:#fff;box-shadow:var(--shadow-sm);transition:all .3s}
.toggle.on::after{right:25px}

/* ═══ PAYMENT CARD (manual approvals) ═══ */
.payment-card{background:var(--card);border:1px solid var(--border-light);border-radius:var(--radius-lg);padding:24px;margin-bottom:16px;box-shadow:var(--shadow-sm)}
.payment-card.pending{border-right:4px solid var(--warning)}
.payment-card-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:16px}
.payment-card-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.payment-card-field{font-size:13px}
.payment-card-field dt{color:var(--text-muted);font-weight:500;margin-bottom:2px}
.payment-card-field dd{color:var(--ink);font-weight:600}
.payment-card-actions{display:flex;gap:12px;margin-top:20px;padding-top:16px;border-top:1px solid var(--border-light)}

/* ═══ RESPONSIVE ═══ */
@media(max-width:1200px){.kpi-grid,.quick-grid{grid-template-columns:repeat(2,1fr)}}
@media(max-width:768px){
  .sidebar{transform:translateX(100%)}
  .sidebar.open{transform:translateX(0)}
  .main{margin-right:0}
  .mobile-toggle{display:block}
  .topbar{padding:0 16px}
  .content{padding:16px}
  .kpi-grid,.quick-grid{grid-template-columns:1fr}
  .form-grid{grid-template-columns:1fr}
  .filters{flex-direction:column;align-items:stretch}
  .filter-input,.filter-select{min-width:auto;width:100%}
}
</style>
</head>
<body>

<!-- Sidebar Overlay -->
<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()" style="position:fixed;inset:0;z-index:99;background:rgba(0,0,0,.4);display:none"></div>

<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
  <div class="sidebar-brand">إدراك <span>Admin</span></div>
  <nav class="sidebar-nav">
    <div class="sidebar-section">الرئيسية</div>
    <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
      لوحة التحكم
    </a>

    <div class="sidebar-section">المحتوى</div>
    <a href="{{ route('admin.courses.index') }}" class="sidebar-link {{ request()->routeIs('admin.courses.*') ? 'active' : '' }}">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 19.5A2.5 2.5 0 016.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z"/></svg>
      الكورسات
    </a>
    <a href="{{ route('admin.courses.create') }}" class="sidebar-link {{ request()->routeIs('admin.courses.create') ? 'active' : '' }}">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
      إضافة كورس
    </a>
    <a href="{{ route('admin.lessons.index') }}" class="sidebar-link {{ request()->routeIs('admin.lessons.*') && !request()->routeIs('admin.lessons.create') ? 'active' : '' }}">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><polygon points="10,8 16,12 10,16" fill="currentColor" stroke="none"/></svg>
      الدروس
    </a>
    <a href="{{ route('admin.lessons.create') }}" class="sidebar-link {{ request()->routeIs('admin.lessons.create') ? 'active' : '' }}">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
      إضافة درس
    </a>

    <div class="sidebar-section">الإدارة</div>
    <a href="{{ route('admin.users.index') }}" class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/></svg>
      المستخدمين
    </a>
    <a href="{{ route('admin.payments.index') }}" class="sidebar-link {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
      المدفوعات
    </a>
    <a href="{{ route('admin.manual-payments.index') }}" class="sidebar-link {{ request()->routeIs('admin.manual-payments.*') ? 'active' : '' }}">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11"/></svg>
      الموافقات اليدوية
    </a>

    <div class="sidebar-divider"></div>
    <a href="{{ route('admin.settings.index') }}" class="sidebar-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 01-2.83 2.83l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-4 0v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83-2.83l.06-.06A1.65 1.65 0 004.68 15a1.65 1.65 0 00-1.51-1H3a2 2 0 010-4h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 012.83-2.83l.06.06A1.65 1.65 0 009 4.68a1.65 1.65 0 001-1.51V3a2 2 0 014 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 2.83l-.06.06A1.65 1.65 0 0019.4 9a1.65 1.65 0 001.51 1H21a2 2 0 010 4h-.09a1.65 1.65 0 00-1.51 1z"/></svg>
      الإعدادات
    </a>
  </nav>
  <div class="sidebar-footer">
    <a href="{{ route('home') }}" class="sidebar-link">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><path d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4"/><polyline points="10,17 15,12 10,7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
      الموقع الرئيسي
    </a>
    <form method="POST" action="{{ route('logout') }}" class="logout-form">
      @csrf
      <button type="submit" class="logout-btn">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" style="width:20px;height:20px"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><polyline points="16,17 21,12 16,7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
        تسجيل خروج
      </button>
    </form>
  </div>
</aside>

<!-- Main -->
<div class="main">
  <div class="topbar">
    <div style="display:flex;align-items:center;gap:12px">
      <button class="mobile-toggle" onclick="toggleSidebar()">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
      </button>
      <div class="topbar-title">@yield('title', 'لوحة التحكم')</div>
    </div>
    <div class="topbar-user">
      <span>{{ auth()->user()->name ?? 'Admin' }}</span>
      <div class="topbar-avatar">{{ mb_substr(auth()->user()->name ?? 'A', 0, 1) }}</div>
    </div>
  </div>

  <div class="content">
    @if(session('success'))
      <div class="alert alert-success">✓ {{ session('success') }}</div>
    @endif
    @if(session('error'))
      <div class="alert alert-danger">✗ {{ session('error') }}</div>
    @endif
    @if ($errors->any())
      <div class="form-errors">
        <ul>
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    @yield('content')
  </div>
</div>

<script>
function toggleSidebar(){
  document.getElementById('sidebar').classList.toggle('open');
  document.getElementById('sidebarOverlay').style.display=
    document.getElementById('sidebar').classList.contains('open')?'block':'none';
}
function closeSidebar(){
  document.getElementById('sidebar').classList.remove('open');
  document.getElementById('sidebarOverlay').style.display='none';
}
</script>
@stack('scripts')
</body>
</html>

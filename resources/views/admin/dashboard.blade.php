@extends('admin.layout')
@section('title', 'لوحة التحكم')
@section('content')

<!-- KPI Cards -->
<div class="kpi-grid">
  <div class="kpi-card">
    <div class="kpi-icon blue">👥</div>
    <div class="kpi-label">إجمالي المستخدمين</div>
    <div class="kpi-value">{{ $usersCount ?? 0 }}</div>
  </div>

  <div class="kpi-card">
    <div class="kpi-icon green">🎓</div>
    <div class="kpi-label">الطلاب</div>
    <div class="kpi-value">{{ $studentsCount ?? 0 }}</div>
  </div>

  <div class="kpi-card">
    <div class="kpi-icon blue">👨‍🏫</div>
    <div class="kpi-label">المعلمين</div>
    <div class="kpi-value">{{ $teachersCount ?? 0 }}</div>
  </div>

  <div class="kpi-card">
    <div class="kpi-icon yellow">📦</div>
    <div class="kpi-label">الكورسات</div>
    <div class="kpi-value">{{ $coursesCount ?? 0 }}</div>
  </div>

  <div class="kpi-card">
    <div class="kpi-icon info">📖</div>
    <div class="kpi-label">الدروس</div>
    <div class="kpi-value">{{ $lessonsCount ?? 0 }}</div>
  </div>

  <div class="kpi-card">
    <div class="kpi-icon green">💰</div>
    <div class="kpi-label">إيرادات مؤكدة</div>
    <div class="kpi-value">
      {{ number_format($totalRevenue ?? 0, 2) }}
      <span style="font-size:14px;color:var(--text-muted)">ج.م</span>
    </div>
  </div>

  <div class="kpi-card">
    <div class="kpi-icon yellow">⏳</div>
    <div class="kpi-label">طلبات دفع معلقة</div>
    <div class="kpi-value">{{ $pendingPurchasesCount ?? 0 }}</div>
  </div>

  <div class="kpi-card">
    <div class="kpi-icon green">✓</div>
    <div class="kpi-label">مدفوعات مؤكدة</div>
    <div class="kpi-value">{{ $confirmedPurchasesCount ?? 0 }}</div>
  </div>
</div>

@if(($pendingPurchasesCount ?? 0) > 0)
  <div style="background:var(--warn-light);border:1px solid rgba(245,158,11,.3);color:var(--warn);padding:14px 18px;border-radius:var(--radius-lg);margin-bottom:24px;font-weight:700;line-height:1.8">
    يوجد {{ $pendingPurchasesCount }} طلب دفع قيد المراجعة. راجع إثباتات التحويل على واتساب ثم وافق أو ارفض من صفحة الموافقات اليدوية.
  </div>
@endif

<!-- Quick Actions -->
<div style="margin-bottom:28px">
  <h3 style="font-size:16px;font-weight:700;color:var(--ink);margin-bottom:16px">إجراءات سريعة</h3>
  <div class="quick-grid">
    <a href="{{ route('admin.courses.create') }}" class="quick-card">
      <div class="quick-card-icon">📦</div>
      <div class="quick-card-title">إضافة كورس</div>
    </a>

    <a href="{{ route('admin.lessons.create') }}" class="quick-card">
      <div class="quick-card-icon">📖</div>
      <div class="quick-card-title">إضافة درس</div>
    </a>

    <a href="{{ route('admin.manual-payments.index') }}" class="quick-card">
      <div class="quick-card-icon">✅</div>
      <div class="quick-card-title">الموافقات اليدوية</div>
    </a>

    <a href="{{ route('admin.users.index') }}" class="quick-card">
      <div class="quick-card-icon">👥</div>
      <div class="quick-card-title">إدارة المستخدمين</div>
    </a>
  </div>
</div>

<!-- Latest Purchases -->
<div class="card" style="margin-bottom:28px">
  <div class="card-header">
    <div class="card-title">آخر المدفوعات</div>
    <a href="{{ route('admin.payments.index') }}" class="btn btn-secondary btn-sm">عرض الكل</a>
  </div>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>الطالب</th>
          <th>المحتوى</th>
          <th>الطريقة</th>
          <th>المبلغ</th>
          <th>الحالة</th>
          <th>التاريخ</th>
        </tr>
      </thead>
      <tbody>
        @forelse(($latestPurchases ?? []) as $p)
          <tr>
            <td class="td-title">{{ $p->user->name ?? '—' }}</td>
            <td>{{ $p->lesson->title_ar ?? $p->course->title_ar ?? '—' }}</td>
            <td>{{ $p->payment_method ?? '—' }}</td>
            <td>{{ number_format($p->amount, 2) }} ج.م</td>
            <td>
              @if($p->status === 'confirmed')
                <span class="badge badge-success">مؤكد</span>
              @elseif($p->status === 'pending')
                <span class="badge badge-warning">معلق</span>
              @elseif($p->status === 'failed')
                <span class="badge badge-danger">مرفوض</span>
              @else
                <span class="badge badge-info">{{ $p->status }}</span>
              @endif
            </td>
            <td>{{ $p->created_at ? $p->created_at->format('Y/m/d H:i') : '—' }}</td>
          </tr>
        @empty
          <tr>
            <td colspan="6" style="text-align:center;color:var(--text-muted);padding:32px">لا توجد مدفوعات بعد</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<!-- Latest Users -->
<div class="card">
  <div class="card-header">
    <div class="card-title">أحدث المستخدمين</div>
    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary btn-sm">عرض الكل</a>
  </div>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>الاسم</th>
          <th>الإيميل</th>
          <th>الدور</th>
          <th>تاريخ التسجيل</th>
        </tr>
      </thead>
      <tbody>
        @forelse(($latestUsers ?? []) as $u)
          <tr>
            <td class="td-title">{{ $u->name }}</td>
            <td>{{ $u->email }}</td>
            <td><span class="badge badge-{{ $u->role }}">{{ $u->role }}</span></td>
            <td>{{ $u->created_at ? $u->created_at->format('Y/m/d') : '—' }}</td>
          </tr>
        @empty
          <tr>
            <td colspan="4" style="text-align:center;color:var(--text-muted);padding:32px">لا يوجد مستخدمين بعد</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection

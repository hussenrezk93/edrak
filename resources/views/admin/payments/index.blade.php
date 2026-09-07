@extends('admin.layout')
@section('title', 'المدفوعات')
@section('content')

<div class="kpi-grid" style="grid-template-columns:repeat(4,1fr);margin-bottom:24px">
  <div class="kpi-card">
    <div class="kpi-icon green">💰</div>
    <div class="kpi-label">إيرادات مؤكدة</div>
    <div class="kpi-value">{{ number_format($totalConfirmed ?? 0, 2) }}</div>
  </div>

  <div class="kpi-card">
    <div class="kpi-icon yellow">⏳</div>
    <div class="kpi-label">مبالغ معلقة</div>
    <div class="kpi-value">{{ number_format($totalPending ?? 0, 2) }}</div>
  </div>

  <div class="kpi-card">
    <div class="kpi-icon red">✗</div>
    <div class="kpi-label">مدفوعات مرفوضة</div>
    <div class="kpi-value">{{ $failedCount ?? 0 }}</div>
  </div>

  <div class="kpi-card">
    <div class="kpi-icon green">✓</div>
    <div class="kpi-label">مدفوعات مؤكدة</div>
    <div class="kpi-value">{{ $confirmedCount ?? 0 }}</div>
  </div>
</div>

<div class="card">
  <div class="card-body" style="padding-bottom:0">
    <form method="GET" class="filters">
      <input type="text" name="search" value="{{ request('search') }}" placeholder="ابحث بالطالب، الإيميل، المحتوى، أو المرجع..." class="filter-input">

      <select name="status" class="filter-select" onchange="this.form.submit()">
        <option value="">كل الحالات</option>
        <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>مؤكد</option>
        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>معلق</option>
        <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>مرفوض</option>
      </select>

      <select name="method" class="filter-select" onchange="this.form.submit()">
        <option value="">كل الطرق</option>
        <option value="vodafone_cash" {{ request('method') == 'vodafone_cash' ? 'selected' : '' }}>Vodafone Cash</option>
        <option value="instapay" {{ request('method') == 'instapay' ? 'selected' : '' }}>InstaPay</option>
        <option value="bank_transfer" {{ request('method') == 'bank_transfer' ? 'selected' : '' }}>تحويل بنكي</option>
        <option value="manual" {{ request('method') == 'manual' ? 'selected' : '' }}>دفع يدوي</option>
      </select>

      <button type="submit" class="btn btn-secondary btn-sm">بحث</button>
      @if(request()->hasAny(['search', 'status', 'method']))
        <a href="{{ route('admin.payments.index') }}" class="btn btn-ghost btn-sm">مسح الفلاتر</a>
      @endif
    </form>
  </div>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>الطالب</th>
          <th>النوع</th>
          <th>المحتوى</th>
          <th>المبلغ</th>
          <th>الطريقة</th>
          <th>المرجع</th>
          <th>الحالة</th>
          <th>التاريخ</th>
          <th>إجراءات</th>
        </tr>
      </thead>
      <tbody>
        @forelse(($payments ?? []) as $p)
          <tr>
            <td class="td-title">{{ $p->user->name ?? '—' }}</td>
            <td>{{ $p->lesson_id ? 'درس' : 'كورس' }}</td>
            <td>{{ $p->lesson->title_ar ?? $p->course->title_ar ?? '—' }}</td>
            <td>{{ number_format($p->amount, 2) }} ج.م</td>
            <td>{{ $p->payment_method ?? '—' }}</td>
            <td style="font-size:12px;direction:ltr">{{ $p->payment_reference ?? '—' }}</td>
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
            <td>
              @if($p->status === 'pending')
                <div class="action-group">
                  <form method="POST" action="{{ route('admin.purchases.approve', $p) }}">
                    @csrf
                    @method('PUT')
                    <button class="btn btn-success btn-xs" onclick="return confirm('تمت مراجعة إثبات الدفع على واتساب؟')">✓ موافقة</button>
                  </form>

                  <form method="POST" action="{{ route('admin.purchases.reject', $p) }}">
                    @csrf
                    @method('PUT')
                    <button class="btn btn-danger btn-xs" onclick="return confirm('هل أنت متأكد من رفض الدفع؟')">✗ رفض</button>
                  </form>
                </div>
              @else
                —
              @endif
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="9">
              <div class="empty-state">
                <div class="empty-icon">💳</div>
                <div class="empty-title">لا توجد مدفوعات</div>
              </div>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection

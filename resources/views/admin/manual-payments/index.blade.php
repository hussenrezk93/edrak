@extends('admin.layout')
@section('title', 'الموافقات اليدوية')
@section('content')

<div class="card" style="margin-bottom:24px">
  <div class="card-body">
    <p style="font-size:15px;color:var(--text-secondary);line-height:1.7">
      راجع طلبات الدفع اليدوي. إثبات التحويل يتم استلامه ومراجعته عبر واتساب، ثم يتم قبول أو رفض الطلب من هنا.
    </p>
  </div>
</div>

<div class="tabs">
  <a href="?status=pending" class="tab {{ (request('status','pending') === 'pending') ? 'active' : '' }}">⏳ معلقة</a>
  <a href="?status=confirmed" class="tab {{ request('status') === 'confirmed' ? 'active' : '' }}">✓ مؤكدة</a>
  <a href="?status=failed" class="tab {{ request('status') === 'failed' ? 'active' : '' }}">✗ مرفوضة</a>
</div>

@forelse(($manualPayments ?? []) as $mp)
  <div class="payment-card {{ $mp->status === 'pending' ? 'pending' : '' }}">
    <div class="payment-card-header">
      <div>
        <span class="td-title" style="font-size:16px">{{ $mp->user->name ?? '—' }}</span>
        <span style="font-size:13px;color:var(--text-muted);margin-right:8px">{{ $mp->user->email ?? '' }}</span>
      </div>

      @if($mp->status === 'confirmed')
        <span class="badge badge-success">مؤكد</span>
      @elseif($mp->status === 'pending')
        <span class="badge badge-warning">معلق</span>
      @else
        <span class="badge badge-danger">مرفوض</span>
      @endif
    </div>

    <div class="payment-card-grid">
      <div class="payment-card-field"><dt>المحتوى</dt><dd>{{ $mp->lesson->title_ar ?? $mp->course->title_ar ?? '—' }}</dd></div>
      <div class="payment-card-field"><dt>نوع المحتوى</dt><dd>{{ $mp->lesson_id ? 'درس' : 'كورس' }}</dd></div>
      <div class="payment-card-field"><dt>المبلغ</dt><dd>{{ number_format($mp->amount, 2) }} ج.م</dd></div>
      <div class="payment-card-field"><dt>طريقة الدفع</dt><dd>{{ $mp->payment_method ?? '—' }}</dd></div>
      <div class="payment-card-field"><dt>رقم العملية / المرجع</dt><dd style="direction:ltr">{{ $mp->payment_reference ?? '—' }}</dd></div>
      <div class="payment-card-field"><dt>التاريخ</dt><dd>{{ $mp->created_at ? $mp->created_at->format('Y/m/d H:i') : '—' }}</dd></div>
    </div>

    <div style="margin-top:16px;background:var(--surface);border:1px solid var(--border-light);border-radius:12px;padding:12px;color:var(--text-secondary);line-height:1.7;font-size:13px">
      📲 إثبات التحويل يتم مراجعته من رسائل واتساب. قارن رقم العملية والمبلغ واسم الطالب قبل الموافقة.
    </div>

    @if(!empty($mp->admin_notes))
      <div style="margin-top:16px">
        <div style="font-size:13px;font-weight:600;color:var(--text);margin-bottom:6px">ملاحظات الأدمن:</div>
        <div style="background:var(--bg);border:1px solid var(--border-light);border-radius:12px;padding:12px;color:var(--text-secondary);line-height:1.7">
          {{ $mp->admin_notes }}
        </div>
      </div>
    @endif

    @if($mp->status === 'pending')
      <form method="POST" action="{{ route('admin.manual-payments.decision', $mp) }}" style="margin-top:16px">
        @csrf
        @method('PUT')

        <label style="font-size:13px;font-weight:600;color:var(--text);margin-bottom:6px;display:block">ملاحظات الأدمن:</label>
        <textarea class="inline-notes" name="admin_notes" placeholder="مثال: تم استلام الصورة على واتساب / الرقم غير مطابق">{{ old('admin_notes') }}</textarea>

        <div class="payment-card-actions">
          <button type="submit" name="decision" value="approve" class="btn btn-success" onclick="return confirm('تمت مراجعة إثبات الدفع على واتساب؟')">
            ✓ موافقة وفتح المحتوى
          </button>

          <button type="submit" name="decision" value="reject" class="btn btn-danger" onclick="return confirm('هل أنت متأكد من رفض هذا الدفع؟')">
            ✗ رفض
          </button>
        </div>
      </form>
    @endif
  </div>
@empty
  <div class="empty-state" style="background:var(--card);border-radius:var(--radius-lg);border:1px solid var(--border-light)">
    <div class="empty-icon">✅</div>
    <div class="empty-title">لا توجد طلبات {{ request('status') === 'confirmed' ? 'مؤكدة' : (request('status') === 'failed' ? 'مرفوضة' : 'معلقة') }}</div>
    <div class="empty-text">كل شيء تمام! 🎉</div>
  </div>
@endforelse
@endsection

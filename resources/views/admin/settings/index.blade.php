@extends('admin.layout')
@section('title', 'الإعدادات')
@section('content')
<form method="POST" action="{{ route('admin.settings.update') }}">
  @csrf @method('PUT')

  <div class="card" style="margin-bottom:24px">
    <div class="card-header"><div class="card-title">🏷 معلومات المنصة</div></div>
    <div class="card-body">
      <div class="form-grid">
        <div class="form-group"><label class="form-label">اسم المنصة (عربي)</label><input type="text" name="platform_name_ar" value="{{ old('platform_name_ar', $settings['platform_name_ar'] ?? 'إدراك') }}" class="form-input"></div>
        <div class="form-group"><label class="form-label">اسم المنصة (إنجليزي)</label><input type="text" name="platform_name_en" value="{{ old('platform_name_en', $settings['platform_name_en'] ?? 'Idraak') }}" class="form-input"></div>
      </div>
    </div>
  </div>

  <div class="card" style="margin-bottom:24px">
    <div class="card-header"><div class="card-title">📞 بيانات التواصل</div></div>
    <div class="card-body">
      <div class="form-grid">
        <div class="form-group"><label class="form-label">إيميل الدعم</label><input type="email" name="support_email" value="{{ old('support_email', $settings['support_email'] ?? '') }}" class="form-input" dir="ltr"></div>
        <div class="form-group"><label class="form-label">رقم الهاتف</label><input type="text" name="support_phone" value="{{ old('support_phone', $settings['support_phone'] ?? '') }}" class="form-input" dir="ltr"></div>
        <div class="form-group"><label class="form-label">رقم واتساب</label><input type="text" name="whatsapp_number" value="{{ old('whatsapp_number', $settings['whatsapp_number'] ?? '') }}" class="form-input" dir="ltr"></div>
      </div>
    </div>
  </div>

  <div class="card" style="margin-bottom:24px">
    <div class="card-header"><div class="card-title">💳 بيانات الدفع اليدوي</div></div>
    <div class="card-body">
      <div class="form-grid">
        <div class="form-group"><label class="form-label">رقم فودافون كاش</label><input type="text" name="vodafone_number" value="{{ old('vodafone_number', $settings['vodafone_number'] ?? '') }}" class="form-input" dir="ltr"></div>
        <div class="form-group"><label class="form-label">حساب InstaPay</label><input type="text" name="instapay_handle" value="{{ old('instapay_handle', $settings['instapay_handle'] ?? '') }}" class="form-input" dir="ltr"></div>
        <div class="form-group full"><label class="form-label">تعليمات الدفع (عربي)</label><textarea name="payment_instructions_ar" class="form-textarea" rows="3">{{ old('payment_instructions_ar', $settings['payment_instructions_ar'] ?? '') }}</textarea></div>
        <div class="form-group full"><label class="form-label">تعليمات الدفع (إنجليزي)</label><textarea name="payment_instructions_en" class="form-textarea" rows="3">{{ old('payment_instructions_en', $settings['payment_instructions_en'] ?? '') }}</textarea></div>
      </div>
    </div>
  </div>

  <div class="card" style="margin-bottom:24px">
    <div class="card-header"><div class="card-title">⚙️ عام</div></div>
    <div class="card-body">
      <div class="form-group">
        <label class="form-label">وضع الصيانة</label>
        <div style="display:flex;align-items:center;gap:12px">
          <div class="toggle {{ ($settings['maintenance_mode'] ?? false) ? 'on' : '' }}" id="maintenanceToggle" onclick="this.classList.toggle('on');document.getElementById('maintenanceInput').value=this.classList.contains('on')?'1':'0'"></div>
          <input type="hidden" name="maintenance_mode" id="maintenanceInput" value="{{ $settings['maintenance_mode'] ?? '0' }}">
          <span style="font-size:13px;color:var(--text-muted)">تفعيل وضع الصيانة يمنع الطلاب من الوصول للموقع</span>
        </div>
      </div>
    </div>
  </div>

  <div class="form-actions" style="border:none;padding-top:0">
    <button type="submit" class="btn btn-primary" style="padding:12px 40px">💾 حفظ الإعدادات</button>
  </div>
</form>
@endsection

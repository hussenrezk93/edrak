@extends('admin.layout')
@section('title', 'إضافة درس')
@section('content')
<div class="card">
  <div class="card-header"><div class="card-title">📖 بيانات الدرس الجديد</div></div>
  <div class="card-body">
    <form method="POST" action="{{ route('admin.lessons.store') }}">
      @csrf
      <div class="form-grid">
        <div class="form-group"><label class="form-label">العنوان بالعربي <span class="req">*</span></label><input type="text" name="title_ar" value="{{ old('title_ar') }}" class="form-input" required></div>
        <div class="form-group"><label class="form-label">العنوان بالإنجليزي</label><input type="text" name="title_en" value="{{ old('title_en') }}" class="form-input"></div>
        <div class="form-group"><label class="form-label">الوصف بالعربي</label><textarea name="description_ar" class="form-textarea">{{ old('description_ar') }}</textarea></div>
        <div class="form-group"><label class="form-label">الوصف بالإنجليزي</label><textarea name="description_en" class="form-textarea">{{ old('description_en') }}</textarea></div>
        <div class="form-group"><label class="form-label">المعلم <span class="req">*</span></label><select name="teacher_id" class="form-select" required><option value="">اختر</option>@foreach(($teachers ?? []) as $t)<option value="{{ $t->id }}" {{ old('teacher_id')==$t->id?'selected':'' }}>{{ $t->name }}</option>@endforeach</select></div>
        <div class="form-group"><label class="form-label">الكورس</label><select name="course_id" class="form-select"><option value="">بدون كورس (درس مستقل)</option>@foreach(($courses ?? []) as $c)<option value="{{ $c->id }}" {{ old('course_id')==$c->id?'selected':'' }}>{{ $c->title_ar }}</option>@endforeach</select></div>
        <div class="form-group"><label class="form-label">التصنيف</label><select name="category_id" class="form-select"><option value="">بدون تصنيف</option>@foreach(($categories ?? []) as $cat)<option value="{{ $cat->id }}" {{ old('category_id')==$cat->id?'selected':'' }}>{{ $cat->name_ar }}</option>@endforeach</select></div>
        <div class="form-group"><label class="form-label">السعر (ج.م) <span class="req">*</span></label><input type="number" name="price" value="{{ old('price') }}" class="form-input" min="1" step="0.01" required></div>
        <div class="form-group full"><label class="form-label">رابط الفيديو</label><input type="text" name="video_url" value="{{ old('video_url') }}" class="form-input" placeholder="https://vimeo.com/..." dir="ltr"><div class="form-hint">YouTube (غير مدرج) أو Vimeo أو Bunny CDN</div></div>
        <div class="form-group"><label class="form-label">المدة (دقائق)</label><input type="number" name="duration_minutes" value="{{ old('duration_minutes', 0) }}" class="form-input" min="0"></div>
        <div class="form-group"><label class="form-label">مدة الوصول (أيام)</label><input type="number" name="access_days" value="{{ old('access_days', 365) }}" class="form-input" min="1"></div>
        <div class="form-group"><label class="form-label">المستوى</label><select name="level" class="form-select"><option value="">—</option><option value="beginner" {{ old('level')=='beginner'?'selected':'' }}>مبتدئ</option><option value="intermediate" {{ old('level')=='intermediate'?'selected':'' }}>متوسط</option><option value="advanced" {{ old('level')=='advanced'?'selected':'' }}>متقدم</option></select></div>
        <div class="form-group"><label class="form-label">رابط الصورة المصغرة</label><input type="text" name="thumbnail" value="{{ old('thumbnail') }}" class="form-input" dir="ltr"></div>
        <div class="form-group full"><label class="form-check"><input type="checkbox" name="is_published" value="1" {{ old('is_published') ? 'checked' : '' }}> نشر الدرس مباشرة</label></div>
      </div>
      <div class="form-actions">
        <a href="{{ route('admin.lessons.index') }}" class="btn btn-secondary">إلغاء</a>
        <button type="submit" class="btn btn-primary">حفظ الدرس</button>
      </div>
    </form>
  </div>
</div>
@endsection

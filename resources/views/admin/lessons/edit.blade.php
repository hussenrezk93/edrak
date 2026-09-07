@extends('admin.layout')
@section('title', 'تعديل درس')
@section('content')
<div class="card">
  <div class="card-header">
    <div class="card-title">✏️ تعديل: {{ $lesson->title_ar ?? '' }}</div>
    <form method="POST" action="{{ route('admin.lessons.destroy', $lesson) }}" onsubmit="return confirm('حذف هذا الدرس؟')">@csrf @method('DELETE')<button type="submit" class="btn btn-danger btn-sm">🗑 حذف</button></form>
  </div>
  <div class="card-body">
    <form method="POST" action="{{ route('admin.lessons.update', $lesson) }}">
      @csrf @method('PUT')
      <div class="form-grid">
        <div class="form-group"><label class="form-label">العنوان بالعربي <span class="req">*</span></label><input type="text" name="title_ar" value="{{ old('title_ar', $lesson->title_ar) }}" class="form-input" required></div>
        <div class="form-group"><label class="form-label">العنوان بالإنجليزي</label><input type="text" name="title_en" value="{{ old('title_en', $lesson->title_en) }}" class="form-input"></div>
        <div class="form-group"><label class="form-label">الوصف بالعربي</label><textarea name="description_ar" class="form-textarea">{{ old('description_ar', $lesson->description_ar) }}</textarea></div>
        <div class="form-group"><label class="form-label">الوصف بالإنجليزي</label><textarea name="description_en" class="form-textarea">{{ old('description_en', $lesson->description_en) }}</textarea></div>
        <div class="form-group"><label class="form-label">المعلم <span class="req">*</span></label><select name="teacher_id" class="form-select" required><option value="">اختر</option>@foreach(($teachers ?? []) as $t)<option value="{{ $t->id }}" {{ old('teacher_id',$lesson->teacher_id)==$t->id?'selected':'' }}>{{ $t->name }}</option>@endforeach</select></div>
        <div class="form-group"><label class="form-label">الكورس</label><select name="course_id" class="form-select"><option value="">بدون كورس</option>@foreach(($courses ?? []) as $c)<option value="{{ $c->id }}" {{ old('course_id',$lesson->course_id)==$c->id?'selected':'' }}>{{ $c->title_ar }}</option>@endforeach</select></div>
        <div class="form-group"><label class="form-label">التصنيف</label><select name="category_id" class="form-select"><option value="">—</option>@foreach(($categories ?? []) as $cat)<option value="{{ $cat->id }}" {{ old('category_id',$lesson->category_id)==$cat->id?'selected':'' }}>{{ $cat->name_ar }}</option>@endforeach</select></div>
        <div class="form-group"><label class="form-label">السعر (ج.م) <span class="req">*</span></label><input type="number" name="price" value="{{ old('price', $lesson->price) }}" class="form-input" min="1" step="0.01" required></div>
        <div class="form-group full"><label class="form-label">رابط الفيديو</label><input type="text" name="video_url" value="{{ old('video_url', $lesson->video_url) }}" class="form-input" dir="ltr"></div>
        <div class="form-group"><label class="form-label">المدة (دقائق)</label><input type="number" name="duration_minutes" value="{{ old('duration_minutes', $lesson->duration_minutes) }}" class="form-input" min="0"></div>
        <div class="form-group"><label class="form-label">مدة الوصول (أيام)</label><input type="number" name="access_days" value="{{ old('access_days', $lesson->access_days) }}" class="form-input" min="1"></div>
        <div class="form-group"><label class="form-label">المستوى</label><select name="level" class="form-select"><option value="">—</option><option value="beginner" {{ old('level',$lesson->level)=='beginner'?'selected':'' }}>مبتدئ</option><option value="intermediate" {{ old('level',$lesson->level)=='intermediate'?'selected':'' }}>متوسط</option><option value="advanced" {{ old('level',$lesson->level)=='advanced'?'selected':'' }}>متقدم</option></select></div>
        <div class="form-group"><label class="form-label">الصورة المصغرة</label><input type="text" name="thumbnail" value="{{ old('thumbnail', $lesson->thumbnail) }}" class="form-input" dir="ltr"></div>
        <div class="form-group full"><label class="form-check"><input type="checkbox" name="is_published" value="1" {{ old('is_published', $lesson->is_published) ? 'checked' : '' }}> منشور</label></div>
      </div>
      <div class="form-actions"><a href="{{ route('admin.lessons.index') }}" class="btn btn-secondary">إلغاء</a><button type="submit" class="btn btn-primary">حفظ التعديلات</button></div>
    </form>
  </div>
</div>
@endsection

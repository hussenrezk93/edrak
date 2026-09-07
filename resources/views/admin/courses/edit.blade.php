@extends('admin.layout')
@section('title', 'تعديل كورس')
@section('content')
<div class="card">
  <div class="card-header">
    <div class="card-title">✏️ تعديل: {{ $course->title_ar ?? '' }}</div>
    <form method="POST" action="{{ route('admin.courses.destroy', $course) }}" onsubmit="return confirm('هل أنت متأكد من حذف هذا الكورس؟')">@csrf @method('DELETE')<button type="submit" class="btn btn-danger btn-sm">🗑 حذف</button></form>
  </div>
  <div class="card-body">
    <form method="POST" action="{{ route('admin.courses.update', $course) }}">
      @csrf @method('PUT')
      <div class="form-grid">
        <div class="form-group"><label class="form-label">العنوان بالعربي <span class="req">*</span></label><input type="text" name="title_ar" value="{{ old('title_ar', $course->title_ar) }}" class="form-input" required></div>
        <div class="form-group"><label class="form-label">العنوان بالإنجليزي</label><input type="text" name="title_en" value="{{ old('title_en', $course->title_en) }}" class="form-input"></div>
        <div class="form-group"><label class="form-label">الوصف بالعربي</label><textarea name="description_ar" class="form-textarea">{{ old('description_ar', $course->description_ar) }}</textarea></div>
        <div class="form-group"><label class="form-label">الوصف بالإنجليزي</label><textarea name="description_en" class="form-textarea">{{ old('description_en', $course->description_en) }}</textarea></div>
        <div class="form-group"><label class="form-label">المعلم <span class="req">*</span></label><select name="teacher_id" class="form-select" required><option value="">اختر المعلم</option>@foreach(($teachers ?? []) as $t)<option value="{{ $t->id }}" {{ old('teacher_id', $course->teacher_id)==$t->id?'selected':'' }}>{{ $t->name }}</option>@endforeach</select></div>
        <div class="form-group"><label class="form-label">التصنيف</label><select name="category_id" class="form-select"><option value="">بدون تصنيف</option>@foreach(($categories ?? []) as $c)<option value="{{ $c->id }}" {{ old('category_id', $course->category_id)==$c->id?'selected':'' }}>{{ $c->name_ar }}</option>@endforeach</select></div>
        <div class="form-group"><label class="form-label">السعر (ج.م) <span class="req">*</span></label><input type="number" name="price" value="{{ old('price', $course->price) }}" class="form-input" min="1" step="0.01" required></div>
        <div class="form-group"><label class="form-label">السعر الأصلي (ج.م)</label><input type="number" name="original_price" value="{{ old('original_price', $course->original_price) }}" class="form-input" min="0" step="0.01"></div>
        <div class="form-group full"><label class="form-label">رابط الصورة المصغرة</label><input type="text" name="thumbnail" value="{{ old('thumbnail', $course->thumbnail) }}" class="form-input" dir="ltr"></div>
        <div class="form-group full"><label class="form-check"><input type="checkbox" name="is_published" value="1" {{ old('is_published', $course->is_published) ? 'checked' : '' }}> منشور</label></div>
      </div>
      <div class="form-actions">
        <a href="{{ route('admin.courses.index') }}" class="btn btn-secondary">إلغاء</a>
        <button type="submit" class="btn btn-primary">حفظ التعديلات</button>
      </div>
    </form>
  </div>
</div>
@endsection

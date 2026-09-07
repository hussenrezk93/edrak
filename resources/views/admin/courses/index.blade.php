@extends('admin.layout')
@section('title', 'إدارة الكورسات')
@section('content')

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px">
  <div></div>
  <a href="{{ route('admin.courses.create') }}" class="btn btn-primary">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" style="width:16px;height:16px">
      <line x1="12" y1="5" x2="12" y2="19"/>
      <line x1="5" y1="12" x2="19" y2="12"/>
    </svg>
    إضافة كورس
  </a>
</div>

<div class="card">
  <div class="card-body" style="padding-bottom:0">
    <form method="GET" class="filters">
      <input type="text" name="search" value="{{ request('search') }}" placeholder="ابحث عن كورس..." class="filter-input">

      <select name="category" class="filter-select" onchange="this.form.submit()">
        <option value="">كل التصنيفات</option>
        @foreach(($categories ?? []) as $cat)
          <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name_ar }}</option>
        @endforeach
      </select>

      <select name="status" class="filter-select" onchange="this.form.submit()">
        <option value="">كل الحالات</option>
        <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>منشور</option>
        <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>مسودة</option>
      </select>

      <button type="submit" class="btn btn-secondary btn-sm">بحث</button>
      @if(request()->hasAny(['search', 'category', 'status']))
        <a href="{{ route('admin.courses.index') }}" class="btn btn-ghost btn-sm">مسح الفلاتر</a>
      @endif
    </form>
  </div>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th></th>
          <th>العنوان العربي</th>
          <th>العنوان الإنجليزي</th>
          <th>المعلم</th>
          <th>التصنيف</th>
          <th>السعر</th>
          <th>الدروس</th>
          <th>الحالة</th>
          <th>التاريخ</th>
          <th>إجراءات</th>
        </tr>
      </thead>
      <tbody>
        @forelse(($courses ?? []) as $course)
          <tr>
            <td>
              @if(!empty($course->thumbnail))
                <img src="{{ $course->thumbnail }}" alt="" style="width:44px;height:44px;object-fit:cover;border-radius:10px">
              @else
                <div class="td-thumb-placeholder">📦</div>
              @endif
            </td>
            <td class="td-title">{{ $course->title_ar }}</td>
            <td>{{ $course->title_en ?? '—' }}</td>
            <td>{{ $course->teacher->name ?? '—' }}</td>
            <td>{{ $course->category->name_ar ?? '—' }}</td>
            <td>{{ number_format($course->price, 2) }} ج.م</td>
            <td>{{ $course->lessons_count ?? $course->lessons->count() ?? 0 }}</td>
            <td>
              @if($course->is_published)
                <span class="badge badge-published">منشور</span>
              @else
                <span class="badge badge-draft">مسودة</span>
              @endif
            </td>
            <td>{{ $course->created_at ? $course->created_at->format('Y/m/d') : '—' }}</td>
            <td>
              <div class="action-group">
                <a href="{{ route('courses.show', $course) }}" class="btn btn-ghost btn-xs" title="عرض">👁</a>
                <a href="{{ route('admin.courses.edit', $course) }}" class="btn btn-ghost btn-xs" title="تعديل">✏️</a>
                <form method="POST" action="{{ route('admin.courses.destroy', $course) }}" onsubmit="return confirm('هل أنت متأكد من حذف هذا الكورس؟')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-ghost btn-xs" title="حذف">🗑</button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="10">
              <div class="empty-state">
                <div class="empty-icon">📦</div>
                <div class="empty-title">لا توجد كورسات</div>
                <div class="empty-text">ابدأ بإضافة أول كورس على المنصة.</div>
                <a href="{{ route('admin.courses.create') }}" class="btn btn-primary btn-sm">إضافة كورس</a>
              </div>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection

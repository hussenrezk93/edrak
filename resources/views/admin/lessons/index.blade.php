@extends('admin.layout')
@section('title', 'إدارة الدروس')
@section('content')

<div style="display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:20px;flex-wrap:wrap">
  <div>
    <h2 style="margin:0;color:var(--ink);font-size:22px;font-weight:800">إدارة الدروس</h2>
    <div style="color:var(--text-muted);font-size:13px;margin-top:4px">عرض وتعديل وحذف الدروس وربطها بالكورسات.</div>
  </div>

  <a href="{{ route('admin.lessons.create') }}" class="btn btn-primary">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" style="width:16px;height:16px">
      <line x1="12" y1="5" x2="12" y2="19"/>
      <line x1="5" y1="12" x2="19" y2="12"/>
    </svg>
    إضافة درس
  </a>
</div>

<div class="card">
  <div class="card-body" style="padding-bottom:0">
    <form method="GET" class="filters">
      <input
        type="text"
        name="search"
        value="{{ request('search') }}"
        placeholder="ابحث عن درس..."
        class="filter-input"
      >

      <select name="course" class="filter-select" onchange="this.form.submit()">
        <option value="">كل الكورسات</option>
        @foreach(($courses ?? []) as $c)
          <option value="{{ $c->id }}" {{ (string) request('course') === (string) $c->id ? 'selected' : '' }}>
            {{ $c->title_ar }}
          </option>
        @endforeach
      </select>

      <select name="category" class="filter-select" onchange="this.form.submit()">
        <option value="">كل التصنيفات</option>
        @foreach(($categories ?? []) as $cat)
          <option value="{{ $cat->id }}" {{ (string) request('category') === (string) $cat->id ? 'selected' : '' }}>
            {{ $cat->name_ar }}
          </option>
        @endforeach
      </select>

      <select name="status" class="filter-select" onchange="this.form.submit()">
        <option value="">كل الحالات</option>
        <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>منشور</option>
        <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>مسودة</option>
      </select>

      <button type="submit" class="btn btn-secondary btn-sm">بحث</button>

      @if(request()->hasAny(['search', 'course', 'category', 'status']))
        <a href="{{ route('admin.lessons.index') }}" class="btn btn-ghost btn-sm">مسح الفلاتر</a>
      @endif
    </form>
  </div>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th></th>
          <th>الدرس</th>
          <th>الكورس</th>
          <th>المعلم</th>
          <th>التصنيف</th>
          <th>السعر</th>
          <th>الفيديو</th>
          <th>المدة</th>
          <th>الوصول</th>
          <th>المستوى</th>
          <th>الحالة</th>
          <th>إجراءات</th>
        </tr>
      </thead>

      <tbody>
        @forelse(($lessons ?? []) as $lesson)
          <tr>
            <td>
              @if(!empty($lesson->thumbnail))
                <img src="{{ $lesson->thumbnail }}" alt="{{ $lesson->title_ar }}" style="width:48px;height:48px;object-fit:cover;border-radius:12px;border:1px solid var(--border-light)">
              @else
                <div class="td-thumb-placeholder">📖</div>
              @endif
            </td>

            <td class="td-title">
              <div>{{ $lesson->title_ar }}</div>
              @if(!empty($lesson->title_en))
                <div style="font-size:12px;color:var(--text-muted);margin-top:3px;direction:ltr;text-align:right">{{ $lesson->title_en }}</div>
              @endif
            </td>

            <td>{{ $lesson->course->title_ar ?? '—' }}</td>
            <td>{{ $lesson->teacher->name ?? '—' }}</td>
            <td>{{ $lesson->category->name_ar ?? '—' }}</td>
            <td>{{ number_format((float) $lesson->price) }} ج.م</td>

            <td>
              @if(!empty($lesson->video_url))
                <span class="badge badge-success">موجود</span>
              @else
                <span class="badge badge-warning">غير مضاف</span>
              @endif
            </td>

            <td>{{ $lesson->duration_minutes ? $lesson->duration_minutes . ' د' : '—' }}</td>
            <td>{{ $lesson->access_days ? $lesson->access_days . ' يوم' : 'غير محدد' }}</td>
            <td>{{ $lesson->level ?? '—' }}</td>

            <td>
              @if($lesson->is_published)
                <span class="badge badge-published">منشور</span>
              @else
                <span class="badge badge-draft">مسودة</span>
              @endif
            </td>

            <td>
              <div class="action-group">
                <a href="{{ route('lessons.show', $lesson) }}" class="btn btn-ghost btn-xs" title="عرض">👁</a>
                <a href="{{ route('admin.lessons.edit', $lesson) }}" class="btn btn-ghost btn-xs" title="تعديل">✏️</a>
                <form method="POST" action="{{ route('admin.lessons.destroy', $lesson) }}" onsubmit="return confirm('هل أنت متأكد من حذف هذا الدرس؟')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-ghost btn-xs" title="حذف">🗑</button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="12">
              <div class="empty-state">
                <div class="empty-icon">📖</div>
                <div class="empty-title">لا توجد دروس</div>
                <div class="empty-text">ابدأ بإضافة أول درس على المنصة.</div>
                <a href="{{ route('admin.lessons.create') }}" class="btn btn-primary btn-sm">إضافة درس</a>
              </div>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  @if(isset($lessons) && method_exists($lessons, 'links'))
    <div style="padding:16px 20px;border-top:1px solid var(--border-light)">
      {{ $lessons->links() }}
    </div>
  @endif
</div>

@endsection

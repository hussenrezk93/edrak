@extends('admin.layout')
@section('title', 'إدارة المستخدمين')
@section('content')

<div class="card">
  <div class="card-body" style="padding-bottom:0">
    <form method="GET" class="filters">
      <input type="text" name="search" value="{{ request('search') }}" placeholder="ابحث بالاسم أو الإيميل..." class="filter-input">

      <select name="role" class="filter-select" onchange="this.form.submit()">
        <option value="">كل الأدوار</option>
        <option value="student" {{ request('role') == 'student' ? 'selected' : '' }}>طالب</option>
        <option value="teacher" {{ request('role') == 'teacher' ? 'selected' : '' }}>معلم</option>
        <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>أدمن</option>
      </select>

      <button type="submit" class="btn btn-secondary btn-sm">بحث</button>
      @if(request()->hasAny(['search', 'role']))
        <a href="{{ route('admin.users.index') }}" class="btn btn-ghost btn-sm">مسح الفلاتر</a>
      @endif
    </form>
  </div>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>الاسم</th>
          <th>الإيميل</th>
          <th>الدور الحالي</th>
          <th>المشتريات</th>
          <th>تاريخ التسجيل</th>
          <th>تغيير الدور</th>
        </tr>
      </thead>
      <tbody>
        @forelse(($users ?? []) as $user)
          <tr>
            <td class="td-title">{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td><span class="badge badge-{{ $user->role }}">{{ $user->role }}</span></td>
            <td>{{ $user->purchases_count ?? 0 }}</td>
            <td>{{ $user->created_at ? $user->created_at->format('Y/m/d') : '—' }}</td>
            <td>
              <form method="POST" action="{{ route('admin.users.update-role', $user) }}" style="display:flex;gap:6px;align-items:center" onsubmit="return confirm('هل تريد تغيير دور هذا المستخدم؟')">
                @csrf
                @method('PUT')
                <select name="role" class="filter-select" style="min-width:100px;padding:6px 10px;font-size:12px">
                  <option value="student" {{ $user->role == 'student' ? 'selected' : '' }}>طالب</option>
                  <option value="teacher" {{ $user->role == 'teacher' ? 'selected' : '' }}>معلم</option>
                  <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>أدمن</option>
                </select>
                <button type="submit" class="btn btn-primary btn-xs">حفظ</button>
              </form>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="6">
              <div class="empty-state">
                <div class="empty-icon">👥</div>
                <div class="empty-title">لا يوجد مستخدمين</div>
              </div>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection

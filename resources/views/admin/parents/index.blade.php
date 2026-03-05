@extends('layouts.admin')
@section('title', 'أولياء الأمور')
@section('page-title', 'إدارة أولياء الأمور')

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;">
  <h2 style="font-size:24px;font-weight:900;">أولياء الأمور</h2>
  <a href="{{ route('admin.parents.create') }}" class="btn btn-primary">
    <i class="fas fa-plus"></i> إضافة ولي أمر
  </a>
</div>

<div class="card">
  <div class="card-body" style="padding:0;">
    <table class="data-table">
      <thead>
        <tr>
          <th>ولي الأمر</th>
          <th>البريد الإلكتروني</th>
          <th>الهاتف</th>
          <th>عدد الأبناء</th>
          <th>تاريخ التسجيل</th>
          <th>الإجراءات</th>
        </tr>
      </thead>
      <tbody>
        @forelse($parents as $parent)
        <tr>
          <td>
            <div style="display:flex;align-items:center;gap:10px;">
              <img src="https://ui-avatars.com/api/?name={{ urlencode($parent->name) }}&background=6c63ff&color=fff&size=34" class="avatar" alt="">
              <span style="font-weight:600;">{{ $parent->name }}</span>
            </div>
          </td>
          <td>{{ $parent->email }}</td>
          <td>{{ $parent->phone ?? '-' }}</td>
          <td><span class="badge-pill badge-blue">{{ $parent->children_count ?? 0 }}</span></td>
          <td>{{ $parent->created_at->format('Y-m-d') }}</td>
          <td>
            <div style="display:flex;gap:6px;">
              <a href="{{ route('admin.parents.show', $parent) }}" class="btn btn-ghost btn-sm"><i class="fas fa-eye"></i></a>
              <a href="{{ route('admin.parents.edit', $parent) }}" class="btn btn-ghost btn-sm"><i class="fas fa-edit"></i></a>
            </div>
          </td>
        </tr>
        @empty
        <tr><td colspan="6" style="text-align:center;padding:40px;color:var(--text-muted);">لا يوجد أولياء أمور</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<div style="margin-top:20px;">
  {{ $parents->links('pagination.custom') }}
</div>
@endsection

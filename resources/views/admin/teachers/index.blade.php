@extends('layouts.admin')
@section('title', 'المدرسون')
@section('page-title', 'إدارة المدرسين')

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;">
  <h2 style="font-size:24px;font-weight:900;">المدرسون</h2>
  <a href="{{ route('admin.teachers.create') }}" class="btn btn-primary">
    <i class="fas fa-plus"></i> إضافة مدرس
  </a>
</div>

<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:18px;">
  @forelse($teachers as $teacher)
  <div class="card">
    <div class="card-body">
      <div style="text-align:center;margin-bottom:16px;">
        <img src="https://ui-avatars.com/api/?name={{ urlencode($teacher->name) }}&background=6c63ff&color=fff&size=80" style="width:80px;height:80px;border-radius:16px;margin-bottom:12px;" alt="">
        <h3 style="font-size:16px;font-weight:800;margin-bottom:4px;">{{ $teacher->name }}</h3>
        <p style="font-size:12px;color:var(--text-muted);">{{ $teacher->email }}</p>
      </div>

      <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:10px;margin-bottom:14px;">
        <div style="text-align:center;padding:10px;background:var(--surface-3);border-radius:8px;">
          <div style="font-size:20px;font-weight:900;color:var(--accent);">{{ $teacher->batches_count ?? 0 }}</div>
          <div style="font-size:11px;color:var(--text-muted);">دفعة</div>
        </div>
        <div style="text-align:center;padding:10px;background:var(--surface-3);border-radius:8px;">
          <div style="font-size:20px;font-weight:900;color:var(--accent-3);">{{ $teacher->lessons_count ?? 0 }}</div>
          <div style="font-size:11px;color:var(--text-muted);">درس</div>
        </div>
      </div>

      <div style="display:flex;gap:6px;">
        <a href="{{ route('admin.teachers.edit', $teacher) }}" class="btn btn-ghost btn-sm" style="flex:1;">
          <i class="fas fa-edit"></i> تعديل
        </a>
      </div>
    </div>
  </div>
  @empty
  <div style="grid-column:1/-1;text-align:center;padding:60px;color:var(--text-muted);">
    <i class="fas fa-chalkboard-teacher" style="font-size:48px;margin-bottom:16px;opacity:.3;"></i>
    <p>لا يوجد مدرسون</p>
  </div>
  @endforelse
</div>

<div style="margin-top:24px;">
  {{ $teachers->links('pagination.custom') }}
</div>
@endsection

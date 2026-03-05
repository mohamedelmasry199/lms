@extends('layouts.admin')
@section('title', 'الامتحانات')
@section('page-title', 'إدارة الامتحانات')

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;">
  <h2 style="font-size:24px;font-weight:900;">الامتحانات</h2>
  <a href="{{ route('admin.exams.create') }}" class="btn btn-primary">
    <i class="fas fa-plus"></i> امتحان جديد
  </a>
</div>

<div style="display:grid;grid-template-columns:repeat(2,1fr);gap:18px;">
  @forelse($exams as $exam)
  <div class="card">
    <div class="card-body">
      <div style="display:flex;justify-content:space-between;align-items:start;margin-bottom:12px;">
        <h3 style="font-size:16px;font-weight:700;">{{ $exam->title }}</h3>
        <span class="badge-pill {{ $exam->is_published ? 'badge-green' : 'badge-yellow' }}">
          {{ $exam->is_published ? 'منشور' : 'مسودة' }}
        </span>
      </div>
      <p style="font-size:13px;color:var(--text-muted);margin-bottom:14px;">{{ Str::limit($exam->description, 100) }}</p>
      
      <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-bottom:14px;">
        <div style="text-align:center;padding:10px;background:var(--surface-3);border-radius:8px;">
          <div style="font-size:20px;font-weight:900;color:var(--accent);">{{ $exam->questions_count ?? 0 }}</div>
          <div style="font-size:11px;color:var(--text-muted);">سؤال</div>
        </div>
        <div style="text-align:center;padding:10px;background:var(--surface-3);border-radius:8px;">
          <div style="font-size:20px;font-weight:900;color:var(--accent-3);">{{ $exam->duration }}</div>
          <div style="font-size:11px;color:var(--text-muted);">دقيقة</div>
        </div>
        <div style="text-align:center;padding:10px;background:var(--surface-3);border-radius:8px;">
          <div style="font-size:20px;font-weight:900;color:var(--accent-2);">{{ $exam->attempts_count ?? 0 }}</div>
          <div style="font-size:11px;color:var(--text-muted);">محاولة</div>
        </div>
      </div>

      <div style="display:flex;gap:6px;">
        <a href="{{ route('admin.exams.show', $exam) }}" class="btn btn-ghost btn-sm"><i class="fas fa-eye"></i> عرض</a>
        <a href="{{ route('admin.exams.edit', $exam) }}" class="btn btn-ghost btn-sm"><i class="fas fa-edit"></i> تعديل</a>
        <a href="{{ route('admin.exams.results', $exam) }}" class="btn btn-ghost btn-sm"><i class="fas fa-chart-bar"></i> النتائج</a>
      </div>
    </div>
  </div>
  @empty
  <div style="grid-column:1/-1;text-align:center;padding:60px;color:var(--text-muted);">
    <i class="fas fa-file-alt" style="font-size:48px;margin-bottom:16px;opacity:.3;"></i>
    <p>لا توجد امتحانات</p>
  </div>
  @endforelse
</div>

<div style="margin-top:24px;">
  {{ $exams->links('pagination.custom') }}
</div>
@endsection

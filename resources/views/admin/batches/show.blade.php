@extends('layouts.admin')
@section('title', 'تفاصيل الدفعة')
@section('page-title', $batch->name)

@section('content')
<div class="stats-grid" style="margin-bottom:24px;">
  <div class="stat-card" style="--c1:var(--accent);">
    <div class="stat-card-header">
      <div class="stat-card-icon" style="background:var(--accent);"><i class="fas fa-users"></i></div>
    </div>
    <div class="stat-card-value">{{ $batch->students->count() }}</div>
    <div class="stat-card-label">عدد الطلاب</div>
  </div>

  <div class="stat-card" style="--c1:var(--accent-3);">
    <div class="stat-card-header">
      <div class="stat-card-icon" style="background:var(--accent-3);"><i class="fas fa-book-open"></i></div>
    </div>
    <div class="stat-card-value">{{ $batch->lessons_count ?? 0 }}</div>
    <div class="stat-card-label">عدد الدروس</div>
  </div>

  <div class="stat-card" style="--c1:var(--accent-2);">
    <div class="stat-card-header">
      <div class="stat-card-icon" style="background:var(--accent-2);"><i class="fas fa-file-alt"></i></div>
    </div>
    <div class="stat-card-value">{{ $batch->exams_count ?? 0 }}</div>
    <div class="stat-card-label">عدد الامتحانات</div>
  </div>

  <div class="stat-card" style="--c1:var(--accent-4);">
    <div class="stat-card-header">
      <div class="stat-card-icon" style="background:var(--accent-4);"><i class="fas fa-chart-line"></i></div>
    </div>
    <div class="stat-card-value">{{ round($batch->students->avg('avg_score') ?? 0) }}%</div>
    <div class="stat-card-label">المعدل العام</div>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <h3 class="card-title"><i class="fas fa-users"></i> طلاب الدفعة</h3>
    <a href="{{ route('admin.students.create') }}?batch={{ $batch->id }}" class="btn btn-primary btn-sm">
      <i class="fas fa-plus"></i> إضافة طالب
    </a>
  </div>
  <div class="card-body" style="padding:0;">
    <table class="data-table">
      <thead>
        <tr>
          <th>الطالب</th>
          <th>البريد الإلكتروني</th>
          <th>النوع</th>
          <th>المعدل</th>
          <th>الإجراءات</th>
        </tr>
      </thead>
      <tbody>
        @forelse($batch->students as $student)
        <tr>
          <td>
            <div style="display:flex;align-items:center;gap:10px;">
              <img src="https://ui-avatars.com/api/?name={{ urlencode($student->name) }}&background=6c63ff&color=fff&size=34" class="avatar" alt="">
              <span style="font-weight:600;">{{ $student->name }}</span>
            </div>
          </td>
          <td>{{ $student->email }}</td>
          <td><span class="badge-pill {{ $student->profile?->type === 'online' ? 'badge-blue' : 'badge-yellow' }}">{{ $student->profile?->type === 'online' ? 'أونلاين' : 'سنتر' }}</span></td>
          <td><strong style="color:var(--accent);">{{ round($student->avg_score ?? 0) }}%</strong></td>
          <td>
            <a href="{{ route('admin.students.show', $student) }}" class="btn btn-ghost btn-sm">
              <i class="fas fa-eye"></i>
            </a>
          </td>
        </tr>
        @empty
        <tr><td colspan="5" style="text-align:center;padding:40px;color:var(--text-muted);">لا يوجد طلاب في هذه الدفعة</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection

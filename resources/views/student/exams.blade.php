@extends('layouts.student')
@section('title', 'الامتحانات')
@section('page-title', 'الامتحانات')

@section('content')
<div style="margin-bottom:24px;">
  <div style="display:inline-flex;gap:8px;background:var(--surface);border:1px solid var(--border);border-radius:10px;padding:4px;">
    <button class="btn btn-sm {{ $filter === 'available' ? 'btn-prim' : 'btn-ghost' }}" onclick="window.location='?filter=available'">متاحة</button>
    <button class="btn btn-sm {{ $filter === 'completed' ? 'btn-prim' : 'btn-ghost' }}" onclick="window.location='?filter=completed'">مكتملة</button>
    <button class="btn btn-sm {{ $filter === 'upcoming' ? 'btn-prim' : 'btn-ghost' }}" onclick="window.location='?filter=upcoming'">قادمة</button>
  </div>
</div>

<div style="display:grid;grid-template-columns:repeat(2,1fr);gap:18px;">
  @forelse($exams as $exam)
  <div class="card">
    <div class="card-bd">
      <div style="display:flex;justify-content:space-between;align-items:start;margin-bottom:12px;">
        <span class="exam-type-badge" style="background:rgba(124,107,255,.12);color:var(--accent);">
          <i class="fas fa-{{ $exam->type === 'quiz' ? 'question-circle' : 'file-alt' }}"></i>
          {{ $exam->type === 'quiz' ? 'اختبار' : 'امتحان' }}
        </span>
        @if($exam->user_attempt)
        <span class="pill pill-g"><i class="fas fa-check"></i> مكتمل</span>
        @endif
      </div>

      <h3 style="font-size:16px;font-weight:800;margin-bottom:8px;">{{ $exam->title }}</h3>
      <p style="font-size:13px;color:var(--muted);margin-bottom:16px;">{{ Str::limit($exam->description, 100) }}</p>

      <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-bottom:16px;">
        <div style="text-align:center;padding:10px;background:var(--surface2);border-radius:8px;">
          <div style="font-size:18px;font-weight:900;color:var(--accent);">{{ $exam->questions_count }}</div>
          <div style="font-size:11px;color:var(--muted);">سؤال</div>
        </div>
        <div style="text-align:center;padding:10px;background:var(--surface2);border-radius:8px;">
          <div style="font-size:18px;font-weight:900;color:var(--accent3);">{{ $exam->duration }}</div>
          <div style="font-size:11px;color:var(--muted);">دقيقة</div>
        </div>
        <div style="text-align:center;padding:10px;background:var(--surface2);border-radius:8px;">
          <div style="font-size:18px;font-weight:900;color:var(--accent2);">{{ $exam->total_marks }}</div>
          <div style="font-size:11px;color:var(--muted);">درجة</div>
        </div>
      </div>

      @if($exam->user_attempt)
      <div style="display:flex;gap:8px;">
        <a href="{{ route('student.exams.result', $exam->user_attempt) }}" class="btn btn-prim" style="flex:1;">
          <i class="fas fa-chart-bar"></i> عرض النتيجة ({{ round($exam->user_attempt->score) }}%)
        </a>
      </div>
      @else
      <a href="{{ route('student.exams.start', $exam) }}" class="btn btn-prim" style="width:100%;">
        <i class="fas fa-play"></i> بدء الامتحان
      </a>
      @endif
    </div>
  </div>
  @empty
  <div style="grid-column:1/-1;text-align:center;padding:60px;color:var(--muted);">
    <i class="fas fa-file-alt" style="font-size:48px;margin-bottom:16px;opacity:.3;"></i>
    <p>لا توجد امتحانات</p>
  </div>
  @endforelse
</div>

<div style="margin-top:24px;">
  {{ $exams->links('pagination.custom') }}
</div>
@endsection

@extends('layouts.admin')
@section('title', $exam->title)
@section('page-title', $exam->title)

@section('content')
<div class="grid-3">
  <div>
    <div class="card" style="margin-bottom:18px;">
      <div class="card-header">
        <h3 class="card-title"><i class="fas fa-info-circle"></i> معلومات الامتحان</h3>
      </div>
      <div class="card-body">
        <h2 style="font-size:20px;font-weight:800;margin-bottom:12px;">{{ $exam->title }}</h2>
        <p style="font-size:14px;color:var(--text-muted);line-height:1.7;margin-bottom:16px;">{{ $exam->description }}</p>
        
        <div style="display:flex;flex-direction:column;gap:10px;">
          <div style="display:flex;justify-content:space-between;padding:10px;background:var(--surface-3);border-radius:8px;">
            <span style="color:var(--text-muted);">الدفعة</span>
            <strong>{{ $exam->batch?->name ?? 'الكل' }}</strong>
          </div>
          <div style="display:flex;justify-content:space-between;padding:10px;background:var(--surface-3);border-radius:8px;">
            <span style="color:var(--text-muted);">النوع</span>
            <strong>{{ $exam->type }}</strong>
          </div>
          <div style="display:flex;justify-content:space-between;padding:10px;background:var(--surface-3);border-radius:8px;">
            <span style="color:var(--text-muted);">المدة</span>
            <strong>{{ $exam->duration_minutes }} دقيقة</strong>
          </div>
          <div style="display:flex;justify-content:space-between;padding:10px;background:var(--surface-3);border-radius:8px;">
            <span style="color:var(--text-muted);">الدرجات</span>
            <strong>{{ $exam->total_marks }} درجة</strong>
          </div>
          <div style="display:flex;justify-content:space-between;padding:10px;background:var(--surface-3);border-radius:8px;">
            <span style="color:var(--text-muted);">الحالة</span>
            <span class="badge-pill {{ $exam->is_published ? 'badge-green' : 'badge-yellow' }}">
              {{ $exam->is_published ? 'منشور' : 'مسودة' }}
            </span>
          </div>
        </div>

        <div style="margin-top:20px;display:flex;gap:8px;">
          <a href="{{ route('admin.exams.edit', $exam) }}" class="btn btn-primary" style="flex:1;">
            <i class="fas fa-edit"></i> تعديل
          </a>
          @if(!$exam->is_published)
          <form action="{{ route('admin.exams.publish', $exam) }}" method="POST" style="flex:1;">
            @csrf
            <button type="submit" class="btn btn-ghost" style="width:100%;">
              <i class="fas fa-check"></i> نشر
            </button>
          </form>
          @endif
        </div>
      </div>
    </div>
  </div>

  <div>
    <div class="card" style="margin-bottom:18px;">
      <div class="card-header">
        <h3 class="card-title"><i class="fas fa-question-circle"></i> الأسئلة</h3>
        <a href="{{ route('admin.exams.questions.create', $exam) }}" class="btn btn-primary btn-sm">
          <i class="fas fa-plus"></i> إضافة سؤال
        </a>
      </div>
      <div class="card-body">
        @forelse($exam->questions as $index => $question)
        <div style="padding:14px;background:var(--surface-3);border-radius:10px;margin-bottom:10px;">
          <div style="display:flex;justify-content:space-between;align-items:start;margin-bottom:8px;">
            <strong style="font-size:13px;">{{ $index + 1 }}. {{ Str::limit($question->question_text, 60) }}</strong>
            <span class="badge-pill badge-blue">{{ $question->marks }} درجة</span>
          </div>
          <div style="font-size:11px;color:var(--text-muted);">
            النوع: {{ $question->type === 'mcq' ? 'اختيار متعدد' : ($question->type === 'true_false' ? 'صح/خطأ' : 'مقالي') }}
          </div>
        </div>
        @empty
        <p style="text-align:center;color:var(--text-muted);padding:30px;">لا توجد أسئلة</p>
        @endforelse
      </div>
    </div>

    <div class="card">
      <div class="card-header">
        <h3 class="card-title"><i class="fas fa-chart-bar"></i> الإحصائيات</h3>
      </div>
      <div class="card-body">
        <div style="text-align:center;padding:20px;">
          <div style="font-size:48px;font-weight:900;color:var(--accent);margin-bottom:8px;">
            {{ $exam->attempts_count ?? 0 }}
          </div>
          <p style="color:var(--text-muted);">محاولة</p>
        </div>
        <a href="{{ route('admin.exams.results', $exam) }}" class="btn btn-ghost" style="width:100%;">
          <i class="fas fa-list"></i> عرض النتائج
        </a>
      </div>
    </div>
  </div>
</div>
@endsection

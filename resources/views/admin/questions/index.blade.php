@extends('layouts.admin')
@section('title', 'أسئلة الامتحان')
@section('page-title', 'أسئلة: ' . $exam->title)

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;">
  <div>
    <h2 style="font-size:24px;font-weight:900;margin-bottom:4px;">{{ $exam->title }}</h2>
    <p style="color:var(--text-muted);">إجمالي {{ $questions->count() }} سؤال</p>
  </div>
  <a href="{{ route('admin.exams.questions.create', $exam) }}" class="btn btn-primary">
    <i class="fas fa-plus"></i> إضافة سؤال
  </a>
</div>

<div class="card">
  <div class="card-body">
    @forelse($questions as $index => $question)
    <div style="padding:18px;background:var(--surface-3);border-radius:12px;margin-bottom:14px;">
      <div style="display:flex;justify-content:space-between;align-items:start;margin-bottom:12px;">
        <div style="flex:1;">
          <div style="display:flex;align-items:center;gap:10px;margin-bottom:8px;">
            <div style="width:32px;height:32px;border-radius:8px;background:var(--accent);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:800;flex-shrink:0;">
              {{ $index + 1 }}
            </div>
            <strong style="font-size:15px;">{{ $question->question_text }}</strong>
          </div>
          
          @if($question->type === 'mcq')
          <div style="margin-right:42px;margin-top:10px;">
            @foreach($question->options as $option)
            <div style="padding:8px 12px;background:{{ $option->is_correct ? 'rgba(67,233,123,.1)' : 'var(--surface-2)' }};border-radius:6px;margin-bottom:6px;font-size:13px;">
              {{ $option->is_correct ? '✓' : '○' }} {{ $option->option_text }}
            </div>
            @endforeach
          </div>
          @endif
        </div>
        
        <div style="display:flex;gap:6px;margin-right:12px;">
          <span class="badge-pill badge-blue">{{ $question->marks }} درجة</span>
          <a href="{{ route('admin.questions.edit', $question) }}" class="btn btn-ghost btn-sm">
            <i class="fas fa-edit"></i>
          </a>
          <form action="{{ route('admin.questions.destroy', $question) }}" method="POST" onsubmit="return confirm('هل أنت متأكد؟')">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-ghost btn-sm">
              <i class="fas fa-trash"></i>
            </button>
          </form>
        </div>
      </div>
      
      <div style="font-size:11px;color:var(--text-dim);margin-right:42px;">
        النوع: {{ $question->type === 'mcq' ? 'اختيار متعدد' : ($question->type === 'true_false' ? 'صح/خطأ' : 'مقالي') }}
      </div>
    </div>
    @empty
    <div style="text-align:center;padding:60px;color:var(--text-muted);">
      <i class="fas fa-question-circle" style="font-size:48px;margin-bottom:16px;opacity:.3;"></i>
      <p>لا توجد أسئلة في هذا الامتحان</p>
      <a href="{{ route('admin.exams.questions.create', $exam) }}" class="btn btn-primary" style="margin-top:16px;">
        <i class="fas fa-plus"></i> إضافة أول سؤال
      </a>
    </div>
    @endforelse
  </div>
</div>

<div style="margin-top:20px;">
  <a href="{{ route('admin.exams.show', $exam) }}" class="btn btn-ghost">
    <i class="fas fa-arrow-right"></i> العودة للامتحان
  </a>
</div>
@endsection

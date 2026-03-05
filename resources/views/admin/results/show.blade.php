@extends('layouts.admin')
@section('title', 'تفاصيل النتيجة')
@section('page-title', 'نتيجة: ' . $attempt->student->name)

@section('content')
<div class="card" style="margin-bottom:20px;">
  <div class="card-body">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
      <div>
        <h2 style="font-size:20px;font-weight:800;margin-bottom:4px;">{{ $attempt->student->name }}</h2>
        <p style="color:var(--text-muted);">{{ $attempt->exam?->title ?? 'غير محدد' }}</p>
      </div>
      <div style="text-align:center;">
        <div style="font-size:48px;font-weight:900;color:{{ $attempt->percentage >= 50 ? 'var(--accent-3)' : 'var(--accent-2)' }};">
          {{ round($attempt->percentage) }}%
        </div>
        <span class="badge-pill {{ $attempt->percentage >= 50 ? 'badge-green' : 'badge-red' }}">
          {{ $attempt->percentage >= 50 ? 'ناجح' : 'راسب' }}
        </span>
      </div>
    </div>

    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:12px;">
      <div style="text-align:center;padding:12px;background:var(--surface-3);border-radius:8px;">
        <div style="font-size:20px;font-weight:900;color:var(--accent-3);">{{ $attempt->answers->where('is_correct', true)->count() }}</div>
        <div style="font-size:11px;color:var(--text-muted);">إجابات صحيحة</div>
      </div>
      <div style="text-align:center;padding:12px;background:var(--surface-3);border-radius:8px;">
        <div style="font-size:20px;font-weight:900;color:var(--accent-2);">{{ $attempt->answers->where('is_correct', false)->count() }}</div>
        <div style="font-size:11px;color:var(--text-muted);">إجابات خاطئة</div>
      </div>
      <div style="text-align:center;padding:12px;background:var(--surface-3);border-radius:8px;">
        <div style="font-size:20px;font-weight:900;color:var(--accent);">{{ round($attempt->marks_obtained) }}/{{ $attempt->total_marks }}</div>
        <div style="font-size:11px;color:var(--text-muted);">الدرجة</div>
      </div>
      <div style="text-align:center;padding:12px;background:var(--surface-3);border-radius:8px;">
        <div style="font-size:20px;font-weight:900;color:var(--accent-4);">{{ gmdate('i:s', $attempt->time_taken ?? 0) }}</div>
        <div style="font-size:11px;color:var(--text-muted);">الوقت</div>
      </div>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <h3 class="card-title"><i class="fas fa-list-check"></i> الإجابات</h3>
  </div>
  <div class="card-body">
    @foreach($attempt->answers as $index => $answer)
    <div style="padding:16px;background:var(--surface-3);border-radius:10px;margin-bottom:12px;border-right:4px solid {{ $answer->is_correct ? 'var(--accent-3)' : 'var(--accent-2)' }};">
      <div style="display:flex;justify-content:space-between;align-items:start;margin-bottom:10px;">
        <div style="flex:1;">
          <strong style="font-size:14px;">{{ $index + 1 }}. {{ $answer->question->question_text }}</strong>
          <div style="font-size:12px;color:var(--text-muted);margin-top:6px;">
            <strong>إجابة الطالب:</strong> {{ $answer->answer_text ?? $answer->selectedOption?->option_text ?? '-' }}
          </div>
          @if(!$answer->is_correct && $answer->question->type !== 'essay')
          <div style="font-size:12px;color:var(--accent-3);margin-top:4px;">
            <strong>الإجابة الصحيحة:</strong> {{ $answer->question->options->where('is_correct', true)->first()?->option_text ?? '-' }}
          </div>
          @endif
        </div>
        <div style="font-size:24px;margin-right:12px;">
          {{ $answer->is_correct ? '✓' : '✗' }}
        </div>
      </div>
      <div style="font-size:11px;color:var(--text-dim);">
        الدرجة: {{ $answer->marks_obtained }}/{{ $answer->question->marks }}
      </div>
    </div>
    @endforeach
  </div>
</div>
@endsection

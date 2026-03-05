@extends('layouts.student')
@section('title', 'نتيجة الامتحان')
@section('page-title', 'نتيجة: ' . ($attempt->exam?->title ?? 'غير محدد'))

@section('content')
<div class="card" style="margin-bottom:20px;">
  <div class="card-bd">
    <div style="text-align:center;padding:30px;">
      <div style="width:120px;height:120px;border-radius:50%;background:linear-gradient(135deg,var(--accent),var(--accent5));margin:0 auto 20px;display:flex;align-items:center;justify-content:center;font-size:42px;font-weight:900;color:#fff;">
        {{ round($attempt->score) }}%
      </div>
      <h2 style="font-size:24px;font-weight:900;margin-bottom:8px;">
        @if($attempt->score >= 85) ممتاز! 🎉
        @elseif($attempt->score >= 70) جيد جداً! 👏
        @elseif($attempt->score >= 50) جيد 👍
        @else يحتاج تحسين 📚
        @endif
      </h2>
      <p style="color:var(--muted);">{{ $attempt->exam?->title ?? 'غير محدد' }}</p>
      
      <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-top:24px;max-width:500px;margin-left:auto;margin-right:auto;">
        <div style="padding:14px;background:var(--surface2);border-radius:10px;">
          <div style="font-size:20px;font-weight:900;color:var(--accent3);">{{ $attempt->correct_answers }}</div>
          <div style="font-size:11px;color:var(--muted);">إجابات صحيحة</div>
        </div>
        <div style="padding:14px;background:var(--surface2);border-radius:10px;">
          <div style="font-size:20px;font-weight:900;color:var(--accent2);">{{ $attempt->wrong_answers }}</div>
          <div style="font-size:11px;color:var(--muted);">إجابات خاطئة</div>
        </div>
        <div style="padding:14px;background:var(--surface2);border-radius:10px;">
          <div style="font-size:20px;font-weight:900;color:var(--accent4);">{{ gmdate('i:s', $attempt->time_taken) }}</div>
          <div style="font-size:11px;color:var(--muted);">الوقت المستغرق</div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-hd">
    <h3 class="card-title"><i class="fas fa-list-check"></i> مراجعة الإجابات</h3>
  </div>
  <div class="card-bd">
    @foreach($attempt->answers as $index => $answer)
    <div style="padding:18px;background:var(--surface2);border-radius:12px;margin-bottom:14px;border-right:4px solid {{ $answer->is_correct ? 'var(--accent3)' : 'var(--accent2)' }};">
      <div style="display:flex;gap:12px;margin-bottom:10px;">
        <div style="width:28px;height:28px;border-radius:8px;background:{{ $answer->is_correct ? 'var(--accent3)' : 'var(--accent2)' }};color:#fff;display:flex;align-items:center;justify-content:center;font-weight:800;flex-shrink:0;">
          {{ $index + 1 }}
        </div>
        <div style="flex:1;">
          <h4 style="font-size:14px;font-weight:700;margin-bottom:6px;">{{ $answer->question->question_text }}</h4>
          <div style="font-size:12px;color:var(--muted);margin-bottom:8px;">
            <strong>إجابتك:</strong> {{ $answer->answer_text }}
          </div>
          @if(!$answer->is_correct && $answer->question->type !== 'essay')
          <div style="font-size:12px;color:var(--accent3);">
            <strong>الإجابة الصحيحة:</strong> {{ $answer->question->correct_answer }}
          </div>
          @endif
        </div>
        <div style="font-size:24px;">
          {{ $answer->is_correct ? '✓' : '✗' }}
        </div>
      </div>
    </div>
    @endforeach
  </div>
</div>

<div style="text-align:center;margin-top:24px;">
  <a href="{{ route('student.exams') }}" class="btn btn-prim">
    <i class="fas fa-arrow-right"></i> العودة للامتحانات
  </a>
</div>
@endsection

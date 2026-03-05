@extends('layouts.student')
@section('title', $exam->title)
@section('page-title', 'امتحان: ' . $exam->title)

@section('content')
<div class="g3">
  <div class="card">
    <div class="card-hd">
      <h3 class="card-title"><i class="fas fa-file-alt"></i> {{ $exam->title }}</h3>
      <div id="timer" style="font-size:18px;font-weight:900;color:var(--accent2);"></div>
    </div>
    <div class="card-bd">
      <form id="examForm" action="{{ route('student.exams.submit', $exam) }}" method="POST">
        @csrf
        <input type="hidden" name="attempt_id" value="{{ $attempt->id }}">
        
        @foreach($questions as $index => $question)
        <div class="question-block" style="padding:20px;background:var(--surface2);border-radius:12px;margin-bottom:16px;">
          <div style="display:flex;gap:12px;margin-bottom:14px;">
            <div style="width:32px;height:32px;border-radius:8px;background:var(--accent);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:800;flex-shrink:0;">
              {{ $index + 1 }}
            </div>
            <div style="flex:1;">
              <h4 style="font-size:15px;font-weight:700;margin-bottom:8px;">{{ $question->question_text }}</h4>
              <span style="font-size:11px;color:var(--muted);">{{ $question->marks }} درجة</span>
            </div>
          </div>

          @if($question->type === 'mcq')
          <div style="display:flex;flex-direction:column;gap:8px;margin-right:44px;">
            @foreach($question->options as $option)
            <label style="display:flex;align-items:center;gap:10px;padding:12px;background:var(--surface3);border-radius:8px;cursor:pointer;transition:all .2s;" class="option-label">
              <input type="radio" name="answers[{{ $question->id }}]" value="{{ $option->id }}" required style="width:18px;height:18px;">
              <span style="font-size:14px;">{{ $option->option_text }}</span>
            </label>
            @endforeach
          </div>
          @elseif($question->type === 'true_false')
          <div style="display:flex;gap:12px;margin-right:44px;">
            <label style="flex:1;padding:14px;background:var(--surface3);border-radius:8px;cursor:pointer;text-align:center;" class="option-label">
              <input type="radio" name="answers[{{ $question->id }}]" value="true" required style="margin-left:8px;">
              <span style="font-size:14px;font-weight:600;">صح</span>
            </label>
            <label style="flex:1;padding:14px;background:var(--surface3);border-radius:8px;cursor:pointer;text-align:center;" class="option-label">
              <input type="radio" name="answers[{{ $question->id }}]" value="false" required style="margin-left:8px;">
              <span style="font-size:14px;font-weight:600;">خطأ</span>
            </label>
          </div>
          @else
          <textarea name="essays[{{ $question->id }}]" class="form-inp" rows="4" placeholder="اكتب إجابتك هنا..." required style="margin-right:44px;"></textarea>
          @endif
        </div>
        @endforeach

        <button type="submit" class="btn btn-prim" style="width:100%;padding:14px;font-size:15px;" onclick="return confirm('هل أنت متأكد من تسليم الامتحان؟')">
          <i class="fas fa-check"></i> تسليم الامتحان
        </button>
      </form>
    </div>
  </div>

  <div class="card" style="position:sticky;top:80px;">
    <div class="card-hd">
      <h3 class="card-title"><i class="fas fa-list"></i> الأسئلة</h3>
    </div>
    <div class="card-bd">
      <div style="display:grid;grid-template-columns:repeat(5,1fr);gap:8px;">
        @foreach($questions as $index => $q)
        <div class="q-nav-btn" data-q="{{ $index }}" style="padding:10px;background:var(--surface2);border-radius:8px;text-align:center;font-weight:700;cursor:pointer;">
          {{ $index + 1 }}
        </div>
        @endforeach
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
let timeLeft = {{ $exam->duration_minutes * 60 }};
const timerEl = document.getElementById('timer');

function updateTimer() {
  const mins = Math.floor(timeLeft / 60);
  const secs = timeLeft % 60;
  timerEl.textContent = `${mins}:${secs.toString().padStart(2, '0')}`;
  
  if (timeLeft <= 0) {
    document.getElementById('examForm').submit();
  }
  timeLeft--;
}

setInterval(updateTimer, 1000);
updateTimer();

document.querySelectorAll('.option-label').forEach(label => {
  label.addEventListener('click', function() {
    this.closest('.question-block').querySelectorAll('.option-label').forEach(l => {
      l.style.border = '1px solid transparent';
    });
    this.style.border = '2px solid var(--accent)';
  });
});
</script>
@endpush

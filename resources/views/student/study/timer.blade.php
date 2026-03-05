@extends('layouts.student')
@section('title', 'مؤقت الدراسة')
@section('page-title', 'مؤقت الدراسة')

@section('content')
<div style="margin-bottom:24px;">
  <h2 style="font-size:24px;font-weight:900;margin-bottom:4px;">⏱️ مؤقت الدراسة</h2>
  <p style="color:var(--muted);">تتبع وقت دراستك وحافظ على تركيزك</p>
</div>

<div class="g2">
  <!-- Timer Card -->
  <div class="card">
    <div class="card-body" style="text-align:center;padding:40px;">
      <div id="timerDisplay" style="font-size:64px;font-weight:900;color:var(--accent);margin-bottom:30px;font-family:monospace;">
        00:00:00
      </div>
      
      <div style="display:flex;justify-content:center;gap:16px;margin-bottom:30px;">
        <button id="startBtn" class="btn btn-green" style="font-size:16px;padding:14px 28px;" onclick="startTimer()">
          <i class="fas fa-play"></i> بدء
        </button>
        <button id="pauseBtn" class="btn btn-ghost" style="font-size:16px;padding:14px 28px;display:none;" onclick="pauseTimer()">
          <i class="fas fa-pause"></i> إيقاف مؤقت
        </button>
        <button id="stopBtn" class="btn btn-ghost" style="font-size:16px;padding:14px 28px;display:none;" onclick="stopTimer()">
          <i class="fas fa-stop"></i> إنهاء
        </button>
      </div>
      
      <div class="form-grp">
        <label class="form-lbl">الدرس (اختياري)</label>
        <select id="lessonSelect" class="form-inp">
          <option value="">-- جلسة دراسة عامة --</option>
          @foreach($lessons as $lesson)
          <option value="{{ $lesson->id }}">{{ $lesson->title }}</option>
          @endforeach
        </select>
      </div>
      
      <div class="form-grp">
        <label class="form-lbl">ملاحظات الجلسة</label>
        <textarea id="sessionNotes" class="form-inp" rows="3" placeholder="ماذا درست في هذه الجلسة؟" style="resize:vertical;"></textarea>
      </div>
    </div>
  </div>

  <!-- Stats Card -->
  <div class="card">
    <div class="card-header">
      <h3 class="card-title"><i class="fas fa-chart-line"></i> إحصائيات الدراسة</h3>
    </div>
    <div class="card-body">
      <div style="text-align:center;padding:20px;background:var(--surface3);border-radius:12px;margin-bottom:20px;">
        <div style="font-size:48px;font-weight:900;color:var(--accent3);">{{ floor($totalMinutes / 60) }}</div>
        <div style="font-size:14px;color:var(--muted);">ساعة دراسة إجمالية</div>
      </div>
      
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
        <div style="text-align:center;padding:16px;background:var(--surface3);border-radius:10px;">
          <div style="font-size:24px;font-weight:700;">{{ $sessions->count() }}</div>
          <div style="font-size:12px;color:var(--muted);">جلسة</div>
        </div>
        <div style="text-align:center;padding:16px;background:var(--surface3);border-radius:10px;">
          <div style="font-size:24px;font-weight:700;">{{ $sessions->count() > 0 ? round($totalMinutes / $sessions->count()) : 0 }}</div>
          <div style="font-size:12px;color:var(--muted);">دقيقة متوسط</div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Recent Sessions -->
<div class="card" style="margin-top:24px;">
  <div class="card-header">
    <h3 class="card-title"><i class="fas fa-history"></i> الجلسات الأخيرة</h3>
  </div>
  <div class="card-body" style="padding:0;">
    <table class="data-table">
      <thead>
        <tr>
          <th>التاريخ</th>
          <th>الدرس</th>
          <th>المدة</th>
          <th>الملاحظات</th>
        </tr>
      </thead>
      <tbody>
        @forelse($sessions as $session)
        <tr>
          <td>{{ $session->created_at->format('Y-m-d H:i') }}</td>
          <td>{{ $session->lesson?->title ?? 'جلسة عامة' }}</td>
          <td><strong style="color:var(--accent);">{{ $session->duration_minutes }} دقيقة</strong></td>
          <td style="font-size:12px;color:var(--muted);">{{ Str::limit($session->notes, 50) }}</td>
        </tr>
        @empty
        <tr>
          <td colspan="4" style="text-align:center;padding:30px;color:var(--muted);">
            لا توجد جلسات دراسة بعد
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<script>
let timerInterval;
let seconds = 0;
let isRunning = false;

function startTimer() {
  if (isRunning) return;
  
  isRunning = true;
  document.getElementById('startBtn').style.display = 'none';
  document.getElementById('pauseBtn').style.display = 'inline-flex';
  document.getElementById('stopBtn').style.display = 'inline-flex';
  
  timerInterval = setInterval(() => {
    seconds++;
    updateDisplay();
  }, 1000);
}

function pauseTimer() {
  isRunning = false;
  clearInterval(timerInterval);
  document.getElementById('pauseBtn').style.display = 'none';
  document.getElementById('startBtn').style.display = 'inline-flex';
}

function stopTimer() {
  if (seconds < 60) {
    alert('يجب أن تكون الجلسة دقيقة واحدة على الأقل');
    return;
  }
  
  const minutes = Math.floor(seconds / 60);
  const lessonId = document.getElementById('lessonSelect').value;
  const notes = document.getElementById('sessionNotes').value;
  
  fetch('{{ route('student.study.timer.save') }}', {
    method: 'POST',
    headers: {
      'X-CSRF-TOKEN': '{{ csrf_token() }}',
      'Content-Type': 'application/json'
    },
    body: JSON.stringify({
      duration_minutes: minutes,
      lesson_id: lessonId || null,
      notes: notes
    })
  }).then(() => {
    alert(`تم حفظ جلسة دراسة مدتها ${minutes} دقيقة!`);
    location.reload();
  });
  
  clearInterval(timerInterval);
  seconds = 0;
  isRunning = false;
  updateDisplay();
  document.getElementById('startBtn').style.display = 'inline-flex';
  document.getElementById('pauseBtn').style.display = 'none';
  document.getElementById('stopBtn').style.display = 'none';
}

function updateDisplay() {
  const hrs = Math.floor(seconds / 3600);
  const mins = Math.floor((seconds % 3600) / 60);
  const secs = seconds % 60;
  
  document.getElementById('timerDisplay').textContent = 
    `${String(hrs).padStart(2, '0')}:${String(mins).padStart(2, '0')}:${String(secs).padStart(2, '0')}`;
}
</script>
@endsection

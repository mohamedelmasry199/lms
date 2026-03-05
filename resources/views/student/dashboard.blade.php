@extends('layouts.student')
@section('title', 'لوحة الطالب')
@section('page-title', 'مرحباً ' . auth()->user()->name)

@section('content')
<!-- Stats -->
<div class="stats-row">
  <div class="stat-mini">
    <div class="stat-mini-icon" style="background:linear-gradient(135deg,var(--accent),var(--accent5));">
      <i class="fas fa-chart-line"></i>
    </div>
    <div class="stat-mini-val">{{ round($avgScore) }}%</div>
    <div class="stat-mini-lbl">المعدل العام</div>
  </div>

  <div class="stat-mini">
    <div class="stat-mini-icon" style="background:linear-gradient(135deg,var(--accent3),#11998e);">
      <i class="fas fa-calendar-check"></i>
    </div>
    <div class="stat-mini-val">{{ $attendanceRate }}%</div>
    <div class="stat-mini-lbl">نسبة الحضور</div>
  </div>

  <div class="stat-mini">
    <div class="stat-mini-icon" style="background:linear-gradient(135deg,var(--accent2),#c94b4b);">
      <i class="fas fa-fire"></i>
    </div>
    <div class="stat-mini-val">{{ $streak }}</div>
    <div class="stat-mini-lbl">أيام متتالية</div>
  </div>

  <div class="stat-mini">
    <div class="stat-mini-icon" style="background:linear-gradient(135deg,var(--accent4),#f48c06);">
      <i class="fas fa-trophy"></i>
    </div>
    <div class="stat-mini-val">#{{ $rank }}</div>
    <div class="stat-mini-lbl">الترتيب</div>
  </div>
</div>

<!-- Main Grid -->
<div class="g3">
  <!-- Progress Chart -->
  <div class="card">
    <div class="card-hd">
      <h3 class="card-title"><i class="fas fa-chart-area"></i> تقدمك الأسبوعي</h3>
    </div>
    <div class="card-bd">
      <div class="chart-h260"><canvas id="progressChart"></canvas></div>
    </div>
  </div>

  <!-- Upcoming Exams -->
  <div class="card">
    <div class="card-hd">
      <h3 class="card-title"><i class="fas fa-clock"></i> امتحانات قادمة</h3>
      <a href="{{ route('student.exams') }}" class="card-action">عرض الكل</a>
    </div>
    <div class="card-bd">
      @forelse($upcomingExams as $exam)
      <div class="exam-card" onclick="window.location='{{ route('student.exams.start', $exam) }}'">
        <span class="exam-type-badge" style="background:rgba(124,107,255,.12);color:var(--accent);">
          <i class="fas fa-file-alt"></i> {{ $exam->type === 'quiz' ? 'اختبار' : 'امتحان' }}
        </span>
        <h4 style="font-size:14px;font-weight:700;margin-bottom:6px;">{{ $exam->title }}</h4>
        <div style="display:flex;justify-content:space-between;font-size:12px;color:var(--muted);">
          <span><i class="fas fa-question-circle"></i> {{ $exam->questions_count }} سؤال</span>
          <span><i class="fas fa-clock"></i> {{ $exam->duration }} دقيقة</span>
        </div>
      </div>
      @empty
      <p style="text-align:center;color:var(--muted);padding:20px;">لا توجد امتحانات قادمة</p>
      @endforelse
    </div>
  </div>
</div>

<!-- Recent Lessons & Leaderboard -->
<div class="g2">
  <div class="card">
    <div class="card-hd">
      <h3 class="card-title"><i class="fas fa-play-circle"></i> أحدث الدروس</h3>
      <a href="{{ route('student.lessons') }}" class="card-action">المزيد</a>
    </div>
    <div class="card-bd">
      @foreach($recentLessons as $lesson)
      <div style="display:flex;gap:12px;padding:12px 0;border-bottom:1px solid rgba(255,255,255,.03);cursor:pointer;" onclick="window.location='{{ route('student.lessons.show', $lesson) }}'">
        <div style="width:80px;height:50px;border-radius:8px;background:linear-gradient(135deg,var(--accent),var(--accent2));flex-shrink:0;position:relative;overflow:hidden;">
          @if($lesson->video_url)
          <img src="https://img.youtube.com/vi/{{ $lesson->video_id }}/default.jpg" style="width:100%;height:100%;object-fit:cover;" alt="">
          @endif
        </div>
        <div style="flex:1;">
          <h4 style="font-size:13px;font-weight:700;margin-bottom:3px;">{{ $lesson->title }}</h4>
          <p style="font-size:11px;color:var(--muted);">{{ $lesson->duration }} دقيقة</p>
        </div>
      </div>
      @endforeach
    </div>
  </div>

  <div class="card">
    <div class="card-hd">
      <h3 class="card-title"><i class="fas fa-medal"></i> المتصدرون</h3>
      <a href="{{ route('student.ranking') }}" class="card-action">الترتيب الكامل</a>
    </div>
    <div class="card-bd">
      @foreach($topStudents as $index => $student)
      <div class="rank-row {{ $student->id === auth()->id() ? 'is-me' : '' }}">
        <div class="rank-pos {{ $index === 0 ? 'pos-1' : ($index === 1 ? 'pos-2' : ($index === 2 ? 'pos-3' : 'pos-n')) }}">
          {{ $index + 1 }}
        </div>
        <img src="https://ui-avatars.com/api/?name={{ urlencode($student->name) }}&background=7c6bff&color=fff&size=34" class="avatar-circle" alt="">
        <div style="flex:1;">
          <div style="font-size:13px;font-weight:700;">{{ $student->name }}</div>
          <div style="font-size:11px;color:var(--muted);">{{ round($student->avg_score) }}% معدل</div>
        </div>
        <div style="font-size:14px;font-weight:900;color:var(--accent);">{{ $student->points ?? 0 }}</div>
      </div>
      @endforeach
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
new Chart(document.getElementById('progressChart'), {
  type: 'line',
  data: {
    labels: @json($chartLabels),
    datasets: [{
      label: 'الدرجات',
      data: @json($chartData),
      borderColor: '#7c6bff',
      backgroundColor: 'rgba(124,107,255,0.1)',
      tension: 0.4,
      fill: true
    }]
  },
  options: { responsive: true, maintainAspectRatio: false }
});
</script>
@endpush

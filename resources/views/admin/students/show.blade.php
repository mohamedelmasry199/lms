@extends('layouts.admin')
@section('title', 'ملف الطالب')
@section('page-title', $student->name)

@section('content')
<div class="stats-grid">
  <div class="stat-card" style="--c1:var(--accent);">
    <div class="stat-card-header">
      <div class="stat-card-icon" style="background:var(--accent);"><i class="fas fa-chart-line"></i></div>
      <div class="stat-card-trend trend-up"><i class="fas fa-arrow-up"></i> +5%</div>
    </div>
    <div class="stat-card-value">{{ round($student->avg_score ?? 0) }}%</div>
    <div class="stat-card-label">المعدل العام</div>
  </div>

  <div class="stat-card" style="--c1:var(--accent-3);">
    <div class="stat-card-header">
      <div class="stat-card-icon" style="background:var(--accent-3);"><i class="fas fa-calendar-check"></i></div>
    </div>
    <div class="stat-card-value">{{ $attendanceRate }}%</div>
    <div class="stat-card-label">نسبة الحضور</div>
  </div>

  <div class="stat-card" style="--c1:var(--accent-4);">
    <div class="stat-card-header">
      <div class="stat-card-icon" style="background:var(--accent-4);"><i class="fas fa-file-alt"></i></div>
    </div>
    <div class="stat-card-value">{{ $examsCount }}</div>
    <div class="stat-card-label">الامتحانات المكتملة</div>
  </div>

  <div class="stat-card" style="--c1:var(--accent-2);">
    <div class="stat-card-header">
      <div class="stat-card-icon" style="background:var(--accent-2);"><i class="fas fa-trophy"></i></div>
    </div>
    <div class="stat-card-value">#{{ $rank }}</div>
    <div class="stat-card-label">الترتيب</div>
  </div>
</div>

<div class="grid-3">
  <div class="card">
    <div class="card-header">
      <h3 class="card-title"><i class="fas fa-chart-bar"></i> أداء الامتحانات</h3>
    </div>
    <div class="card-body">
      <div class="chart-wrap"><canvas id="performanceChart"></canvas></div>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <h3 class="card-title"><i class="fas fa-info-circle"></i> معلومات الطالب</h3>
    </div>
    <div class="card-body">
      <div style="display:flex;flex-direction:column;gap:14px;">
        <div><strong>البريد:</strong> {{ $student->email }}</div>
        <div><strong>الهاتف:</strong> {{ $student->phone ?? '-' }}</div>
        <div><strong>الدفعة:</strong> {{ $student->profile?->batch?->name ?? '-' }}</div>
        <div><strong>النوع:</strong> {{ $student->profile?->type === 'online' ? 'أونلاين' : 'سنتر' }}</div>
        <div><strong>ولي الأمر:</strong> {{ $student->parents->first()?->name ?? '-' }}</div>
        <div><strong>تاريخ التسجيل:</strong> {{ $student->created_at->format('Y-m-d') }}</div>
      </div>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <h3 class="card-title"><i class="fas fa-history"></i> آخر الامتحانات</h3>
  </div>
  <div class="card-body" style="padding:0;">
    <table class="data-table">
      <thead>
        <tr>
          <th>الامتحان</th>
          <th>التاريخ</th>
          <th>الدرجة</th>
          <th>الوقت المستغرق</th>
          <th>الحالة</th>
        </tr>
      </thead>
      <tbody>
        @forelse($recentAttempts as $attempt)
        <tr>
          <td>{{ $attempt->exam?->title ?? 'غير محدد' }}</td>
          <td>{{ $attempt->created_at->format('Y-m-d H:i') }}</td>
          <td><strong style="color:var(--accent);">{{ round($attempt->score) }}%</strong></td>
          <td>{{ gmdate('H:i:s', $attempt->time_taken ?? 0) }}</td>
          <td><span class="badge-pill badge-green">مكتمل</span></td>
        </tr>
        @empty
        <tr><td colspan="5" style="text-align:center;padding:30px;color:var(--text-muted);">لا توجد امتحانات</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection

@push('scripts')
<script>
new Chart(document.getElementById('performanceChart'), {
  type: 'line',
  data: {
    labels: @json($chartLabels),
    datasets: [{
      label: 'الدرجات',
      data: @json($chartData),
      borderColor: '#6c63ff',
      backgroundColor: 'rgba(108,99,255,0.1)',
      tension: 0.4,
      fill: true
    }]
  },
  options: { responsive: true, maintainAspectRatio: false }
});
</script>
@endpush

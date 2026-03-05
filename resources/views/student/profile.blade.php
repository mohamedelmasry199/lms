@extends('layouts.student')
@section('title', 'ملفي الشخصي')
@section('page-title', 'ملفي الشخصي')

@section('content')
<div class="g3">
  <div>
    <div class="card" style="margin-bottom:18px;">
      <div class="card-hd">
        <h3 class="card-title"><i class="fas fa-user"></i> المعلومات الشخصية</h3>
      </div>
      <div class="card-bd">
        <div style="text-align:center;margin-bottom:24px;">
          <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=7c6bff&color=fff&size=100" style="width:100px;height:100px;border-radius:20px;margin-bottom:12px;" alt="">
          <h3 style="font-size:18px;font-weight:800;">{{ auth()->user()->name }}</h3>
          <p style="color:var(--muted);font-size:13px;">{{ auth()->user()->email }}</p>
        </div>

        <div style="display:flex;flex-direction:column;gap:12px;">
          <div style="display:flex;justify-content:space-between;padding:10px;background:var(--surface2);border-radius:8px;">
            <span style="color:var(--muted);">الدفعة</span>
            <strong>{{ auth()->user()->profile?->batch?->name ?? '-' }}</strong>
          </div>
          <div style="display:flex;justify-content:space-between;padding:10px;background:var(--surface2);border-radius:8px;">
            <span style="color:var(--muted);">نوع الدراسة</span>
            <strong>{{ auth()->user()->profile?->type === 'online' ? 'أونلاين' : 'سنتر' }}</strong>
          </div>
          <div style="display:flex;justify-content:space-between;padding:10px;background:var(--surface2);border-radius:8px;">
            <span style="color:var(--muted);">تاريخ التسجيل</span>
            <strong>{{ auth()->user()->created_at->format('Y-m-d') }}</strong>
          </div>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-hd">
        <h3 class="card-title"><i class="fas fa-chart-pie"></i> إحصائيات</h3>
      </div>
      <div class="card-bd">
        <div class="chart-h200"><canvas id="statsChart"></canvas></div>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-hd">
      <h3 class="card-title"><i class="fas fa-medal"></i> الشارات</h3>
    </div>
    <div class="card-bd">
      <div class="badge-grid">
        @foreach($badges as $badge)
        <div class="badge-item {{ $badge['earned'] ? '' : 'locked' }}">
          <span class="badge-emoji">{{ $badge['emoji'] }}</span>
          <div class="badge-name">{{ $badge['name'] }}</div>
        </div>
        @endforeach
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
new Chart(document.getElementById('statsChart'), {
  type: 'doughnut',
  data: {
    labels: ['امتحانات مكتملة', 'دروس مشاهدة', 'واجبات مسلمة'],
    datasets: [{
      data: [{{ $examsCount }}, {{ $lessonsCount }}, {{ $homeworksCount }}],
      backgroundColor: ['#7c6bff', '#ff6b9d', '#00d68f']
    }]
  },
  options: { responsive: true, maintainAspectRatio: false }
});
</script>
@endpush

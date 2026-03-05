@extends('layouts.parent')
@section('title', 'لوحة ولي الأمر')
@section('page-title', 'متابعة: ' . $activeChild->name)

@section('content')
<!-- Header with Child Selector and Actions -->
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;flex-wrap:wrap;gap:12px;">
  <div style="display:flex;align-items:center;gap:12px;">
    <img src="https://ui-avatars.com/api/?name={{ urlencode($activeChild->name) }}&background=6c63ff&color=fff&size=48" style="width:48px;height:48px;border-radius:50%;" alt="">
    <div>
      <h2 style="font-size:20px;font-weight:700;margin-bottom:4px;">{{ $activeChild->name }}</h2>
      <p style="font-size:13px;color:var(--text-muted);">{{ $activeChild->profile?->batch?->name ?? 'غير محدد' }}</p>
    </div>
  </div>
  
  <div style="display:flex;gap:8px;flex-wrap:wrap;">
    @if($children->count() > 1)
    <select onchange="window.location.href='/parent/students/'+this.value" class="form-select" style="width:auto;">
      @foreach($children as $child)
      <option value="{{ $child->id }}" {{ $child->id == $activeChild->id ? 'selected' : '' }}>
        {{ $child->name }}
      </option>
      @endforeach
    </select>
    @endif
    
    <a href="{{ route('parent.report', $activeChild) }}" class="btn btn-primary" style="display:flex;align-items:center;gap:8px;">
      <i class="fas fa-download"></i>
      <span>تحميل التقرير</span>
    </a>
  </div>
</div>

<!-- Main Stats with Subscription Info -->
<div class="stats-row">
  <div class="stat-card">
    <div class="stat-icon" style="background:linear-gradient(135deg,#667eea,#764ba2);">
      <i class="fas fa-chart-line"></i>
    </div>
    <div class="stat-val">{{ round($avgScore) }}%</div>
    <div class="stat-lbl">المعدل العام</div>
    <div style="font-size:11px;color:var(--text-dim);margin-top:4px;">
      @if(isset($scoreTrend) && $scoreTrend > 0)
        <i class="fas fa-arrow-up" style="color:#43e97b;"></i> +{{ abs($scoreTrend) }}%
      @elseif(isset($scoreTrend) && $scoreTrend < 0)
        <i class="fas fa-arrow-down" style="color:#fa709a;"></i> -{{ abs($scoreTrend) }}%
      @else
        <i class="fas fa-minus"></i> لا تغيير
      @endif
    </div>
  </div>

  <div class="stat-card">
    <div class="stat-icon" style="background:linear-gradient(135deg,#43e97b,#38f9d7);">
      <i class="fas fa-calendar-check"></i>
    </div>
    <div class="stat-val">{{ $attendanceRate }}%</div>
    <div class="stat-lbl">نسبة الحضور</div>
    <div style="font-size:11px;color:var(--text-dim);margin-top:4px;">
      {{ $presentCount ?? 0 }} حاضر / {{ $absentCount ?? 0 }} غائب
    </div>
  </div>

  <div class="stat-card">
    <div class="stat-icon" style="background:linear-gradient(135deg,#fa709a,#fee140);">
      <i class="fas fa-file-alt"></i>
    </div>
    <div class="stat-val">{{ $examsCompleted }}</div>
    <div class="stat-lbl">امتحانات مكتملة</div>
    <div style="font-size:11px;color:var(--text-dim);margin-top:4px;">
      {{ $homeworksSubmitted ?? 0 }} واجب مسلم
    </div>
  </div>

  <div class="stat-card">
    <div class="stat-icon" style="background:linear-gradient(135deg,#f093fb,#f5576c);">
      <i class="fas fa-trophy"></i>
    </div>
    <div class="stat-val">#{{ $rank }}</div>
    <div class="stat-lbl">الترتيب</div>
    <div style="font-size:11px;color:var(--text-dim);margin-top:4px;">
      من {{ $batchTotal ?? 0 }} طالب
    </div>
  </div>
</div>

<!-- Subscription Status Card -->
@if($subscription)
<div class="card" style="margin-bottom:20px;border-right:4px solid {{ $subscription->status == 'active' ? '#43e97b' : '#fa709a' }};">
  <div class="card-hd">
    <h3 class="card-title">
      <i class="fas fa-credit-card"></i> حالة الاشتراك
      <span class="badge" style="background:{{ $subscription->status == 'active' ? '#43e97b' : '#fa709a' }};color:#fff;font-size:11px;padding:4px 12px;border-radius:12px;margin-right:8px;">
        {{ $subscription->status == 'active' ? 'نشط' : ($subscription->status == 'expired' ? 'منتهي' : 'ملغي') }}
      </span>
    </h3>
  </div>
  <div class="card-bd">
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:20px;">
      <div>
        <div style="font-size:12px;color:var(--text-muted);margin-bottom:6px;">الباقة</div>
        <div style="font-weight:700;font-size:16px;">{{ $subscription->package->name }}</div>
      </div>
      <div>
        <div style="font-size:12px;color:var(--text-muted);margin-bottom:6px;">تاريخ البدء</div>
        <div style="font-weight:700;font-size:16px;">{{ $subscription->starts_at->format('Y-m-d') }}</div>
      </div>
      <div>
        <div style="font-size:12px;color:var(--text-muted);margin-bottom:6px;">تاريخ الانتهاء</div>
        <div style="font-weight:700;font-size:16px;color:{{ $subscription->ends_at < now() ? '#fa709a' : '#43e97b' }};">
          {{ $subscription->ends_at->format('Y-m-d') }}
        </div>
      </div>
      <div>
        <div style="font-size:12px;color:var(--text-muted);margin-bottom:6px;">الأيام المتبقية</div>
        <div style="font-weight:700;font-size:16px;color:{{ $daysLeft > 0 ? '#43e97b' : '#fa709a' }};">
          {{ max(0, $daysLeft) }} يوم
        </div>
      </div>
    </div>
    
    @if($daysLeft <= 7 && $daysLeft > 0)
    <div style="margin-top:16px;padding:12px;background:#fee140;color:#7c2d12;border-radius:8px;display:flex;align-items:center;gap:10px;">
      <i class="fas fa-exclamation-triangle"></i>
      <span style="font-size:13px;font-weight:600;">تنبيه: الاشتراك سينتهي خلال {{ $daysLeft }} أيام</span>
    </div>
    @elseif($daysLeft <= 0)
    <div style="margin-top:16px;padding:12px;background:#fa709a;color:#fff;border-radius:8px;display:flex;align-items:center;gap:10px;">
      <i class="fas fa-times-circle"></i>
      <span style="font-size:13px;font-weight:600;">الاشتراك منتهي - يرجى التجديد</span>
    </div>
    @endif
  </div>
</div>
@endif

<!-- Alerts Section -->
@if(!empty($alerts) && count($alerts) > 0)
<div class="card" style="margin-bottom:20px;border-right:4px solid #fa709a;">
  <div class="card-hd">
    <h3 class="card-title"><i class="fas fa-exclamation-triangle"></i> تنبيهات هامة ({{ count($alerts) }})</h3>
  </div>
  <div class="card-bd">
    <div style="display:grid;gap:12px;">
      @foreach($alerts as $alert)
      <div style="padding:12px;background:var(--surface-2);border-radius:8px;border-right:3px solid {{ $alert['type'] == 'danger' ? '#fa709a' : ($alert['type'] == 'warn' ? '#fee140' : '#43e97b') }};">
        <div style="display:flex;align-items:start;gap:12px;">
          <i class="{{ $alert['icon'] }}" style="font-size:20px;color:{{ $alert['type'] == 'danger' ? '#fa709a' : ($alert['type'] == 'warn' ? '#fee140' : '#43e97b') }};"></i>
          <div style="flex:1;">
            <strong style="display:block;margin-bottom:4px;">{{ $alert['title'] }}</strong>
            <p style="font-size:13px;color:var(--text-muted);margin:0;">{{ $alert['body'] }}</p>
          </div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</div>
@endif

<!-- Charts and Progress -->
<div class="g2">
  <div class="card">
    <div class="card-hd">
      <h3 class="card-title"><i class="fas fa-chart-area"></i> تطور الأداء (آخر 6 أشهر)</h3>
    </div>
    <div class="card-bd">
      <div class="chart-h240"><canvas id="performanceChart"></canvas></div>
    </div>
  </div>

  <div class="card">
    <div class="card-hd">
      <h3 class="card-title"><i class="fas fa-calendar-alt"></i> الحضور الشهري</h3>
    </div>
    <div class="card-bd">
      <div style="display:grid;grid-template-columns:repeat(7,1fr);gap:8px;margin-bottom:16px;">
        @php
        $days = ['أح','إث','ثل','أر','خم','جم','سب'];
        @endphp
        @foreach($days as $day)
        <div style="text-align:center;font-size:11px;font-weight:600;color:var(--text-muted);">{{ $day }}</div>
        @endforeach
      </div>
      
      <div style="display:grid;grid-template-columns:repeat(7,1fr);gap:8px;">
        @if(isset($calendarOffset))
          @for($i = 0; $i < $calendarOffset; $i++)
          <div></div>
          @endfor
        @endif
        
        @if(isset($calendarDays))
          @foreach($calendarDays as $dayData)
          <div style="aspect-ratio:1;display:flex;align-items:center;justify-content:center;border-radius:6px;font-size:12px;font-weight:600;
            background:{{ $dayData['status'] == 'present' ? '#43e97b' : ($dayData['status'] == 'absent' ? '#fa709a' : ($dayData['status'] == 'late' ? '#fee140' : 'var(--surface-2)')) }};
            color:{{ $dayData['status'] ? '#fff' : 'var(--text-muted)' }};">
            {{ $dayData['day'] }}
          </div>
          @endforeach
        @endif
      </div>
      
      <div style="display:flex;gap:16px;margin-top:16px;font-size:11px;">
        <div style="display:flex;align-items:center;gap:6px;">
          <div style="width:12px;height:12px;border-radius:3px;background:#43e97b;"></div>
          <span>حاضر</span>
        </div>
        <div style="display:flex;align-items:center;gap:6px;">
          <div style="width:12px;height:12px;border-radius:3px;background:#fa709a;"></div>
          <span>غائب</span>
        </div>
        <div style="display:flex;align-items:center;gap:6px;">
          <div style="width:12px;height:12px;border-radius:3px;background:#fee140;"></div>
          <span>متأخر</span>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Weak Topics -->
@if(isset($weakTopics) && count($weakTopics) > 0)
<div class="card" style="margin-bottom:20px;">
  <div class="card-hd">
    <h3 class="card-title"><i class="fas fa-exclamation-circle"></i> المواضيع التي تحتاج تحسين</h3>
  </div>
  <div class="card-bd">
    <div style="display:grid;gap:12px;">
      @foreach($weakTopics as $topic)
      <div style="display:flex;align-items:center;gap:12px;">
        <div style="flex:1;">
          <div style="display:flex;justify-content:space-between;margin-bottom:6px;">
            <span style="font-size:13px;font-weight:600;">{{ $topic['name'] }}</span>
            <span style="font-size:12px;color:var(--text-muted);">{{ $topic['score'] }}%</span>
          </div>
          <div style="height:8px;background:var(--surface-2);border-radius:4px;overflow:hidden;">
            <div style="height:100%;background:linear-gradient(90deg,#fa709a,#fee140);width:{{ $topic['score'] }}%;transition:width 0.3s;"></div>
          </div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</div>
@endif

<!-- Recent Exams and Homework -->
<div class="g2">
  <div class="card">
    <div class="card-hd">
      <h3 class="card-title"><i class="fas fa-clipboard-list"></i> آخر الامتحانات</h3>
    </div>
    <div class="card-bd" style="padding:0;">
      <table class="tbl">
        <thead>
          <tr>
            <th>الامتحان</th>
            <th>التاريخ</th>
            <th>الدرجة</th>
            <th>الحالة</th>
          </tr>
        </thead>
        <tbody>
          @forelse($recentExams as $attempt)
          <tr>
            <td>{{ $attempt->exam?->title ?? 'غير متاح' }}</td>
            <td>{{ $attempt->submitted_at?->format('Y-m-d') ?? '-' }}</td>
            <td>
              <strong style="color:{{ $attempt->percentage >= 50 ? '#43e97b' : '#fa709a' }};">
                {{ round($attempt->percentage ?? 0) }}%
              </strong>
            </td>
            <td>
              @if($attempt->percentage >= 50)
              <span class="pill" style="background:#c6f6d5;color:#22543d;">ناجح</span>
              @else
              <span class="pill" style="background:#fed7d7;color:#742a2a;">راسب</span>
              @endif
            </td>
          </tr>
          @empty
          <tr><td colspan="4" style="text-align:center;padding:30px;color:var(--muted);">لا توجد امتحانات</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <div class="card">
    <div class="card-hd">
      <h3 class="card-title"><i class="fas fa-tasks"></i> ملخص الواجبات</h3>
    </div>
    <div class="card-bd">
      <div style="display:grid;gap:16px;">
        <div style="display:flex;justify-content:space-between;align-items:center;padding:12px;background:var(--surface-2);border-radius:8px;">
          <div style="display:flex;align-items:center;gap:12px;">
            <div style="width:40px;height:40px;border-radius:8px;background:#43e97b;display:flex;align-items:center;justify-content:center;">
              <i class="fas fa-check" style="color:#fff;"></i>
            </div>
            <div>
              <div style="font-size:13px;color:var(--text-muted);">واجبات مسلمة</div>
              <div style="font-size:20px;font-weight:700;">{{ $submittedHomework ?? 0 }}</div>
            </div>
          </div>
        </div>
        
        <div style="display:flex;justify-content:space-between;align-items:center;padding:12px;background:var(--surface-2);border-radius:8px;">
          <div style="display:flex;align-items:center;gap:12px;">
            <div style="width:40px;height:40px;border-radius:8px;background:#fa709a;display:flex;align-items:center;justify-content:center;">
              <i class="fas fa-clock" style="color:#fff;"></i>
            </div>
            <div>
              <div style="font-size:13px;color:var(--text-muted);">واجبات معلقة</div>
              <div style="font-size:20px;font-weight:700;">{{ $pendingHomework ?? 0 }}</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Student Info Card -->
<div class="card">
  <div class="card-hd">
    <h3 class="card-title"><i class="fas fa-user"></i> معلومات الطالب</h3>
  </div>
  <div class="card-bd">
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:16px;">
      <div>
        <div style="font-size:12px;color:var(--text-muted);margin-bottom:4px;">الاسم الكامل</div>
        <div style="font-weight:600;">{{ $activeChild->name }}</div>
      </div>
      <div>
        <div style="font-size:12px;color:var(--text-muted);margin-bottom:4px;">البريد الإلكتروني</div>
        <div style="font-weight:600;">{{ $activeChild->email }}</div>
      </div>
      <div>
        <div style="font-size:12px;color:var(--text-muted);margin-bottom:4px;">الدفعة</div>
        <div style="font-weight:600;">{{ $activeChild->profile?->batch?->name ?? 'غير محدد' }}</div>
      </div>
      <div>
        <div style="font-size:12px;color:var(--text-muted);margin-bottom:4px;">النوع</div>
        <div style="font-weight:600;">{{ $activeChild->profile?->type == 'online' ? 'أونلاين' : 'حضوري' }}</div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
new Chart(document.getElementById('performanceChart'), {
  type: 'line',
  data: {
    labels: @json($chartLabels ?? []),
    datasets: [{
      label: 'درجات الطالب',
      data: @json($chartData ?? []),
      borderColor: '#667eea',
      backgroundColor: 'rgba(102,126,234,0.1)',
      tension: 0.4,
      fill: true,
      borderWidth: 3
    }, {
      label: 'متوسط الدفعة',
      data: @json($batchScores ?? []),
      borderColor: '#43e97b',
      backgroundColor: 'rgba(67,233,123,0.1)',
      tension: 0.4,
      fill: true,
      borderWidth: 2,
      borderDash: [5, 5]
    }]
  },
  options: { 
    responsive: true, 
    maintainAspectRatio: false,
    plugins: {
      legend: {
        display: true,
        position: 'top'
      }
    },
    scales: {
      y: {
        beginAtZero: true,
        max: 100
      }
    }
  }
});
</script>
@endpush

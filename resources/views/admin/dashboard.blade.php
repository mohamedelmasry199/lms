@extends('layouts.admin')

@section('title', 'لوحة التحكم')
@section('page-title', 'لوحة التحكم الرئيسية')
@section('breadcrumb', 'الرئيسية / نظرة عامة')

@section('content')

<!-- ══ STAT CARDS ══ -->
<div class="stats-grid">
  <div class="stat-card" style="--c1:#6c63ff;">
    <div class="stat-card-header">
      <div class="stat-card-icon" style="background:rgba(108,99,255,.2);color:#6c63ff;">
        <i class="fas fa-user-graduate"></i>
      </div>
      <span class="stat-card-trend trend-up">+{{ $studentGrowth }}%</span>
    </div>
    <div class="stat-card-value">{{ number_format($totalStudents) }}</div>
    <div class="stat-card-label">إجمالي الطلاب</div>
    <div class="stat-card-sub">{{ $onlineStudents }} طالب أونلاين</div>
  </div>

  <div class="stat-card" style="--c1:#43e97b;">
    <div class="stat-card-header">
      <div class="stat-card-icon" style="background:rgba(67,233,123,.2);color:#43e97b;">
        <i class="fas fa-file-alt"></i>
      </div>
      <span class="stat-card-trend trend-up">+{{ $examGrowth }}%</span>
    </div>
    <div class="stat-card-value">{{ $totalExams }}</div>
    <div class="stat-card-label">الامتحانات</div>
    <div class="stat-card-sub">{{ $activeExams }} نشط حالياً</div>
  </div>

  <div class="stat-card" style="--c1:#f7b731;">
    <div class="stat-card-header">
      <div class="stat-card-icon" style="background:rgba(247,183,49,.2);color:#f7b731;">
        <i class="fas fa-calendar-check"></i>
      </div>
      <span class="stat-card-trend {{ $attendanceRate >= 80 ? 'trend-up' : 'trend-down' }}">{{ $attendanceRate }}%</span>
    </div>
    <div class="stat-card-value">{{ $todayPresent }}</div>
    <div class="stat-card-label">حضور اليوم</div>
    <div class="stat-card-sub">{{ $todayAbsent }} غائب</div>
  </div>

  <div class="stat-card" style="--c1:#ff6584;">
    <div class="stat-card-header">
      <div class="stat-card-icon" style="background:rgba(255,101,132,.2);color:#ff6584;">
        <i class="fas fa-dollar-sign"></i>
      </div>
      <span class="stat-card-trend trend-up">+{{ $revenueGrowth }}%</span>
    </div>
    <div class="stat-card-value">{{ number_format($monthRevenue) }}<span style="font-size:16px;font-weight:400;color:var(--text-muted);"> ج.م</span></div>
    <div class="stat-card-label">إيرادات الشهر</div>
    <div class="stat-card-sub">{{ $activeSubscriptions }} اشتراك نشط</div>
  </div>
</div>

<!-- ══ CHARTS ROW ══ -->
<div class="grid-3">

  <!-- Monthly Performance Chart -->
  <div class="card">
    <div class="card-header">
      <div class="card-title"><i class="fas fa-chart-line"></i> أداء الطلاب - آخر 6 أشهر</div>
      <div style="display:flex;gap:8px;">
        <button class="btn btn-ghost btn-sm" onclick="setChartPeriod('month')">شهري</button>
        <button class="btn btn-ghost btn-sm" onclick="setChartPeriod('week')">أسبوعي</button>
      </div>
    </div>
    <div class="card-body">
      <div class="chart-wrap"><canvas id="performanceChart"></canvas></div>
    </div>
  </div>

  <!-- Batch Distribution -->
  <div class="card">
    <div class="card-header">
      <div class="card-title"><i class="fas fa-chart-donut"></i> توزيع الدفعات</div>
    </div>
    <div class="card-body">
      <div class="chart-wrap"><canvas id="batchChart"></canvas></div>
    </div>
  </div>
</div>

<!-- ══ TABLES ROW ══ -->
<div class="grid-2">

  <!-- Top Students -->
  <div class="card">
    <div class="card-header">
      <div class="card-title"><i class="fas fa-trophy"></i> أفضل الطلاب هذا الأسبوع</div>
      <span class="card-action" onclick="window.location='{{ route('admin.results.index') }}'">عرض الكل</span>
    </div>
    <div class="card-body" style="padding-top:10px;">
      @foreach($topStudents as $i => $student)
      <div class="rank-item">
        <div class="rank-num {{ $i===0?'rank-1':($i===1?'rank-2':($i===2?'rank-3':'rank-n')) }}">{{ $i+1 }}</div>
        <img src="https://ui-avatars.com/api/?name={{ urlencode($student->name) }}&background=6c63ff&color=fff&size=34" class="avatar" alt="">
        <div style="flex:1;">
          <div style="font-size:13px;font-weight:700;">{{ $student->name }}</div>
          <div style="font-size:11px;color:var(--text-muted);">{{ $student->profile->batch->name ?? 'بدون دفعة' }}</div>
        </div>
        <div style="text-align:left;">
          <div style="font-size:15px;font-weight:800;color:var(--accent);">{{ $student->avg_score }}%</div>
          <div style="font-size:11px;color:var(--text-muted);">{{ $student->profile->points ?? 0 }} نقطة</div>
        </div>
      </div>
      @endforeach
    </div>
  </div>

  <!-- Latest Exams -->
  <div class="card">
    <div class="card-header">
      <div class="card-title"><i class="fas fa-file-alt"></i> آخر الامتحانات</div>
      <button class="btn btn-primary btn-sm" onclick="openModal('addExamModal')">
        <i class="fas fa-plus"></i> إضافة
      </button>
    </div>
    <div style="overflow-x:auto;">
      <table class="data-table">
        <thead>
          <tr>
            <th>الاختبار</th>
            <th>الدفعة</th>
            <th>التاريخ</th>
            <th>المتوسط</th>
            <th>الحالة</th>
          </tr>
        </thead>
        <tbody>
          @foreach($latestExams as $exam)
          <tr>
            <td>
              <div style="font-weight:600;">{{ $exam->title }}</div>
              <div style="font-size:11px;color:var(--text-muted);">{{ $exam->questions_count }} سؤال</div>
            </td>
            <td>{{ $exam->batch->name ?? 'الكل' }}</td>
            <td>{{ $exam->starts_at?->format('d/m') ?? '-' }}</td>
            <td>
              <div style="font-weight:700;color:{{ $exam->avg_score >= 70 ? '#43e97b' : ($exam->avg_score >= 50 ? '#f7b731' : '#ff6584') }}">
                {{ $exam->avg_score ?? '-' }}%
              </div>
            </td>
            <td>
              @if($exam->is_published)
                <span class="badge-pill badge-green"><i class="fas fa-circle" style="font-size:7px;"></i>نشط</span>
              @else
                <span class="badge-pill badge-yellow">مسودة</span>
              @endif
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- ══ BOTTOM ROW ══ -->
<div class="grid-2">

  <!-- Recent Students -->
  <div class="card">
    <div class="card-header">
      <div class="card-title"><i class="fas fa-user-plus"></i> أحدث الطلاب</div>
      <button class="btn btn-primary btn-sm" onclick="openModal('addStudentModal')">
        <i class="fas fa-plus"></i> طالب جديد
      </button>
    </div>
    <div style="overflow-x:auto;">
      <table class="data-table">
        <thead><tr><th>الطالب</th><th>النوع</th><th>الدفعة</th><th>الاشتراك</th><th></th></tr></thead>
        <tbody>
          @foreach($recentStudents as $student)
          <tr>
            <td>
              <div style="display:flex;align-items:center;gap:10px;">
                <img src="https://ui-avatars.com/api/?name={{ urlencode($student->name) }}&background=6c63ff&color=fff&size=34" class="avatar" alt="">
                <div>
                  <div style="font-weight:600;font-size:13px;">{{ $student->name }}</div>
                  <div style="font-size:11px;color:var(--text-muted);">{{ $student->phone ?? $student->email }}</div>
                </div>
              </div>
            </td>
            <td>
              @if($student->profile?->type === 'online')
                <span class="badge-pill badge-blue">أونلاين</span>
              @else
                <span class="badge-pill badge-green">سنتر</span>
              @endif
            </td>
            <td>{{ $student->profile?->batch?->name ?? '-' }}</td>
            <td>
              @if($student->activeSubscription)
                <span class="badge-pill badge-green">نشط</span>
              @else
                <span class="badge-pill badge-red">غير مشترك</span>
              @endif
            </td>
            <td>
              <a href="{{ route('admin.students.show', $student) }}" class="btn btn-ghost btn-sm">
                <i class="fas fa-eye"></i>
              </a>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

  <!-- Activity Feed -->
  <div class="card">
    <div class="card-header">
      <div class="card-title"><i class="fas fa-stream"></i> آخر النشاطات</div>
    </div>
    <div class="card-body" style="padding-top:10px;">
      @foreach($activities as $activity)
      <div class="activity-item">
        <div class="activity-dot" style="background:{{ $activity['color'] }};"></div>
        <div class="activity-content">
          <h4>{{ $activity['title'] }}</h4>
          <p>{{ $activity['description'] }}</p>
          <div class="activity-time">{{ $activity['time'] }}</div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</div>

<!-- ══ ATTENDANCE HEATMAP ══ -->
<div class="card" style="margin-bottom:20px;">
  <div class="card-header">
    <div class="card-title"><i class="fas fa-th"></i> خريطة حرارة الحضور - الشهر الحالي</div>
    <span class="card-action" onclick="window.location='{{ route('admin.attendance.index') }}'">تفاصيل</span>
  </div>
  <div class="card-body">
    <div id="attendance-heatmap" style="display:flex;flex-wrap:wrap;gap:6px;"></div>
    <div style="display:flex;align-items:center;gap:8px;margin-top:12px;font-size:12px;color:var(--text-muted);">
      <div style="width:12px;height:12px;border-radius:3px;background:var(--surface-3);"></div> لا يوجد
      <div style="width:12px;height:12px;border-radius:3px;background:rgba(67,233,123,.3);"></div> 50%+
      <div style="width:12px;height:12px;border-radius:3px;background:rgba(67,233,123,.6);"></div> 75%+
      <div style="width:12px;height:12px;border-radius:3px;background:#43e97b;"></div> 90%+
    </div>
  </div>
</div>

<!-- ════════════════════════════════════
     MODALS
════════════════════════════════════ -->

<!-- Add Student Modal -->
<div class="modal-overlay" id="addStudentModal">
  <div class="modal">
    <div class="modal-header">
      <span style="font-size:17px;font-weight:800;"><i class="fas fa-user-graduate" style="color:var(--accent);margin-left:10px;"></i>إضافة طالب جديد</span>
      <i class="fas fa-times" style="cursor:pointer;color:var(--text-muted);font-size:18px;" onclick="closeModal('addStudentModal')"></i>
    </div>
    <form action="{{ route('admin.students.store') }}" method="POST">
      @csrf
      <div class="modal-body">
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">الاسم الكامل *</label>
            <input type="text" name="name" class="form-input" required placeholder="اسم الطالب">
          </div>
          <div class="form-group">
            <label class="form-label">رقم الهاتف *</label>
            <input type="tel" name="phone" class="form-input" required placeholder="01xxxxxxxxx">
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">البريد الإلكتروني</label>
            <input type="email" name="email" class="form-input" placeholder="student@email.com">
          </div>
          <div class="form-group">
            <label class="form-label">كلمة المرور *</label>
            <input type="password" name="password" class="form-input" required>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">الدفعة</label>
            <select name="batch_id" class="form-select">
              <option value="">-- اختر الدفعة --</option>
              @foreach($batches as $batch)
              <option value="{{ $batch->id }}">{{ $batch->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">نوع الطالب</label>
            <select name="type" class="form-select">
              <option value="center">سنتر</option>
              <option value="online">أونلاين</option>
            </select>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">المدرسة</label>
          <input type="text" name="school" class="form-input" placeholder="اسم المدرسة">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-ghost" onclick="closeModal('addStudentModal')">إلغاء</button>
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ الطالب</button>
      </div>
    </form>
  </div>
</div>

<!-- Send Notification Modal -->
<div class="modal-overlay" id="notifModal">
  <div class="modal">
    <div class="modal-header">
      <span style="font-size:17px;font-weight:800;"><i class="fas fa-bell" style="color:var(--accent-4);margin-left:10px;"></i>إرسال إشعار جماعي</span>
      <i class="fas fa-times" style="cursor:pointer;color:var(--text-muted);" onclick="closeModal('notifModal')"></i>
    </div>
    <form action="{{ route('admin.notifications.send') }}" method="POST">
      @csrf
      <div class="modal-body">
        <div class="form-group">
          <label class="form-label">المستلمون</label>
          <select name="target" class="form-select">
            <option value="all">جميع المستخدمين</option>
            <option value="students">الطلاب فقط</option>
            <option value="parents">أولياء الأمور</option>
            @foreach($batches as $batch)
            <option value="batch_{{ $batch->id }}">دفعة: {{ $batch->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">العنوان</label>
          <input type="text" name="title" class="form-input" required placeholder="عنوان الإشعار">
        </div>
        <div class="form-group">
          <label class="form-label">الرسالة</label>
          <textarea name="body" class="form-textarea" required placeholder="نص الإشعار..."></textarea>
        </div>
        <div class="form-group">
          <label class="form-label">النوع</label>
          <select name="type" class="form-select">
            <option value="info">معلومات</option>
            <option value="warning">تحذير</option>
            <option value="success">نجاح</option>
            <option value="danger">تنبيه</option>
          </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-ghost" onclick="closeModal('notifModal')">إلغاء</button>
        <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane"></i> إرسال</button>
      </div>
    </form>
  </div>
</div>

@endsection

@push('scripts')
<script>
// ── Performance Chart ──
const perfCtx = document.getElementById('performanceChart').getContext('2d');
const perfChart = new Chart(perfCtx, {
  type: 'line',
  data: {
    labels: @json($chartLabels),
    datasets: [
      {
        label: 'متوسط الدرجات',
        data: @json($chartScores),
        borderColor: '#6c63ff',
        backgroundColor: 'rgba(108,99,255,0.1)',
        fill: true, tension: 0.4, pointRadius: 5,
        pointBackgroundColor: '#6c63ff',
      },
      {
        label: 'نسبة الحضور',
        data: @json($chartAttendance),
        borderColor: '#43e97b',
        backgroundColor: 'rgba(67,233,123,0.08)',
        fill: true, tension: 0.4, pointRadius: 5,
        pointBackgroundColor: '#43e97b',
      }
    ]
  },
  options: {
    responsive: true, maintainAspectRatio: false,
    plugins: { legend: { position: 'bottom', labels: { padding: 20, usePointStyle: true, boxWidth: 8 } } },
    scales: {
      y: { beginAtZero: true, max: 100, grid: { color: 'rgba(108,99,255,0.08)' } },
      x: { grid: { display: false } }
    }
  }
});

// ── Batch Donut Chart ──
const batchCtx = document.getElementById('batchChart').getContext('2d');
new Chart(batchCtx, {
  type: 'doughnut',
  data: {
    labels: @json($batchNames),
    datasets: [{
      data: @json($batchCounts),
      backgroundColor: ['#6c63ff','#43e97b','#f7b731','#ff6584','#74b9ff','#fd79a8'],
      borderWidth: 0, hoverOffset: 8,
    }]
  },
  options: {
    responsive: true, maintainAspectRatio: false,
    plugins: {
      legend: { position: 'bottom', labels: { padding: 14, usePointStyle: true, boxWidth: 8 } }
    },
    cutout: '68%'
  }
});

// ── Attendance Heatmap ──
(function() {
  const data = @json($heatmapData);
  const container = document.getElementById('attendance-heatmap');
  const today = new Date();
  const daysInMonth = new Date(today.getFullYear(), today.getMonth()+1, 0).getDate();

  for (let d = 1; d <= daysInMonth; d++) {
    const key = String(d).padStart(2,'0');
    const rate = data[key] || 0;
    const cell = document.createElement('div');
    cell.title = `يوم ${d}: ${rate}% حضور`;
    cell.style.cssText = `
      width:32px;height:32px;border-radius:6px;cursor:default;
      display:flex;align-items:center;justify-content:center;
      font-size:11px;font-weight:600;
      background:${rate >= 90 ? '#43e97b' : rate >= 75 ? 'rgba(67,233,123,.6)' : rate >= 50 ? 'rgba(67,233,123,.3)' : 'var(--surface-3)'};
      color:${rate >= 50 ? '#fff' : 'var(--text-dim)'};
    `;
    cell.textContent = d;
    container.appendChild(cell);
  }
})();

// ── Modals ──
function openModal(id) { document.getElementById(id).classList.add('open'); }
function closeModal(id) { document.getElementById(id).classList.remove('open'); }
document.querySelectorAll('.modal-overlay').forEach(m => {
  m.addEventListener('click', e => { if(e.target === m) m.classList.remove('open'); });
});
</script>
@endpush

@extends('layouts.admin')
@section('title', 'السكرتارية')
@section('page-title', 'لوحة السكرتارية')

@section('content')
<div style="margin-bottom:24px;">
  <h2 style="font-size:24px;font-weight:900;">مرحباً بك في لوحة السكرتارية</h2>
  <p style="color:var(--text-muted);">إدارة سريعة للحضور والنتائج والاشتراكات</p>
</div>

<!-- Quick Stats -->
<div class="stats-row">
  <div class="stat-card">
    <div class="stat-icon" style="background:linear-gradient(135deg,#667eea,#764ba2);">
      <i class="fas fa-users"></i>
    </div>
    <div class="stat-val">{{ $stats['totalStudents'] }}</div>
    <div class="stat-lbl">إجمالي الطلاب</div>
  </div>

  <div class="stat-card">
    <div class="stat-icon" style="background:linear-gradient(135deg,#43e97b,#38f9d7);">
      <i class="fas fa-check-circle"></i>
    </div>
    <div class="stat-val">{{ $stats['presentToday'] }}</div>
    <div class="stat-lbl">حاضر اليوم</div>
  </div>

  <div class="stat-card">
    <div class="stat-icon" style="background:linear-gradient(135deg,#fa709a,#fee140);">
      <i class="fas fa-times-circle"></i>
    </div>
    <div class="stat-val">{{ $stats['absentToday'] }}</div>
    <div class="stat-lbl">غائب اليوم</div>
  </div>

  <div class="stat-card">
    <div class="stat-icon" style="background:linear-gradient(135deg,#f093fb,#f5576c);">
      <i class="fas fa-exclamation-triangle"></i>
    </div>
    <div class="stat-val">{{ $stats['expiringSoon'] }}</div>
    <div class="stat-lbl">اشتراكات قاربت على الانتهاء</div>
  </div>
</div>

<!-- Quick Actions -->
<div class="card" style="margin-bottom:24px;">
  <div class="card-header">
    <h3 class="card-title"><i class="fas fa-bolt"></i> إجراءات سريعة</h3>
  </div>
  <div class="card-body">
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:16px;">
      <a href="{{ route('admin.secretary.attendance') }}" class="btn btn-primary" style="display:flex;align-items:center;justify-content:center;gap:10px;padding:20px;">
        <i class="fas fa-calendar-check" style="font-size:24px;"></i>
        <span style="font-weight:700;">تسجيل الحضور</span>
      </a>
      
      <a href="{{ route('admin.secretary.results') }}" class="btn btn-success" style="display:flex;align-items:center;justify-content:center;gap:10px;padding:20px;">
        <i class="fas fa-clipboard-list" style="font-size:24px;"></i>
        <span style="font-weight:700;">إدخال النتائج</span>
      </a>
      
      <a href="{{ route('admin.secretary.subscriptions') }}" class="btn btn-warning" style="display:flex;align-items:center;justify-content:center;gap:10px;padding:20px;">
        <i class="fas fa-bell" style="font-size:24px;"></i>
        <span style="font-weight:700;">إشعارات الاشتراكات</span>
      </a>
      
      <a href="{{ route('admin.secretary.search') }}" class="btn btn-info" style="display:flex;align-items:center;justify-content:center;gap:10px;padding:20px;">
        <i class="fas fa-search" style="font-size:24px;"></i>
        <span style="font-weight:700;">بحث عن طالب</span>
      </a>
      
      <a href="{{ route('admin.secretary.schedules') }}" class="btn" style="background:linear-gradient(135deg,#f093fb,#f5576c);color:#fff;display:flex;align-items:center;justify-content:center;gap:10px;padding:20px;">
        <i class="fas fa-calendar-alt" style="font-size:24px;"></i>
        <span style="font-weight:700;">جدول الحصص</span>
      </a>
      
      <a href="{{ route('admin.secretary.messaging') }}" class="btn" style="background:linear-gradient(135deg,#fa709a,#fee140);color:#fff;display:flex;align-items:center;justify-content:center;gap:10px;padding:20px;">
        <i class="fas fa-paper-plane" style="font-size:24px;"></i>
        <span style="font-weight:700;">رسائل جماعية</span>
      </a>
    </div>
  </div>
</div>

<!-- Recent Activity -->
<div class="g2">
  <div class="card">
    <div class="card-header">
      <h3 class="card-title"><i class="fas fa-history"></i> آخر تسجيلات الحضور</h3>
    </div>
    <div class="card-body" style="padding:0;">
      <table class="data-table">
        <thead>
          <tr>
            <th>الطالب</th>
            <th>الحالة</th>
            <th>الوقت</th>
          </tr>
        </thead>
        <tbody>
          @forelse($recentAttendance as $att)
          <tr>
            <td>{{ $att->student->name }}</td>
            <td>
              <span class="badge-pill {{ $att->status == 'present' ? 'badge-green' : ($att->status == 'late' ? 'badge-yellow' : 'badge-red') }}">
                {{ $att->status == 'present' ? 'حاضر' : ($att->status == 'late' ? 'متأخر' : 'غائب') }}
              </span>
            </td>
            <td>{{ $att->created_at->diffForHumans() }}</td>
          </tr>
          @empty
          <tr><td colspan="3" style="text-align:center;padding:30px;">لا توجد بيانات</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <h3 class="card-title"><i class="fas fa-exclamation-circle"></i> اشتراكات تحتاج متابعة</h3>
    </div>
    <div class="card-body">
      @forelse($expiringSubscriptions as $sub)
      <div style="padding:12px;background:var(--surface-2);border-radius:8px;margin-bottom:12px;border-right:3px solid #fa709a;">
        <div style="display:flex;justify-content:space-between;align-items:start;margin-bottom:8px;">
          <strong>{{ $sub->student->name }}</strong>
          <span style="font-size:12px;color:var(--text-muted);">{{ $sub->package->name }}</span>
        </div>
        <div style="display:flex;justify-content:space-between;align-items:center;">
          <span style="font-size:12px;color:#fa709a;">
            <i class="fas fa-clock"></i> ينتهي {{ $sub->ends_at->diffForHumans() }}
          </span>
          <form action="{{ route('admin.secretary.subscriptions.notify', $sub) }}" method="POST" style="display:inline;">
            @csrf
            <button type="submit" class="btn btn-sm btn-warning">
              <i class="fas fa-paper-plane"></i> إشعار ولي الأمر
            </button>
          </form>
        </div>
      </div>
      @empty
      <p style="text-align:center;color:var(--text-muted);padding:20px;">لا توجد اشتراكات قاربت على الانتهاء</p>
      @endforelse
    </div>
  </div>
</div>
@endsection

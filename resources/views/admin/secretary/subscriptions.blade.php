@extends('layouts.admin')
@section('title', 'إدارة الاشتراكات')
@section('page-title', 'متابعة الاشتراكات المنتهية')

@section('content')
<div style="margin-bottom:24px;">
  <a href="{{ route('admin.secretary.index') }}" class="btn btn-ghost">
    <i class="fas fa-arrow-right"></i> رجوع للوحة السكرتارية
  </a>
</div>

<div class="card">
  <div class="card-header">
    <h3 class="card-title">
      <i class="fas fa-exclamation-triangle"></i> اشتراكات تحتاج متابعة
      <span class="badge" style="background:#fa709a;color:#fff;font-size:11px;padding:4px 12px;border-radius:12px;margin-right:8px;">
        {{ $expiring->total() }}
      </span>
    </h3>
  </div>
  <div class="card-body" style="padding:0;">
    <table class="data-table">
      <thead>
        <tr>
          <th>الطالب</th>
          <th>ولي الأمر</th>
          <th>الباقة</th>
          <th>تاريخ الانتهاء</th>
          <th>الأيام المتبقية</th>
          <th>الحالة</th>
          <th>الإجراءات</th>
        </tr>
      </thead>
      <tbody>
        @forelse($expiring as $subscription)
        @php
        $daysLeft = now()->diffInDays($subscription->ends_at, false);
        $parent = $subscription->student->parents->first();
        @endphp
        <tr style="background:{{ $daysLeft <= 3 ? '#fff5f5' : ($daysLeft <= 7 ? '#fffbeb' : '#fff') }};">
          <td>
            <div style="display:flex;align-items:center;gap:10px;">
              <img src="https://ui-avatars.com/api/?name={{ urlencode($subscription->student->name) }}&background=6c63ff&color=fff&size=32" style="width:32px;height:32px;border-radius:50%;" alt="">
              <div>
                <strong>{{ $subscription->student->name }}</strong>
                <div style="font-size:11px;color:var(--text-muted);">{{ $subscription->student->email }}</div>
              </div>
            </div>
          </td>
          <td>
            @if($parent)
            <div>
              <strong>{{ $parent->name }}</strong>
              <div style="font-size:11px;color:var(--text-muted);">{{ $parent->email }}</div>
            </div>
            @else
            <span style="color:var(--text-muted);">لا يوجد</span>
            @endif
          </td>
          <td>
            <strong>{{ $subscription->package->name }}</strong>
            <div style="font-size:11px;color:var(--text-muted);">{{ number_format($subscription->amount_paid, 2) }} جنيه</div>
          </td>
          <td>{{ $subscription->ends_at->format('Y-m-d') }}</td>
          <td>
            <span style="font-weight:700;color:{{ $daysLeft <= 3 ? '#fa709a' : ($daysLeft <= 7 ? '#fee140' : '#43e97b') }};">
              {{ max(0, $daysLeft) }} يوم
            </span>
          </td>
          <td>
            @if($daysLeft <= 0)
            <span class="badge-pill badge-red">منتهي</span>
            @elseif($daysLeft <= 3)
            <span class="badge-pill badge-red">عاجل</span>
            @elseif($daysLeft <= 7)
            <span class="badge-pill badge-yellow">تحذير</span>
            @else
            <span class="badge-pill badge-green">نشط</span>
            @endif
          </td>
          <td>
            @if($parent)
            <form action="{{ route('admin.secretary.subscriptions.notify', $subscription) }}" method="POST" style="display:inline;">
              @csrf
              <button type="submit" class="btn btn-sm btn-warning" title="إرسال إشعار لولي الأمر">
                <i class="fas fa-paper-plane"></i> إشعار
              </button>
            </form>
            @else
            <span style="font-size:11px;color:var(--text-muted);">لا يوجد ولي أمر</span>
            @endif
            
            <a href="{{ route('admin.subscriptions.edit', $subscription) }}" class="btn btn-sm btn-ghost" title="تجديد الاشتراك">
              <i class="fas fa-edit"></i>
            </a>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="7" style="text-align:center;padding:60px;">
            <i class="fas fa-check-circle" style="font-size:48px;color:#43e97b;margin-bottom:16px;"></i>
            <p style="color:var(--text-muted);">لا توجد اشتراكات تحتاج متابعة</p>
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<div style="margin-top:20px;">
  {{ $expiring->links('pagination.custom') }}
</div>

<!-- Bulk Actions -->
@if($expiring->count() > 0)
<div class="card" style="margin-top:24px;">
  <div class="card-header">
    <h3 class="card-title"><i class="fas fa-bolt"></i> إجراءات جماعية</h3>
  </div>
  <div class="card-body">
    <div style="display:flex;gap:12px;flex-wrap:wrap;">
      <button type="button" class="btn btn-warning" onclick="notifyAll()">
        <i class="fas fa-bell"></i> إرسال إشعار لجميع أولياء الأمور
      </button>
      
      <a href="{{ route('admin.subscriptions.index') }}" class="btn btn-primary">
        <i class="fas fa-list"></i> عرض جميع الاشتراكات
      </a>
      
      <a href="{{ route('admin.subscriptions.create') }}" class="btn btn-success">
        <i class="fas fa-plus"></i> إضافة اشتراك جديد
      </a>
    </div>
  </div>
</div>
@endif

<!-- Statistics -->
<div class="g3" style="margin-top:24px;">
  <div class="card">
    <div class="card-body" style="text-align:center;">
      <div style="font-size:36px;font-weight:900;color:#fa709a;margin-bottom:8px;">
        {{ $expiring->where('ends_at', '<=', now()->addDays(3))->count() }}
      </div>
      <div style="font-size:13px;color:var(--text-muted);">تنتهي خلال 3 أيام</div>
    </div>
  </div>
  
  <div class="card">
    <div class="card-body" style="text-align:center;">
      <div style="font-size:36px;font-weight:900;color:#fee140;margin-bottom:8px;">
        {{ $expiring->whereBetween('ends_at', [now()->addDays(4), now()->addDays(7)])->count() }}
      </div>
      <div style="font-size:13px;color:var(--text-muted);">تنتهي خلال أسبوع</div>
    </div>
  </div>
  
  <div class="card">
    <div class="card-body" style="text-align:center;">
      <div style="font-size:36px;font-weight:900;color:#43e97b;margin-bottom:8px;">
        {{ $expiring->where('ends_at', '>', now()->addDays(7))->count() }}
      </div>
      <div style="font-size:13px;color:var(--text-muted);">تنتهي خلال شهر</div>
    </div>
  </div>
</div>

<script>
function notifyAll() {
  if (confirm('هل تريد إرسال إشعار لجميع أولياء الأمور؟')) {
    // This would need a bulk notify endpoint
    alert('سيتم إضافة هذه الميزة قريباً');
  }
}
</script>
@endsection

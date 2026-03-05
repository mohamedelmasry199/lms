@extends('layouts.admin')
@section('title', 'تفاصيل الاشتراك')
@section('page-title', 'تفاصيل الاشتراك')

@section('content')
<div class="grid-2">
  <div class="card">
    <div class="card-header">
      <h3 class="card-title"><i class="fas fa-info-circle"></i> معلومات الاشتراك</h3>
    </div>
    <div class="card-body">
      <div style="display:flex;flex-direction:column;gap:12px;">
        <div style="display:flex;justify-content:space-between;padding:12px;background:var(--surface-3);border-radius:8px;">
          <span style="color:var(--text-muted);">الطالب</span>
          <strong>{{ $subscription->student->name }}</strong>
        </div>
        <div style="display:flex;justify-content:space-between;padding:12px;background:var(--surface-3);border-radius:8px;">
          <span style="color:var(--text-muted);">الباقة</span>
          <strong>{{ $subscription->package->name }}</strong>
        </div>
        <div style="display:flex;justify-content:space-between;padding:12px;background:var(--surface-3);border-radius:8px;">
          <span style="color:var(--text-muted);">تاريخ البدء</span>
          <strong>{{ $subscription->starts_at->format('Y-m-d') }}</strong>
        </div>
        <div style="display:flex;justify-content:space-between;padding:12px;background:var(--surface-3);border-radius:8px;">
          <span style="color:var(--text-muted);">تاريخ الانتهاء</span>
          <strong>{{ $subscription->ends_at->format('Y-m-d') }}</strong>
        </div>
        <div style="display:flex;justify-content:space-between;padding:12px;background:var(--surface-3);border-radius:8px;">
          <span style="color:var(--text-muted);">المبلغ المدفوع</span>
          <strong style="color:var(--accent);">{{ $subscription->amount_paid }} جنيه</strong>
        </div>
        <div style="display:flex;justify-content:space-between;padding:12px;background:var(--surface-3);border-radius:8px;">
          <span style="color:var(--text-muted);">الحالة</span>
          <span class="badge-pill {{ $subscription->status === 'active' ? 'badge-green' : 'badge-red' }}">
            {{ $subscription->status === 'active' ? 'نشط' : 'منتهي' }}
          </span>
        </div>
      </div>

      <div style="margin-top:20px;">
        <a href="{{ route('admin.subscriptions.edit', $subscription) }}" class="btn btn-primary" style="width:100%;">
          <i class="fas fa-edit"></i> تعديل
        </a>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <h3 class="card-title"><i class="fas fa-clock"></i> المدة المتبقية</h3>
    </div>
    <div class="card-body">
      <div style="text-align:center;padding:30px;">
        @php
        $daysLeft = now()->diffInDays($subscription->ends_at, false);
        @endphp
        <div style="font-size:48px;font-weight:900;color:{{ $daysLeft > 0 ? 'var(--accent-3)' : 'var(--accent-2)' }};margin-bottom:8px;">
          {{ max(0, $daysLeft) }}
        </div>
        <p style="color:var(--text-muted);">يوم متبقي</p>
      </div>
    </div>
  </div>
</div>
@endsection

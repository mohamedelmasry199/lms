@extends('layouts.admin')
@section('title', 'الاشتراكات')
@section('page-title', 'إدارة الاشتراكات')

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;">
  <h2 style="font-size:24px;font-weight:900;">اشتراكات الطلاب</h2>
  <a href="{{ route('admin.subscriptions.create') }}" class="btn btn-primary">
    <i class="fas fa-plus"></i> اشتراك جديد
  </a>
</div>

<div class="card">
  <div class="card-body" style="padding:0;">
    <table class="data-table">
      <thead>
        <tr>
          <th>الطالب</th>
          <th>الباقة</th>
          <th>تاريخ البدء</th>
          <th>تاريخ الانتهاء</th>
          <th>المبلغ</th>
          <th>الحالة</th>
          <th>الإجراءات</th>
        </tr>
      </thead>
      <tbody>
        @forelse($subscriptions as $sub)
        <tr>
          <td>
            <div style="display:flex;align-items:center;gap:10px;">
              <img src="https://ui-avatars.com/api/?name={{ urlencode($sub->student->name) }}&background=6c63ff&color=fff&size=34" class="avatar" alt="">
              <span style="font-weight:600;">{{ $sub->student->name }}</span>
            </div>
          </td>
          <td>{{ $sub->package->name }}</td>
          <td>{{ $sub->starts_at?->format('Y-m-d') ?? '-' }}</td>
          <td>{{ $sub->ends_at?->format('Y-m-d') ?? '-' }}</td>
          <td><strong style="color:var(--accent);">{{ number_format($sub->amount_paid, 2) }} جنيه</strong></td>
          <td>
            @if($sub->is_active)
            <span class="badge-pill badge-green">نشط</span>
            @else
            <span class="badge-pill badge-red">منتهي</span>
            @endif
          </td>
          <td>
            <a href="{{ route('admin.subscriptions.edit', $sub) }}" class="btn btn-ghost btn-sm">
              <i class="fas fa-edit"></i>
            </a>
          </td>
        </tr>
        @empty
        <tr><td colspan="7" style="text-align:center;padding:40px;color:var(--text-muted);">لا توجد اشتراكات</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<div style="margin-top:20px;">
  {{ $subscriptions->links('pagination.custom') }}
</div>
@endsection

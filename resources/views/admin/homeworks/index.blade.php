@extends('layouts.admin')
@section('title', 'الواجبات')
@section('page-title', 'إدارة الواجبات')

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;">
  <h2 style="font-size:24px;font-weight:900;">الواجبات المنزلية</h2>
  <a href="{{ route('admin.homeworks.create') }}" class="btn btn-primary">
    <i class="fas fa-plus"></i> واجب جديد
  </a>
</div>

<div style="display:grid;grid-template-columns:repeat(2,1fr);gap:18px;">
  @forelse($homeworks as $hw)
  <div class="card">
    <div class="card-body">
      <div style="display:flex;justify-content:space-between;align-items:start;margin-bottom:12px;">
        <h3 style="font-size:16px;font-weight:700;">{{ $hw->title }}</h3>
        <span class="badge-pill badge-blue">{{ $hw->batch?->name ?? 'غير محدد' }}</span>
      </div>
      <p style="font-size:13px;color:var(--text-muted);margin-bottom:14px;">{{ Str::limit($hw->description, 100) }}</p>
      
      <div style="display:flex;gap:12px;margin-bottom:14px;font-size:12px;color:var(--text-muted);">
        <span><i class="fas fa-calendar"></i> {{ $hw->due_date->format('Y-m-d') }}</span>
        <span><i class="fas fa-users"></i> {{ $hw->submissions_count ?? 0 }} تسليم</span>
      </div>

      <div style="display:flex;gap:6px;">
        <a href="{{ route('admin.homeworks.show', $hw) }}" class="btn btn-ghost btn-sm"><i class="fas fa-eye"></i> عرض</a>
        <a href="{{ route('admin.homeworks.submissions', $hw) }}" class="btn btn-ghost btn-sm"><i class="fas fa-list"></i> التسليمات</a>
        <a href="{{ route('admin.homeworks.edit', $hw) }}" class="btn btn-ghost btn-sm"><i class="fas fa-edit"></i> تعديل</a>
      </div>
    </div>
  </div>
  @empty
  <div style="grid-column:1/-1;text-align:center;padding:60px;color:var(--text-muted);">
    <i class="fas fa-tasks" style="font-size:48px;margin-bottom:16px;opacity:.3;"></i>
    <p>لا توجد واجبات</p>
  </div>
  @endforelse
</div>

<div style="margin-top:24px;">
  {{ $homeworks->links('pagination.custom') }}
</div>
@endsection

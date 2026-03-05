@extends('layouts.admin')
@section('title', 'تفاصيل ولي الأمر')
@section('page-title', $parent->name)

@section('content')
<div class="grid-3">
  <div>
    <div class="card" style="margin-bottom:20px;">
      <div class="card-header">
        <h3 class="card-title"><i class="fas fa-user"></i> معلومات ولي الأمر</h3>
      </div>
      <div class="card-body">
        <div style="text-align:center;margin-bottom:20px;">
          <img src="https://ui-avatars.com/api/?name={{ urlencode($parent->name) }}&background=6c63ff&color=fff&size=100" style="width:100px;height:100px;border-radius:16px;margin-bottom:12px;" alt="">
          <h3 style="font-size:18px;font-weight:800;margin-bottom:4px;">{{ $parent->name }}</h3>
          <p style="font-size:13px;color:var(--text-muted);">{{ $parent->email }}</p>
        </div>

        <div style="display:flex;flex-direction:column;gap:12px;">
          <div style="display:flex;justify-content:space-between;padding:10px;background:var(--surface-3);border-radius:8px;">
            <span style="color:var(--text-muted);">الهاتف</span>
            <strong>{{ $parent->phone ?? '-' }}</strong>
          </div>
          <div style="display:flex;justify-content:space-between;padding:10px;background:var(--surface-3);border-radius:8px;">
            <span style="color:var(--text-muted);">عدد الأبناء</span>
            <strong>{{ $parent->children->count() }}</strong>
          </div>
          <div style="display:flex;justify-content:space-between;padding:10px;background:var(--surface-3);border-radius:8px;">
            <span style="color:var(--text-muted);">تاريخ التسجيل</span>
            <strong>{{ $parent->created_at->format('Y-m-d') }}</strong>
          </div>
        </div>

        <div style="margin-top:20px;display:flex;gap:8px;">
          <a href="{{ route('admin.parents.edit', $parent) }}" class="btn btn-primary" style="flex:1;">
            <i class="fas fa-edit"></i> تعديل
          </a>
        </div>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <h3 class="card-title"><i class="fas fa-users"></i> الأبناء</h3>
    </div>
    <div class="card-body">
      @forelse($parent->children as $child)
      <div style="display:flex;align-items:center;gap:12px;padding:14px;background:var(--surface-3);border-radius:10px;margin-bottom:10px;">
        <img src="https://ui-avatars.com/api/?name={{ urlencode($child->name) }}&background=6c63ff&color=fff&size=50" style="width:50px;height:50px;border-radius:10px;" alt="">
        <div style="flex:1;">
          <h4 style="font-size:14px;font-weight:700;margin-bottom:3px;">{{ $child->name }}</h4>
          <p style="font-size:12px;color:var(--text-muted);">{{ $child->profile?->batch?->name ?? 'بدون دفعة' }}</p>
        </div>
        <div style="text-align:center;">
          <div style="font-size:18px;font-weight:900;color:var(--accent);">
            {{ round($child->examAttempts->where('status', 'completed')->avg('percentage') ?? 0) }}%
          </div>
          <div style="font-size:10px;color:var(--text-muted);">المعدل</div>
        </div>
        <a href="{{ route('admin.students.show', $child) }}" class="btn btn-ghost btn-sm">
          <i class="fas fa-eye"></i>
        </a>
      </div>
      @empty
      <p style="text-align:center;color:var(--text-muted);padding:30px;">لا يوجد أبناء مسجلون</p>
      @endforelse
    </div>
  </div>
</div>
@endsection

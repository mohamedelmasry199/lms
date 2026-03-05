@extends('layouts.admin')
@section('title', 'تفاصيل الواجب')
@section('page-title', $homework->title)

@section('content')
<div class="grid-3">
  <div class="card">
    <div class="card-header">
      <h3 class="card-title"><i class="fas fa-info-circle"></i> معلومات الواجب</h3>
    </div>
    <div class="card-body">
      <h2 style="font-size:20px;font-weight:800;margin-bottom:12px;">{{ $homework->title }}</h2>
      <p style="font-size:14px;color:var(--text-muted);line-height:1.7;margin-bottom:16px;">{{ $homework->description }}</p>
      
      <div style="display:flex;flex-direction:column;gap:10px;">
        <div style="display:flex;justify-content:space-between;padding:10px;background:var(--surface-3);border-radius:8px;">
          <span style="color:var(--text-muted);">الدفعة</span>
          <strong>{{ $homework->batch?->name ?? 'غير محدد' }}</strong>
        </div>
        <div style="display:flex;justify-content:space-between;padding:10px;background:var(--surface-3);border-radius:8px;">
          <span style="color:var(--text-muted);">تاريخ التسليم</span>
          <strong>{{ $homework->due_date->format('Y-m-d H:i') }}</strong>
        </div>
        <div style="display:flex;justify-content:space-between;padding:10px;background:var(--surface-3);border-radius:8px;">
          <span style="color:var(--text-muted);">عدد التسليمات</span>
          <strong>{{ $homework->submissions->count() }}</strong>
        </div>
      </div>

      <div style="margin-top:20px;display:flex;gap:8px;">
        <a href="{{ route('admin.homeworks.edit', $homework) }}" class="btn btn-primary" style="flex:1;">
          <i class="fas fa-edit"></i> تعديل
        </a>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <h3 class="card-title"><i class="fas fa-list"></i> التسليمات</h3>
    </div>
    <div class="card-body">
      @forelse($homework->submissions as $submission)
      <div style="display:flex;align-items:center;gap:10px;padding:12px;background:var(--surface-3);border-radius:8px;margin-bottom:8px;">
        <img src="https://ui-avatars.com/api/?name={{ urlencode($submission->student->name) }}&background=6c63ff&color=fff&size=40" style="width:40px;height:40px;border-radius:8px;" alt="">
        <div style="flex:1;">
          <div style="font-size:13px;font-weight:700;">{{ $submission->student->name }}</div>
          <div style="font-size:11px;color:var(--text-muted);">{{ $submission->created_at->diffForHumans() }}</div>
        </div>
        <span class="badge-pill badge-green">تم</span>
      </div>
      @empty
      <p style="text-align:center;color:var(--text-muted);padding:30px;">لا توجد تسليمات</p>
      @endforelse
    </div>
  </div>
</div>
@endsection

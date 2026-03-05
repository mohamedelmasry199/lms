@extends('layouts.admin')
@section('title', 'تفاصيل المدرس')
@section('page-title', $teacher->name)

@section('content')
<div class="grid-3">
  <div class="card">
    <div class="card-header">
      <h3 class="card-title"><i class="fas fa-user"></i> معلومات المدرس</h3>
    </div>
    <div class="card-body">
      <div style="text-align:center;margin-bottom:20px;">
        <img src="https://ui-avatars.com/api/?name={{ urlencode($teacher->name) }}&background=6c63ff&color=fff&size=100" style="width:100px;height:100px;border-radius:16px;margin-bottom:12px;" alt="">
        <h3 style="font-size:18px;font-weight:800;margin-bottom:4px;">{{ $teacher->name }}</h3>
        <p style="font-size:13px;color:var(--text-muted);">{{ $teacher->email }}</p>
      </div>

      <div style="display:flex;flex-direction:column;gap:12px;">
        <div style="display:flex;justify-content:space-between;padding:10px;background:var(--surface-3);border-radius:8px;">
          <span style="color:var(--text-muted);">الهاتف</span>
          <strong>{{ $teacher->phone }}</strong>
        </div>
        <div style="display:flex;justify-content:space-between;padding:10px;background:var(--surface-3);border-radius:8px;">
          <span style="color:var(--text-muted);">تاريخ التسجيل</span>
          <strong>{{ $teacher->created_at->format('Y-m-d') }}</strong>
        </div>
      </div>

      <div style="margin-top:20px;">
        <a href="{{ route('admin.teachers.edit', $teacher) }}" class="btn btn-primary" style="width:100%;">
          <i class="fas fa-edit"></i> تعديل
        </a>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <h3 class="card-title"><i class="fas fa-chart-bar"></i> الإحصائيات</h3>
    </div>
    <div class="card-body">
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
        <div style="text-align:center;padding:16px;background:var(--surface-3);border-radius:10px;">
          <div style="font-size:28px;font-weight:900;color:var(--accent);">{{ $teacher->batches_count ?? 0 }}</div>
          <div style="font-size:11px;color:var(--text-muted);">دفعة</div>
        </div>
        <div style="text-align:center;padding:16px;background:var(--surface-3);border-radius:10px;">
          <div style="font-size:28px;font-weight:900;color:var(--accent-3);">{{ $teacher->lessons_count ?? 0 }}</div>
          <div style="font-size:11px;color:var(--text-muted);">درس</div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

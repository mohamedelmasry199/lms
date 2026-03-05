@extends('layouts.admin')
@section('title', 'الدفعات')
@section('page-title', 'إدارة الدفعات')

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;">
  <h2 style="font-size:24px;font-weight:900;">الدفعات الدراسية</h2>
  <a href="{{ route('admin.batches.create') }}" class="btn btn-primary">
    <i class="fas fa-plus"></i> دفعة جديدة
  </a>
</div>

<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:18px;">
  @forelse($batches as $batch)
  <div class="card">
    <div class="card-body">
      <div style="display:flex;justify-content:space-between;align-items:start;margin-bottom:12px;">
        <h3 style="font-size:18px;font-weight:800;">{{ $batch->name }}</h3>
        <span class="badge-pill badge-blue">{{ $batch->year }}</span>
      </div>
      <p style="font-size:13px;color:var(--text-muted);margin-bottom:16px;">{{ $batch->description }}</p>
      
      <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:10px;margin-bottom:14px;">
        <div style="text-align:center;padding:12px;background:var(--surface-3);border-radius:10px;">
          <div style="font-size:24px;font-weight:900;color:var(--accent);">{{ $batch->students_count ?? 0 }}</div>
          <div style="font-size:11px;color:var(--text-muted);">طالب</div>
        </div>
        <div style="text-align:center;padding:12px;background:var(--surface-3);border-radius:10px;">
          <div style="font-size:24px;font-weight:900;color:var(--accent-3);">{{ $batch->lessons_count ?? 0 }}</div>
          <div style="font-size:11px;color:var(--text-muted);">درس</div>
        </div>
      </div>

      <div style="display:flex;gap:6px;">
        <a href="{{ route('admin.batches.show', $batch) }}" class="btn btn-ghost btn-sm"><i class="fas fa-eye"></i> عرض</a>
        <a href="{{ route('admin.batches.edit', $batch) }}" class="btn btn-ghost btn-sm"><i class="fas fa-edit"></i> تعديل</a>
      </div>
    </div>
  </div>
  @empty
  <div style="grid-column:1/-1;text-align:center;padding:60px;color:var(--text-muted);">
    <i class="fas fa-layer-group" style="font-size:48px;margin-bottom:16px;opacity:.3;"></i>
    <p>لا توجد دفعات</p>
  </div>
  @endforelse
</div>
@endsection

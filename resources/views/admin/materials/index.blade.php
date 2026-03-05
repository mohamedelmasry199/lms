@extends('layouts.admin')
@section('title', 'المواد التعليمية')
@section('page-title', 'إدارة المواد')

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;">
  <h2 style="font-size:24px;font-weight:900;">المواد التعليمية (PDF)</h2>
  <a href="{{ route('admin.materials.create') }}" class="btn btn-primary">
    <i class="fas fa-plus"></i> رفع ملف جديد
  </a>
</div>

<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:18px;">
  @forelse($materials as $material)
  <div class="card">
    <div class="card-body">
      <div style="width:60px;height:60px;border-radius:12px;background:linear-gradient(135deg,var(--accent-2),#c94b4b);display:flex;align-items:center;justify-content:center;font-size:28px;margin-bottom:14px;">
        <i class="fas fa-file-pdf"></i>
      </div>
      <h3 style="font-size:14px;font-weight:700;margin-bottom:6px;">{{ $material->title }}</h3>
      <p style="font-size:11px;color:var(--text-muted);margin-bottom:10px;">{{ $material->lesson->batch->name ?? 'غير محدد' }}</p>
      <div style="font-size:11px;color:var(--text-dim);margin-bottom:12px;">
        <i class="fas fa-download"></i> {{ $material->downloads ?? 0 }} تحميل
      </div>
      <div style="display:flex;gap:4px;">
        <a href="{{ $material->file_url }}" target="_blank" class="btn btn-ghost btn-sm" style="flex:1;"><i class="fas fa-eye"></i></a>
        <a href="{{ route('admin.materials.edit', $material) }}" class="btn btn-ghost btn-sm"><i class="fas fa-edit"></i></a>
      </div>
    </div>
  </div>
  @empty
  <div style="grid-column:1/-1;text-align:center;padding:60px;color:var(--text-muted);">
    <i class="fas fa-file-pdf" style="font-size:48px;margin-bottom:16px;opacity:.3;"></i>
    <p>لا توجد مواد</p>
  </div>
  @endforelse
</div>

<div style="margin-top:24px;">
  {{ $materials->links('pagination.custom') }}
</div>
@endsection

@extends('layouts.admin')
@section('title', 'الباقات')
@section('page-title', 'إدارة الباقات')

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;">
  <h2 style="font-size:24px;font-weight:900;">باقات الاشتراك</h2>
  <a href="{{ route('admin.packages.create') }}" class="btn btn-primary">
    <i class="fas fa-plus"></i> باقة جديدة
  </a>
</div>

<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:20px;">
  @forelse($packages as $package)
  <div class="card" style="border:2px solid {{ $package->is_featured ? 'var(--accent)' : 'var(--border)' }};">
    @if($package->is_featured)
    <div style="background:var(--accent);color:#fff;text-align:center;padding:6px;font-size:11px;font-weight:700;">
      الأكثر شعبية
    </div>
    @endif
    <div class="card-body">
      <h3 style="font-size:20px;font-weight:800;margin-bottom:8px;">{{ $package->name }}</h3>
      <div style="margin-bottom:16px;">
        <span style="font-size:36px;font-weight:900;color:var(--accent);">{{ $package->price }}</span>
        <span style="color:var(--text-muted);">جنيه</span>
        <span style="font-size:13px;color:var(--text-muted);">/ {{ $package->duration_days }} يوم</span>
      </div>
      <p style="font-size:13px;color:var(--text-muted);margin-bottom:16px;">{{ $package->description }}</p>
      
      <div style="margin-bottom:16px;">
        @foreach(explode(',', $package->features ?? '') as $feature)
        <div style="display:flex;align-items:center;gap:8px;padding:6px 0;font-size:13px;">
          <i class="fas fa-check" style="color:var(--accent-3);"></i>
          <span>{{ trim($feature) }}</span>
        </div>
        @endforeach
      </div>

      <div style="display:flex;gap:6px;">
        <a href="{{ route('admin.packages.edit', $package) }}" class="btn btn-ghost btn-sm" style="flex:1;"><i class="fas fa-edit"></i> تعديل</a>
      </div>
    </div>
  </div>
  @empty
  <div style="grid-column:1/-1;text-align:center;padding:60px;color:var(--text-muted);">
    <i class="fas fa-gem" style="font-size:48px;margin-bottom:16px;opacity:.3;"></i>
    <p>لا توجد باقات</p>
  </div>
  @endforelse
</div>
@endsection

@extends('layouts.admin')
@section('title', 'تفاصيل الباقة')
@section('page-title', $package->name)

@section('content')
<div class="grid-3">
  <div class="card">
    <div class="card-header">
      <h3 class="card-title"><i class="fas fa-gem"></i> معلومات الباقة</h3>
    </div>
    <div class="card-body">
      <h2 style="font-size:24px;font-weight:900;margin-bottom:8px;">{{ $package->name }}</h2>
      <p style="font-size:14px;color:var(--text-muted);margin-bottom:20px;">{{ $package->description }}</p>
      
      <div style="text-align:center;padding:20px;background:var(--surface-3);border-radius:12px;margin-bottom:20px;">
        <div style="font-size:48px;font-weight:900;color:var(--accent);margin-bottom:4px;">{{ $package->price }}</div>
        <div style="font-size:14px;color:var(--text-muted);">جنيه / {{ $package->duration_days }} يوم</div>
      </div>

      <div style="margin-bottom:20px;">
        <strong style="font-size:14px;margin-bottom:10px;display:block;">المميزات:</strong>
        @foreach(explode("\n", $package->features ?? '') as $feature)
        @if(trim($feature))
        <div style="display:flex;align-items:center;gap:8px;padding:8px 0;font-size:13px;">
          <i class="fas fa-check" style="color:var(--accent-3);"></i>
          <span>{{ trim($feature) }}</span>
        </div>
        @endif
        @endforeach
      </div>

      <a href="{{ route('admin.packages.edit', $package) }}" class="btn btn-primary" style="width:100%;">
        <i class="fas fa-edit"></i> تعديل
      </a>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <h3 class="card-title"><i class="fas fa-users"></i> الاشتراكات</h3>
    </div>
    <div class="card-body">
      <div style="text-align:center;padding:20px;margin-bottom:16px;">
        <div style="font-size:36px;font-weight:900;color:var(--accent);">{{ $package->subscriptions->count() }}</div>
        <p style="color:var(--text-muted);">اشتراك نشط</p>
      </div>

      @foreach($package->subscriptions->take(5) as $sub)
      <div style="display:flex;align-items:center;gap:10px;padding:10px;background:var(--surface-3);border-radius:8px;margin-bottom:8px;">
        <img src="https://ui-avatars.com/api/?name={{ urlencode($sub->student->name) }}&background=6c63ff&color=fff&size=40" style="width:40px;height:40px;border-radius:8px;" alt="">
        <div style="flex:1;">
          <div style="font-size:13px;font-weight:700;">{{ $sub->student->name }}</div>
          <div style="font-size:11px;color:var(--text-muted);">{{ $sub->starts_at->format('Y-m-d') }}</div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</div>
@endsection

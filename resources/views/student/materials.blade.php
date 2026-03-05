@extends('layouts.student')
@section('title', 'المواد التعليمية')
@section('page-title', 'الملخصات والمواد')

@section('content')
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:18px;">
  @forelse($materials as $material)
  <div class="card" style="cursor:pointer;" onclick="window.open('{{ $material->file_url }}', '_blank')">
    <div class="card-bd">
      <div style="width:60px;height:60px;border-radius:12px;background:linear-gradient(135deg,var(--accent2),#c94b4b);display:flex;align-items:center;justify-content:center;font-size:28px;margin-bottom:14px;">
        <i class="fas fa-file-pdf"></i>
      </div>
      <h3 style="font-size:15px;font-weight:700;margin-bottom:6px;">{{ $material->title }}</h3>
      <p style="font-size:12px;color:var(--muted);margin-bottom:12px;">{{ Str::limit($material->description, 60) }}</p>
      <div style="display:flex;justify-content:space-between;align-items:center;font-size:11px;color:var(--dim);">
        <span><i class="fas fa-download"></i> {{ $material->downloads ?? 0 }}</span>
        <span>{{ $material->size }}</span>
      </div>
    </div>
  </div>
  @empty
  <div style="grid-column:1/-1;text-align:center;padding:60px;color:var(--muted);">
    <i class="fas fa-file-pdf" style="font-size:48px;margin-bottom:16px;opacity:.3;"></i>
    <p>لا توجد مواد متاحة</p>
  </div>
  @endforelse
</div>
@endsection

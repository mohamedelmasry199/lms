@extends('layouts.student')
@section('title', $lesson->title)
@section('page-title', $lesson->title)

@section('content')
<div class="g3">
  <div>
    <div class="card" style="margin-bottom:18px;">
      <div class="card-bd" style="padding:0;">
        <div style="position:relative;padding-top:56.25%;background:#000;">
          @if($lesson->video_url)
          <iframe src="https://www.youtube.com/embed/{{ $lesson->video_id }}?autoplay=1" 
            style="position:absolute;top:0;left:0;width:100%;height:100%;" 
            frameborder="0" 
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
            allowfullscreen>
          </iframe>
          @endif
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-hd">
        <h3 class="card-title"><i class="fas fa-info-circle"></i> عن الدرس</h3>
      </div>
      <div class="card-bd">
        <h2 style="font-size:20px;font-weight:800;margin-bottom:12px;">{{ $lesson->title }}</h2>
        <p style="font-size:14px;color:var(--muted);line-height:1.7;">{{ $lesson->description }}</p>
        
        <div style="display:flex;gap:16px;margin-top:20px;padding-top:20px;border-top:1px solid var(--border);">
          <div style="display:flex;align-items:center;gap:8px;font-size:13px;color:var(--muted);">
            <i class="fas fa-clock"></i>
            <span>{{ $lesson->duration }} دقيقة</span>
          </div>
          <div style="display:flex;align-items:center;gap:8px;font-size:13px;color:var(--muted);">
            <i class="fas fa-eye"></i>
            <span>{{ $lesson->views_count ?? 0 }} مشاهدة</span>
          </div>
          <div style="display:flex;align-items:center;gap:8px;font-size:13px;color:var(--muted);">
            <i class="fas fa-layer-group"></i>
            <span>{{ $lesson->batch?->name ?? 'غير محدد' }}</span>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div>
    <div class="card" style="margin-bottom:18px;">
      <div class="card-hd">
        <h3 class="card-title"><i class="fas fa-list"></i> دروس أخرى</h3>
      </div>
      <div class="card-bd">
        @foreach($relatedLessons as $related)
        <div style="display:flex;gap:10px;padding:10px 0;border-bottom:1px solid rgba(255,255,255,.03);cursor:pointer;" onclick="window.location='{{ route('student.lessons.show', $related) }}'">
          <div style="width:70px;height:45px;border-radius:6px;background:linear-gradient(135deg,var(--accent),var(--accent2));flex-shrink:0;position:relative;overflow:hidden;">
            @if($related->video_url)
            <img src="https://img.youtube.com/vi/{{ $related->video_id }}/default.jpg" style="width:100%;height:100%;object-fit:cover;" alt="">
            @endif
          </div>
          <div style="flex:1;">
            <h4 style="font-size:12px;font-weight:700;margin-bottom:3px;">{{ $related->title }}</h4>
            <p style="font-size:10px;color:var(--muted);">{{ $related->duration }} دقيقة</p>
          </div>
        </div>
        @endforeach
      </div>
    </div>

    <div class="card">
      <div class="card-hd">
        <h3 class="card-title"><i class="fas fa-download"></i> المرفقات</h3>
      </div>
      <div class="card-bd">
        @forelse($lesson->materials as $material)
        <a href="{{ $material->file_url }}" target="_blank" style="display:flex;align-items:center;gap:10px;padding:12px;background:var(--surface2);border-radius:8px;margin-bottom:8px;text-decoration:none;color:inherit;">
          <i class="fas fa-file-pdf" style="font-size:24px;color:var(--accent2);"></i>
          <div style="flex:1;">
            <div style="font-size:13px;font-weight:700;">{{ $material->title }}</div>
            <div style="font-size:11px;color:var(--muted);">PDF • {{ $material->size }}</div>
          </div>
          <i class="fas fa-download" style="color:var(--muted);"></i>
        </a>
        @empty
        <p style="text-align:center;color:var(--muted);padding:20px;font-size:13px;">لا توجد مرفقات</p>
        @endforelse
      </div>
    </div>
  </div>
</div>
@endsection

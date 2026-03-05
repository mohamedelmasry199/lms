@extends('layouts.student')
@section('title', 'الدروس')
@section('page-title', 'مكتبة الدروس')

@section('content')
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:20px;">
  @forelse($lessons as $lesson)
  <div class="card" style="cursor:pointer;transition:all .2s;" onclick="window.location='{{ route('student.lessons.show', $lesson) }}'">
    <div style="position:relative;padding-top:56.25%;background:linear-gradient(135deg,var(--accent),var(--accent2));overflow:hidden;">
      @if($lesson->video_url)
      <img src="https://img.youtube.com/vi/{{ $lesson->video_id }}/mqdefault.jpg" style="position:absolute;top:0;left:0;width:100%;height:100%;object-fit:cover;" alt="">
      @endif
      <div style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;">
        <div style="width:56px;height:56px;border-radius:50%;background:rgba(255,255,255,.9);display:flex;align-items:center;justify-content:center;font-size:20px;color:#333;">
          <i class="fas fa-play" style="margin-left:3px;"></i>
        </div>
      </div>
      @if($lesson->is_watched)
      <div style="position:absolute;top:12px;right:12px;">
        <span class="pill pill-g"><i class="fas fa-check"></i> تمت المشاهدة</span>
      </div>
      @endif
    </div>
    <div class="card-bd">
      <h3 style="font-size:15px;font-weight:700;margin-bottom:8px;">{{ $lesson->title }}</h3>
      <p style="font-size:12px;color:var(--muted);margin-bottom:12px;">{{ Str::limit($lesson->description, 80) }}</p>
      <div style="display:flex;justify-content:space-between;align-items:center;font-size:12px;color:var(--dim);">
        <span><i class="fas fa-clock"></i> {{ $lesson->duration }} دقيقة</span>
        <span><i class="fas fa-eye"></i> {{ $lesson->views_count ?? 0 }} مشاهدة</span>
      </div>
    </div>
  </div>
  @empty
  <div style="grid-column:1/-1;text-align:center;padding:60px;color:var(--muted);">
    <i class="fas fa-book-open" style="font-size:48px;margin-bottom:16px;opacity:.3;"></i>
    <p>لا توجد دروس متاحة</p>
  </div>
  @endforelse
</div>

<div style="margin-top:24px;">
  {{ $lessons->links('pagination.custom') }}
</div>
@endsection

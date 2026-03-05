@extends('layouts.admin')
@section('title', $lesson->title)
@section('page-title', $lesson->title)

@section('content')
<div class="grid-3">
  <div>
    <div class="card" style="margin-bottom:18px;">
      <div class="card-body" style="padding:0;">
        <div style="position:relative;padding-top:56.25%;background:#000;">
          @if($lesson->video_url)
          <iframe src="https://www.youtube.com/embed/{{ $lesson->video_id }}" 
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
      <div class="card-header">
        <h3 class="card-title"><i class="fas fa-info-circle"></i> تفاصيل الدرس</h3>
      </div>
      <div class="card-body">
        <h2 style="font-size:20px;font-weight:800;margin-bottom:12px;">{{ $lesson->title }}</h2>
        <p style="font-size:14px;color:var(--text-muted);line-height:1.7;margin-bottom:16px;">{{ $lesson->description }}</p>
        
        <div style="display:flex;flex-direction:column;gap:10px;">
          <div style="display:flex;justify-content:space-between;padding:10px;background:var(--surface-3);border-radius:8px;">
            <span style="color:var(--text-muted);">الدفعة</span>
            <strong>{{ $lesson->batch?->name ?? 'غير محدد' }}</strong>
          </div>
          <div style="display:flex;justify-content:space-between;padding:10px;background:var(--surface-3);border-radius:8px;">
            <span style="color:var(--text-muted);">المدة</span>
            <strong>{{ $lesson->duration }} دقيقة</strong>
          </div>
          <div style="display:flex;justify-content:space-between;padding:10px;background:var(--surface-3);border-radius:8px;">
            <span style="color:var(--text-muted);">المشاهدات</span>
            <strong>{{ $lesson->views_count ?? 0 }}</strong>
          </div>
          <div style="display:flex;justify-content:space-between;padding:10px;background:var(--surface-3);border-radius:8px;">
            <span style="color:var(--text-muted);">الحالة</span>
            <span class="badge-pill {{ $lesson->is_published ? 'badge-green' : 'badge-yellow' }}">
              {{ $lesson->is_published ? 'منشور' : 'مسودة' }}
            </span>
          </div>
        </div>

        <div style="margin-top:20px;display:flex;gap:8px;">
          <a href="{{ route('admin.lessons.edit', $lesson) }}" class="btn btn-primary" style="flex:1;">
            <i class="fas fa-edit"></i> تعديل
          </a>
          @if(!$lesson->is_published)
          <form action="{{ route('admin.lessons.publish', $lesson) }}" method="POST" style="flex:1;">
            @csrf
            <button type="submit" class="btn btn-ghost" style="width:100%;">
              <i class="fas fa-check"></i> نشر
            </button>
          </form>
          @endif
        </div>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <h3 class="card-title"><i class="fas fa-chart-bar"></i> إحصائيات المشاهدة</h3>
    </div>
    <div class="card-body">
      <div style="text-align:center;padding:20px;">
        <div style="font-size:48px;font-weight:900;color:var(--accent);margin-bottom:8px;">
          {{ $lesson->views_count ?? 0 }}
        </div>
        <p style="color:var(--text-muted);">إجمالي المشاهدات</p>
      </div>
    </div>
  </div>
</div>
@endsection

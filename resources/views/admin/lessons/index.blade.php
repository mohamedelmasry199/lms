@extends('layouts.admin')
@section('title', 'إدارة الدروس')
@section('page-title', 'الدروس')

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;">
  <h2 style="font-size:24px;font-weight:900;">مكتبة الدروس</h2>
  <a href="{{ route('admin.lessons.create') }}" class="btn btn-primary">
    <i class="fas fa-plus"></i> درس جديد
  </a>
</div>

<div class="card" style="margin-bottom:20px;">
  <div class="card-body">
    <form method="GET" style="display:grid;grid-template-columns:1fr 1fr 1fr auto;gap:12px;align-items:end;">
      <div class="form-group" style="margin:0;">
        <label class="form-label">البحث</label>
        <input type="text" name="search" class="form-input" placeholder="عنوان الدرس..." value="{{ request('search') }}">
      </div>
      <div class="form-group" style="margin:0;">
        <label class="form-label">الدفعة</label>
        <select name="batch" class="form-select">
          <option value="">الكل</option>
          @foreach($batches as $batch)
          <option value="{{ $batch->id }}">{{ $batch->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="form-group" style="margin:0;">
        <label class="form-label">الحالة</label>
        <select name="status" class="form-select">
          <option value="">الكل</option>
          <option value="published">منشور</option>
          <option value="draft">مسودة</option>
        </select>
      </div>
      <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i></button>
    </form>
  </div>
</div>

<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:20px;">
  @forelse($lessons as $lesson)
  <div class="card" style="cursor:pointer;transition:transform .2s;" onclick="window.location='{{ route('admin.lessons.show', $lesson) }}'">
    <div style="position:relative;padding-top:56.25%;background:linear-gradient(135deg,var(--accent),var(--accent-2));overflow:hidden;">
      @if($lesson->video_url)
      <img src="https://img.youtube.com/vi/{{ $lesson->video_id }}/mqdefault.jpg" style="position:absolute;top:0;left:0;width:100%;height:100%;object-fit:cover;" alt="">
      @endif
      <div style="position:absolute;top:12px;right:12px;">
        <span class="badge-pill {{ $lesson->is_published ? 'badge-green' : 'badge-yellow' }}">
          {{ $lesson->is_published ? 'منشور' : 'مسودة' }}
        </span>
      </div>
      <div style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;">
        <div style="width:56px;height:56px;border-radius:50%;background:rgba(255,255,255,.9);display:flex;align-items:center;justify-content:center;font-size:20px;color:#333;">
          <i class="fas fa-play" style="margin-left:3px;"></i>
        </div>
      </div>
    </div>
    <div class="card-body">
      <h3 style="font-size:15px;font-weight:700;margin-bottom:8px;">{{ $lesson->title }}</h3>
      <p style="font-size:12px;color:var(--text-muted);margin-bottom:12px;">{{ Str::limit($lesson->description, 80) }}</p>
      <div style="display:flex;justify-content:space-between;align-items:center;font-size:12px;color:var(--text-dim);">
        <span><i class="fas fa-layer-group"></i> {{ $lesson->batch?->name ?? 'غير محدد' }}</span>
        <span><i class="fas fa-eye"></i> {{ $lesson->views_count ?? 0 }}</span>
      </div>
      <div style="display:flex;gap:6px;margin-top:12px;">
        <a href="{{ route('admin.lessons.edit', $lesson) }}" class="btn btn-ghost btn-sm" onclick="event.stopPropagation()"><i class="fas fa-edit"></i></a>
        @if(!$lesson->is_published)
        <form action="{{ route('admin.lessons.publish', $lesson) }}" method="POST" onclick="event.stopPropagation()">
          @csrf
          <button type="submit" class="btn btn-ghost btn-sm"><i class="fas fa-check"></i> نشر</button>
        </form>
        @endif
      </div>
    </div>
  </div>
  @empty
  <div style="grid-column:1/-1;text-align:center;padding:60px;color:var(--text-muted);">
    <i class="fas fa-book-open" style="font-size:48px;margin-bottom:16px;opacity:.3;"></i>
    <p>لا توجد دروس</p>
  </div>
  @endforelse
</div>

<div style="margin-top:24px;">
  {{ $lessons->links('pagination.custom') }}
</div>
@endsection

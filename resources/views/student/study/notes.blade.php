@extends('layouts.student')
@section('title', 'ملاحظاتي')
@section('page-title', 'ملاحظات الدراسة')

@section('content')
<div style="margin-bottom:24px;display:flex;justify-content:space-between;align-items:center;">
  <div>
    <h2 style="font-size:24px;font-weight:900;margin-bottom:4px;">📝 ملاحظاتي</h2>
    <p style="color:var(--muted);">نظم أفكارك وملاحظاتك الدراسية</p>
  </div>
  <button class="btn btn-prim" onclick="document.getElementById('newNoteModal').classList.add('open')">
    <i class="fas fa-plus"></i> ملاحظة جديدة
  </button>
</div>

<!-- Filter Tabs -->
<div style="display:flex;gap:12px;margin-bottom:24px;flex-wrap:wrap;">
  <button class="btn btn-ghost" onclick="filterNotes('all')" id="filter-all">
    <i class="fas fa-list"></i> الكل ({{ $notes->count() }})
  </button>
  <button class="btn btn-ghost" onclick="filterNotes('favorite')" id="filter-favorite">
    <i class="fas fa-star"></i> المفضلة ({{ $notes->where('is_favorite', true)->count() }})
  </button>
  @foreach($lessons as $lesson)
  <button class="btn btn-ghost" onclick="filterNotes('lesson-{{ $lesson->id }}')" id="filter-lesson-{{ $lesson->id }}">
    <i class="fas fa-book"></i> {{ $lesson->title }}
  </button>
  @endforeach
</div>

<!-- Notes Grid -->
<div class="notes-grid" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:20px;">
  @forelse($notes as $note)
  <div class="note-card" data-filter="all {{ $note->is_favorite ? 'favorite' : '' }} {{ $note->lesson_id ? 'lesson-'.$note->lesson_id : '' }}" style="background:var(--surface2);border-radius:16px;padding:20px;border-left:4px solid {{ $note->color }};position:relative;transition:transform 0.2s;" onmouseover="this.style.transform='translateY(-4px)'" onmouseout="this.style.transform='translateY(0)'">
    <div style="display:flex;justify-content:space-between;align-items:start;margin-bottom:12px;">
      <h3 style="font-size:16px;font-weight:700;flex:1;">{{ $note->title }}</h3>
      <div style="display:flex;gap:8px;">
        <button onclick="toggleFavorite({{ $note->id }})" style="background:none;border:none;cursor:pointer;font-size:18px;">
          {{ $note->is_favorite ? '⭐' : '☆' }}
        </button>
        <button onclick="editNote({{ $note->id }})" class="btn btn-sm btn-ghost">
          <i class="fas fa-edit"></i>
        </button>
        <form action="{{ route('student.study.notes.delete', $note) }}" method="POST" style="display:inline;" onsubmit="return confirm('هل تريد حذف هذه الملاحظة؟')">
          @csrf
          @method('DELETE')
          <button type="submit" class="btn btn-sm btn-danger">
            <i class="fas fa-trash"></i>
          </button>
        </form>
      </div>
    </div>
    
    @if($note->lesson)
    <div style="font-size:12px;color:var(--muted);margin-bottom:12px;">
      <i class="fas fa-book"></i> {{ $note->lesson->title }}
    </div>
    @endif
    
    <div style="font-size:14px;line-height:1.6;color:var(--text);white-space:pre-wrap;">{{ Str::limit($note->content, 200) }}</div>
    
    <div style="font-size:11px;color:var(--muted);margin-top:12px;padding-top:12px;border-top:1px solid rgba(255,255,255,0.05);">
      <i class="fas fa-clock"></i> {{ $note->updated_at->diffForHumans() }}
    </div>
  </div>
  @empty
  <div style="grid-column:1/-1;text-align:center;padding:60px;color:var(--muted);">
    <i class="fas fa-sticky-note" style="font-size:64px;margin-bottom:20px;opacity:0.3;"></i>
    <h3 style="font-size:20px;font-weight:700;margin-bottom:8px;">لا توجد ملاحظات بعد</h3>
    <p>ابدأ بإنشاء ملاحظة جديدة لتنظيم دراستك</p>
  </div>
  @endforelse
</div>

<!-- New Note Modal -->
<div id="newNoteModal" class="overlay">
  <div class="modal">
    <div class="modal-hd">
      <h3 style="font-size:18px;font-weight:700;">ملاحظة جديدة</h3>
      <button onclick="document.getElementById('newNoteModal').classList.remove('open')" style="background:none;border:none;color:var(--muted);font-size:20px;cursor:pointer;">&times;</button>
    </div>
    <form action="{{ route('student.study.notes.store') }}" method="POST">
      @csrf
      <div class="modal-bd">
        <div class="form-grp">
          <label class="form-lbl">العنوان</label>
          <input type="text" name="title" class="form-inp" required placeholder="عنوان الملاحظة">
        </div>
        
        <div class="form-grp">
          <label class="form-lbl">الدرس (اختياري)</label>
          <select name="lesson_id" class="form-inp">
            <option value="">-- بدون درس --</option>
            @foreach($lessons as $lesson)
            <option value="{{ $lesson->id }}">{{ $lesson->title }}</option>
            @endforeach
          </select>
        </div>
        
        <div class="form-grp">
          <label class="form-lbl">اللون</label>
          <div style="display:flex;gap:10px;">
            @foreach(['#6c63ff', '#ff6584', '#43e97b', '#f7b731', '#a29bfe', '#fd79a8'] as $color)
            <label style="cursor:pointer;">
              <input type="radio" name="color" value="{{ $color }}" {{ $loop->first ? 'checked' : '' }} style="display:none;">
              <div style="width:32px;height:32px;border-radius:50%;background:{{ $color }};border:3px solid transparent;transition:border-color 0.2s;" onmouseover="this.style.borderColor='#fff'" onmouseout="if(!this.previousElementSibling.checked) this.style.borderColor='transparent'"></div>
            </label>
            @endforeach
          </div>
        </div>
        
        <div class="form-grp">
          <label class="form-lbl">المحتوى</label>
          <textarea name="content" class="form-inp" rows="8" required placeholder="اكتب ملاحظاتك هنا..." style="resize:vertical;"></textarea>
        </div>
      </div>
      <div class="modal-ft">
        <button type="button" class="btn btn-ghost" onclick="document.getElementById('newNoteModal').classList.remove('open')">إلغاء</button>
        <button type="submit" class="btn btn-prim">
          <i class="fas fa-save"></i> حفظ
        </button>
      </div>
    </form>
  </div>
</div>

<script>
function filterNotes(filter) {
  document.querySelectorAll('[id^="filter-"]').forEach(btn => btn.classList.remove('active'));
  document.getElementById('filter-' + filter)?.classList.add('active');
  
  document.querySelectorAll('.note-card').forEach(card => {
    if (filter === 'all' || card.dataset.filter.includes(filter)) {
      card.style.display = 'block';
    } else {
      card.style.display = 'none';
    }
  });
}

function toggleFavorite(noteId) {
  fetch(`/student/study/notes/${noteId}/favorite`, {
    method: 'POST',
    headers: {
      'X-CSRF-TOKEN': '{{ csrf_token() }}',
      'Content-Type': 'application/json'
    }
  }).then(() => location.reload());
}

// Set active filter on load
document.getElementById('filter-all').classList.add('active');
</script>

<style>
.btn.active {
  background: var(--accent);
  color: #fff;
}
</style>
@endsection

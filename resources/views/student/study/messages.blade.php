@extends('layouts.student')
@section('title', 'رسائل المعلمين')
@section('page-title', 'رسائل المعلمين')

@section('content')
<div style="margin-bottom:24px;display:flex;justify-content:space-between;align-items:center;">
  <div>
    <h2 style="font-size:24px;font-weight:900;margin-bottom:4px;">💬 رسائل المعلمين</h2>
    <p style="color:var(--muted);">تواصل مع معلميك مباشرة</p>
  </div>
  <button class="btn btn-prim" onclick="document.getElementById('newMessageModal').classList.add('open')">
    <i class="fas fa-plus"></i> رسالة جديدة
  </button>
</div>

<div class="g2">
  @forelse($messages as $conv)
  @php
  $teacher = $conv->participants->where('role', 'teacher')->first();
  @endphp
  <a href="{{ route('chat.show', $conv) }}" class="card" style="text-decoration:none;color:inherit;transition:transform 0.2s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
    <div class="card-body">
      <div style="display:flex;gap:16px;align-items:start;">
        <img src="https://ui-avatars.com/api/?name={{ urlencode($teacher->name) }}&background=6c63ff&color=fff&size=56" style="width:56px;height:56px;border-radius:50%;" alt="">
        <div style="flex:1;min-width:0;">
          <div style="display:flex;justify-content:space-between;align-items:start;margin-bottom:8px;">
            <div>
              <strong style="font-size:16px;display:block;margin-bottom:4px;">{{ $teacher->name }}</strong>
              <span style="font-size:12px;color:var(--muted);">
                <i class="fas fa-chalkboard-teacher"></i> معلم
              </span>
            </div>
            @if($conv->unread > 0)
            <span style="background:var(--accent2);color:#fff;font-size:11px;font-weight:700;padding:4px 8px;border-radius:12px;">
              {{ $conv->unread }}
            </span>
            @endif
          </div>
          
          <p style="font-size:14px;color:var(--muted);margin-bottom:8px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
            {{ $conv->latestMessage?->body ?? 'لا توجد رسائل' }}
          </p>
          
          <div style="font-size:12px;color:var(--muted);">
            <i class="fas fa-clock"></i> {{ $conv->latestMessage?->created_at?->diffForHumans() }}
          </div>
        </div>
      </div>
    </div>
  </a>
  @empty
  <div style="grid-column:1/-1;text-align:center;padding:60px;color:var(--muted);">
    <i class="fas fa-comment-slash" style="font-size:64px;margin-bottom:20px;opacity:0.3;"></i>
    <h3 style="font-size:20px;font-weight:700;margin-bottom:8px;">لا توجد محادثات بعد</h3>
    <p>ابدأ محادثة مع أحد معلميك</p>
  </div>
  @endforelse
</div>

<!-- New Message Modal -->
<div id="newMessageModal" class="overlay">
  <div class="modal">
    <div class="modal-hd">
      <h3 style="font-size:18px;font-weight:700;">رسالة جديدة للمعلم</h3>
      <button onclick="document.getElementById('newMessageModal').classList.remove('open')" style="background:none;border:none;color:var(--muted);font-size:20px;cursor:pointer;">&times;</button>
    </div>
    <form action="{{ route('chat.start') }}" method="POST">
      @csrf
      <div class="modal-bd">
        <div class="form-grp">
          <label class="form-lbl">اختر المعلم</label>
          <select name="user_id" class="form-inp" required>
            <option value="">-- اختر المعلم --</option>
            @foreach($teachers as $teacher)
            <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
            @endforeach
          </select>
        </div>
        <p style="font-size:13px;color:var(--muted);padding:12px;background:var(--surface3);border-radius:8px;">
          <i class="fas fa-info-circle"></i> سيتم فتح نافذة المحادثة مباشرة لإرسال رسالتك
        </p>
      </div>
      <div class="modal-ft">
        <button type="button" class="btn btn-ghost" onclick="document.getElementById('newMessageModal').classList.remove('open')">إلغاء</button>
        <button type="submit" class="btn btn-prim">
          <i class="fas fa-comment"></i> بدء المحادثة
        </button>
      </div>
    </form>
  </div>
</div>
@endsection

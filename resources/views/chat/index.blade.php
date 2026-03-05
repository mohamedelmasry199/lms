@extends(auth()->user()->role === 'student' ? 'layouts.student' : (auth()->user()->role === 'parent' ? 'layouts.parent' : 'layouts.admin'))
@section('title', 'المحادثات')
@section('page-title', 'الرسائل والمحادثات')

@section('content')
<div class="card" style="height:calc(100vh - 150px);display:flex;flex-direction:row;overflow:hidden;">
  <!-- Conversations List -->
  <div style="width:350px;border-left:1px solid var(--border);display:flex;flex-direction:column;">
    <div style="padding:20px;border-bottom:1px solid var(--border);">
      <h3 style="font-size:18px;font-weight:800;margin-bottom:12px;">المحادثات</h3>
      <button class="btn btn-primary" style="width:100%;" onclick="document.getElementById('newChatModal').style.display='flex'">
        <i class="fas fa-plus"></i> محادثة جديدة
      </button>
    </div>
    
    <div style="flex:1;overflow-y:auto;">
      @forelse($conversations as $conv)
      @php
      $other = $conv->participants->where('id', '!=', auth()->id())->first();
      @endphp
      <a href="{{ route('chat.show', $conv) }}" style="display:block;padding:16px;border-bottom:1px solid rgba(255,255,255,0.04);text-decoration:none;color:inherit;transition:background 0.2s;" onmouseover="this.style.background='var(--surface-3)'" onmouseout="this.style.background='transparent'">
        <div style="display:flex;gap:12px;align-items:start;">
          <img src="https://ui-avatars.com/api/?name={{ urlencode($other->name) }}&background=6c63ff&color=fff&size=48" style="width:48px;height:48px;border-radius:50%;" alt="">
          <div style="flex:1;min-width:0;">
            <div style="display:flex;justify-content:space-between;align-items:start;margin-bottom:4px;">
              <strong style="font-size:14px;">{{ $other->name }}</strong>
              @if($conv->unread > 0)
              <span style="background:var(--accent-2);color:#fff;font-size:10px;font-weight:700;padding:2px 6px;border-radius:10px;">{{ $conv->unread }}</span>
              @endif
            </div>
            <p style="font-size:12px;color:var(--text-muted);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
              {{ $conv->latestMessage?->body ?? 'لا توجد رسائل' }}
            </p>
            <span style="font-size:11px;color:var(--text-dim);">{{ $conv->latestMessage?->created_at?->diffForHumans() }}</span>
          </div>
        </div>
      </a>
      @empty
      <div style="padding:40px;text-align:center;color:var(--text-muted);">
        <i class="fas fa-comments" style="font-size:48px;margin-bottom:16px;opacity:0.3;"></i>
        <p>لا توجد محادثات بعد</p>
        <p style="font-size:12px;">ابدأ محادثة جديدة الآن</p>
      </div>
      @endforelse
    </div>
  </div>

  <!-- Empty State -->
  <div style="flex:1;display:flex;align-items:center;justify-content:center;flex-direction:column;color:var(--text-muted);">
    <i class="fas fa-comment-dots" style="font-size:64px;margin-bottom:20px;opacity:0.2;"></i>
    <h3 style="font-size:20px;font-weight:700;margin-bottom:8px;">اختر محادثة</h3>
    <p style="font-size:14px;">اختر محادثة من القائمة أو ابدأ محادثة جديدة</p>
  </div>
</div>

<!-- New Chat Modal -->
<div id="newChatModal" class="modal-overlay">
  <div class="modal">
    <div class="modal-header">
      <h3 style="font-size:18px;font-weight:700;">محادثة جديدة</h3>
      <button onclick="document.getElementById('newChatModal').style.display='none'" style="background:none;border:none;color:var(--text-muted);font-size:20px;cursor:pointer;">&times;</button>
    </div>
    <div class="modal-body">
      <form action="{{ route('chat.start') }}" method="POST">
        @csrf
        <div class="form-group">
          <label class="form-label">اختر المستخدم</label>
          <select name="user_id" class="form-select" required>
            <option value="">-- اختر --</option>
            @foreach(\App\Models\User::where('id', '!=', auth()->id())->where('is_active', true)->get() as $user)
            <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->role }})</option>
            @endforeach
          </select>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;">
          <i class="fas fa-comment"></i> بدء المحادثة
        </button>
      </form>
    </div>
  </div>
</div>
@endsection

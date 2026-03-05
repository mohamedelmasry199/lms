@extends(auth()->user()->role === 'student' ? 'layouts.student' : (auth()->user()->role === 'parent' ? 'layouts.parent' : 'layouts.admin'))
@section('title', 'المحادثة')
@section('page-title', 'المحادثة')

@section('content')
@php
$other = $conversation->participants->where('id', '!=', auth()->id())->first();
@endphp

<div class="card" style="height:calc(100vh - 150px);display:flex;flex-direction:column;">
  <!-- Chat Header -->
  <div style="padding:16px 20px;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;">
    <div style="display:flex;gap:12px;align-items:center;">
      <a href="{{ route('chat.index') }}" class="btn btn-ghost btn-sm">
        <i class="fas fa-arrow-right"></i>
      </a>
      <img src="https://ui-avatars.com/api/?name={{ urlencode($other->name) }}&background=6c63ff&color=fff&size=40" style="width:40px;height:40px;border-radius:50%;" alt="">
      <div>
        <strong style="font-size:15px;">{{ $other->name }}</strong>
        <div style="font-size:12px;color:var(--text-muted);">{{ $other->role }}</div>
      </div>
    </div>
  </div>

  <!-- Messages Area -->
  <div id="messagesArea" style="flex:1;overflow-y:auto;padding:20px;display:flex;flex-direction:column;gap:12px;">
    @forelse($messages as $message)
    <div style="display:flex;{{ $message->sender_id === auth()->id() ? 'justify-content:flex-end' : 'justify-content:flex-start' }};">
      <div style="max-width:70%;{{ $message->sender_id === auth()->id() ? 'background:linear-gradient(135deg,#6c63ff,#8b85ff);color:#fff;' : 'background:var(--surface-3);' }}padding:12px 16px;border-radius:16px;{{ $message->sender_id === auth()->id() ? 'border-bottom-left-radius:4px;' : 'border-bottom-right-radius:4px;' }}">
        @if($message->attachment_path)
        <div style="margin-bottom:8px;">
          @if($message->attachment_type === 'image')
          <img src="{{ Storage::url($message->attachment_path) }}" style="max-width:100%;border-radius:8px;" alt="">
          @else
          <a href="{{ Storage::url($message->attachment_path) }}" target="_blank" style="color:inherit;text-decoration:underline;">
            <i class="fas fa-file"></i> ملف مرفق
          </a>
          @endif
        </div>
        @endif
        
        @if($message->body)
        <p style="margin:0;font-size:14px;line-height:1.5;word-wrap:break-word;">{{ $message->body }}</p>
        @endif
        
        <div style="font-size:11px;margin-top:6px;opacity:0.7;">
          {{ $message->created_at->format('H:i') }}
        </div>
      </div>
    </div>
    @empty
    <div style="text-align:center;color:var(--text-muted);padding:40px;">
      <i class="fas fa-comment-slash" style="font-size:48px;margin-bottom:16px;opacity:0.3;"></i>
      <p>لا توجد رسائل بعد</p>
      <p style="font-size:12px;">ابدأ المحادثة بإرسال رسالة</p>
    </div>
    @endforelse
  </div>

  <!-- Message Input -->
  <div style="padding:16px 20px;border-top:1px solid var(--border);">
    <form id="messageForm" action="{{ route('chat.send', $conversation) }}" method="POST" enctype="multipart/form-data" style="display:flex;gap:12px;align-items:end;">
      @csrf
      
      <input type="file" id="attachmentInput" name="attachment" style="display:none;" accept="image/*,application/pdf,.doc,.docx" onchange="showAttachment(this)">
      
      <button type="button" class="btn btn-ghost" style="padding:12px;" onclick="document.getElementById('attachmentInput').click()">
        <i class="fas fa-paperclip"></i>
      </button>
      
      <div style="flex:1;">
        <div id="attachmentPreview" style="display:none;padding:8px;background:var(--surface-3);border-radius:8px;margin-bottom:8px;font-size:12px;">
          <i class="fas fa-file"></i> <span id="attachmentName"></span>
          <button type="button" onclick="clearAttachment()" style="background:none;border:none;color:var(--accent-2);cursor:pointer;margin-right:8px;">
            <i class="fas fa-times"></i>
          </button>
        </div>
        <textarea name="body" id="messageInput" class="form-input" rows="1" placeholder="اكتب رسالتك..." style="resize:none;min-height:44px;max-height:120px;" onkeydown="if(event.key==='Enter' && !event.shiftKey){event.preventDefault();document.getElementById('messageForm').requestSubmit();}"></textarea>
      </div>
      
      <button type="submit" class="btn btn-primary" style="padding:12px 20px;">
        <i class="fas fa-paper-plane"></i>
      </button>
    </form>
  </div>
</div>

<script>
// Auto-scroll to bottom
const messagesArea = document.getElementById('messagesArea');
messagesArea.scrollTop = messagesArea.scrollHeight;

// Auto-resize textarea
const textarea = document.getElementById('messageInput');
textarea.addEventListener('input', function() {
  this.style.height = 'auto';
  this.style.height = Math.min(this.scrollHeight, 120) + 'px';
});

// Show attachment preview
function showAttachment(input) {
  if (input.files && input.files[0]) {
    document.getElementById('attachmentPreview').style.display = 'block';
    document.getElementById('attachmentName').textContent = input.files[0].name;
  }
}

function clearAttachment() {
  document.getElementById('attachmentInput').value = '';
  document.getElementById('attachmentPreview').style.display = 'none';
}

// Auto-refresh messages every 5 seconds
setInterval(() => {
  fetch('{{ route('chat.messages', $conversation) }}')
    .then(r => r.json())
    .then(messages => {
      if (messages.length > 0) {
        location.reload();
      }
    });
}, 5000);
</script>
@endsection

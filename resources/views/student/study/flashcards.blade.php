@extends('layouts.student')
@section('title', 'البطاقات التعليمية')
@section('page-title', 'البطاقات التعليمية')

@section('content')
<div style="margin-bottom:24px;display:flex;justify-content:space-between;align-items:center;">
  <div>
    <h2 style="font-size:24px;font-weight:900;margin-bottom:4px;">🎴 البطاقات التعليمية</h2>
    <p style="color:var(--muted);">راجع وحفظ المعلومات بطريقة تفاعلية</p>
  </div>
  <button class="btn btn-prim" onclick="document.getElementById('newCardModal').classList.add('open')">
    <i class="fas fa-plus"></i> بطاقة جديدة
  </button>
</div>

@if($flashcards->count() > 0)
<!-- Study Mode -->
<div class="card" style="margin-bottom:24px;">
  <div class="card-body" style="text-align:center;padding:40px;">
    <button class="btn btn-prim" style="font-size:18px;padding:16px 32px;" onclick="startStudyMode()">
      <i class="fas fa-play"></i> بدء وضع المراجعة
    </button>
    <p style="font-size:13px;color:var(--muted);margin-top:12px;">
      لديك {{ $flashcards->count() }} بطاقة للمراجعة
    </p>
  </div>
</div>

<!-- Study Mode Container (Hidden) -->
<div id="studyMode" style="display:none;">
  <div class="card" style="margin-bottom:24px;">
    <div class="card-body" style="padding:40px;">
      <div style="text-align:center;margin-bottom:20px;">
        <span id="cardCounter" style="font-size:14px;color:var(--muted);"></span>
      </div>
      
      <div id="flashcardDisplay" style="perspective:1000px;min-height:300px;">
        <div class="flashcard" onclick="this.classList.toggle('flipped')" style="position:relative;width:100%;height:300px;transition:transform 0.6s;transform-style:preserve-3d;cursor:pointer;">
          <div class="flashcard-front" style="position:absolute;width:100%;height:100%;backface-visibility:hidden;background:linear-gradient(135deg,#667eea,#764ba2);border-radius:20px;display:flex;align-items:center;justify-content:center;padding:40px;">
            <div style="text-align:center;color:#fff;">
              <div style="font-size:14px;margin-bottom:12px;opacity:0.8;">السؤال</div>
              <h3 id="cardQuestion" style="font-size:24px;font-weight:700;line-height:1.5;"></h3>
            </div>
          </div>
          <div class="flashcard-back" style="position:absolute;width:100%;height:100%;backface-visibility:hidden;background:linear-gradient(135deg,#43e97b,#38f9d7);border-radius:20px;display:flex;align-items:center;justify-content:center;padding:40px;transform:rotateY(180deg);">
            <div style="text-align:center;color:#fff;">
              <div style="font-size:14px;margin-bottom:12px;opacity:0.8;">الإجابة</div>
              <h3 id="cardAnswer" style="font-size:22px;font-weight:700;line-height:1.5;"></h3>
            </div>
          </div>
        </div>
      </div>
      
      <div style="display:flex;justify-content:center;gap:16px;margin-top:30px;">
        <button class="btn btn-ghost" onclick="prevCard()">
          <i class="fas fa-arrow-right"></i> السابق
        </button>
        <button class="btn btn-green" onclick="markReviewed()">
          <i class="fas fa-check"></i> تمت المراجعة
        </button>
        <button class="btn btn-ghost" onclick="nextCard()">
          التالي <i class="fas fa-arrow-left"></i>
        </button>
      </div>
      
      <div style="text-align:center;margin-top:20px;">
        <button class="btn btn-ghost btn-sm" onclick="exitStudyMode()">
          <i class="fas fa-times"></i> إنهاء المراجعة
        </button>
      </div>
    </div>
  </div>
</div>
@endif

<!-- Cards List -->
<div id="cardsList" class="g2">
  @forelse($flashcards as $card)
  <div class="card">
    <div class="card-body">
      <div style="display:flex;justify-content:space-between;align-items:start;margin-bottom:12px;">
        <div style="flex:1;">
          <strong style="font-size:15px;display:block;margin-bottom:8px;">{{ $card->question }}</strong>
          <p style="font-size:13px;color:var(--muted);">{{ Str::limit($card->answer, 100) }}</p>
        </div>
        <form action="{{ route('student.study.flashcards.delete', $card) }}" method="POST" style="display:inline;" onsubmit="return confirm('هل تريد حذف هذه البطاقة؟')">
          @csrf
          @method('DELETE')
          <button type="submit" class="btn btn-sm btn-danger">
            <i class="fas fa-trash"></i>
          </button>
        </form>
      </div>
      
      @if($card->lesson)
      <div style="font-size:12px;color:var(--muted);margin-bottom:8px;">
        <i class="fas fa-book"></i> {{ $card->lesson->title }}
      </div>
      @endif
      
      <div style="display:flex;justify-content:space-between;align-items:center;font-size:11px;color:var(--muted);padding-top:12px;border-top:1px solid rgba(255,255,255,0.05);">
        <span><i class="fas fa-redo"></i> {{ $card->review_count }} مراجعة</span>
        <span>{{ $card->created_at->diffForHumans() }}</span>
      </div>
    </div>
  </div>
  @empty
  <div style="grid-column:1/-1;text-align:center;padding:60px;color:var(--muted);">
    <i class="fas fa-layer-group" style="font-size:64px;margin-bottom:20px;opacity:0.3;"></i>
    <h3 style="font-size:20px;font-weight:700;margin-bottom:8px;">لا توجد بطاقات بعد</h3>
    <p>أنشئ بطاقات تعليمية لمراجعة المعلومات بسهولة</p>
  </div>
  @endforelse
</div>

<!-- New Card Modal -->
<div id="newCardModal" class="overlay">
  <div class="modal">
    <div class="modal-hd">
      <h3 style="font-size:18px;font-weight:700;">بطاقة تعليمية جديدة</h3>
      <button onclick="document.getElementById('newCardModal').classList.remove('open')" style="background:none;border:none;color:var(--muted);font-size:20px;cursor:pointer;">&times;</button>
    </div>
    <form action="{{ route('student.study.flashcards.store') }}" method="POST">
      @csrf
      <div class="modal-bd">
        <div class="form-grp">
          <label class="form-lbl">السؤال / المصطلح</label>
          <textarea name="question" class="form-inp" rows="3" required placeholder="ما هو...؟" style="resize:vertical;"></textarea>
        </div>
        
        <div class="form-grp">
          <label class="form-lbl">الإجابة / التعريف</label>
          <textarea name="answer" class="form-inp" rows="4" required placeholder="الإجابة..." style="resize:vertical;"></textarea>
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
      </div>
      <div class="modal-ft">
        <button type="button" class="btn btn-ghost" onclick="document.getElementById('newCardModal').classList.remove('open')">إلغاء</button>
        <button type="submit" class="btn btn-prim">
          <i class="fas fa-save"></i> حفظ
        </button>
      </div>
    </form>
  </div>
</div>

<script>
const flashcards = @json($flashcards->values());
let currentIndex = 0;

function startStudyMode() {
  document.getElementById('studyMode').style.display = 'block';
  document.getElementById('cardsList').style.display = 'none';
  showCard(0);
}

function exitStudyMode() {
  document.getElementById('studyMode').style.display = 'none';
  document.getElementById('cardsList').style.display = 'grid';
}

function showCard(index) {
  if (flashcards.length === 0) return;
  
  currentIndex = index;
  const card = flashcards[index];
  
  document.getElementById('cardQuestion').textContent = card.question;
  document.getElementById('cardAnswer').textContent = card.answer;
  document.getElementById('cardCounter').textContent = `${index + 1} / ${flashcards.length}`;
  
  // Reset flip
  document.querySelector('.flashcard').classList.remove('flipped');
}

function nextCard() {
  if (currentIndex < flashcards.length - 1) {
    showCard(currentIndex + 1);
  }
}

function prevCard() {
  if (currentIndex > 0) {
    showCard(currentIndex - 1);
  }
}

function markReviewed() {
  const card = flashcards[currentIndex];
  fetch(`/student/study/flashcards/${card.id}/review`, {
    method: 'POST',
    headers: {
      'X-CSRF-TOKEN': '{{ csrf_token() }}'
    }
  });
  nextCard();
}
</script>

<style>
.flashcard.flipped {
  transform: rotateY(180deg);
}
</style>
@endsection

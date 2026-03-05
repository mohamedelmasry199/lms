@extends('layouts.admin')
@section('title', 'إرسال رسائل جماعية')
@section('page-title', 'إرسال رسائل للدفعات')

@section('content')
<div style="margin-bottom:24px;">
  <a href="{{ route('admin.secretary.index') }}" class="btn btn-ghost">
    <i class="fas fa-arrow-right"></i> رجوع للوحة السكرتارية
  </a>
</div>

<div class="g2">
  <!-- Send Message Form -->
  <div class="card">
    <div class="card-header">
      <h3 class="card-title"><i class="fas fa-paper-plane"></i> إرسال رسالة جديدة</h3>
    </div>
    <div class="card-body">
      <form action="{{ route('admin.secretary.messaging.send') }}" method="POST">
        @csrf
        
        <div class="form-group">
          <label class="form-label">الدفعة المستهدفة</label>
          <select name="batch_id" class="form-select" required id="batchSelect">
            <option value="">-- اختر الدفعة --</option>
            @foreach($batches as $batch)
            <option value="{{ $batch->id }}" data-count="{{ $batch->students_count }}">
              {{ $batch->name }} ({{ $batch->students_count }} طالب)
            </option>
            @endforeach
          </select>
        </div>

        <div class="form-group">
          <label class="form-label">إرسال إلى</label>
          <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:10px;">
            <label style="display:flex;align-items:center;gap:8px;padding:12px;background:var(--surface-3);border-radius:8px;cursor:pointer;">
              <input type="radio" name="send_to" value="students" required style="accent-color:var(--accent);">
              <span style="font-size:13px;font-weight:600;">الطلاب فقط</span>
            </label>
            <label style="display:flex;align-items:center;gap:8px;padding:12px;background:var(--surface-3);border-radius:8px;cursor:pointer;">
              <input type="radio" name="send_to" value="parents" style="accent-color:var(--accent);">
              <span style="font-size:13px;font-weight:600;">أولياء الأمور فقط</span>
            </label>
            <label style="display:flex;align-items:center;gap:8px;padding:12px;background:var(--surface-3);border-radius:8px;cursor:pointer;">
              <input type="radio" name="send_to" value="both" style="accent-color:var(--accent);">
              <span style="font-size:13px;font-weight:600;">الجميع</span>
            </label>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">عنوان الرسالة</label>
          <input type="text" name="title" class="form-input" required placeholder="مثال: تنبيه هام - موعد الامتحان">
        </div>

        <div class="form-group">
          <label class="form-label">نص الرسالة</label>
          <textarea name="message" class="form-textarea" rows="6" required placeholder="اكتب رسالتك هنا..."></textarea>
          <div style="font-size:12px;color:var(--text-muted);margin-top:6px;">
            <i class="fas fa-info-circle"></i> سيتم إرسال الرسالة كإشعار داخل النظام
          </div>
        </div>

        <div style="padding:14px;background:rgba(108,99,255,0.1);border-radius:10px;margin-bottom:18px;">
          <div style="font-size:13px;color:var(--text-muted);">
            <i class="fas fa-users"></i> عدد المستلمين المتوقع: <strong id="recipientCount">0</strong>
          </div>
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%;" onclick="return confirm('هل تريد إرسال هذه الرسالة؟')">
          <i class="fas fa-paper-plane"></i> إرسال الرسالة
        </button>
      </form>
    </div>
  </div>

  <!-- Quick Templates -->
  <div class="card">
    <div class="card-header">
      <h3 class="card-title"><i class="fas fa-file-alt"></i> قوالب سريعة</h3>
    </div>
    <div class="card-body">
      <div style="display:flex;flex-direction:column;gap:12px;">
        <button class="btn btn-ghost" style="text-align:right;justify-content:start;" onclick="useTemplate('تذكير بموعد الحصة', 'نذكركم بموعد حصة [اسم الدرس] يوم [اليوم] الساعة [الوقت]. يرجى الحضور في الموعد المحدد.')">
          <i class="fas fa-clock"></i> تذكير بموعد حصة
        </button>
        
        <button class="btn btn-ghost" style="text-align:right;justify-content:start;" onclick="useTemplate('إعلان عن امتحان', 'نعلمكم بأنه سيتم عقد امتحان في مادة [اسم المادة] يوم [التاريخ]. يرجى الاستعداد الجيد والمراجعة.')">
          <i class="fas fa-file-alt"></i> إعلان عن امتحان
        </button>
        
        <button class="btn btn-ghost" style="text-align:right;justify-content:start;" onclick="useTemplate('تنبيه بانتهاء الاشتراك', 'نود تذكيركم بأن اشتراككم سينتهي قريباً. يرجى التجديد لضمان استمرار الخدمة.')">
          <i class="fas fa-exclamation-triangle"></i> تنبيه بانتهاء اشتراك
        </button>
        
        <button class="btn btn-ghost" style="text-align:right;justify-content:start;" onclick="useTemplate('إعلان عام', 'نود إعلامكم بـ [الموضوع]. للمزيد من المعلومات يرجى التواصل مع الإدارة.')">
          <i class="fas fa-bullhorn"></i> إعلان عام
        </button>
      </div>
    </div>
  </div>
</div>

@if(session('success'))
<div style="position:fixed;top:80px;left:50%;transform:translateX(-50%);background:linear-gradient(135deg,#43e97b,#38f9d7);color:#fff;padding:16px 24px;border-radius:12px;box-shadow:0 8px 25px rgba(67,233,123,0.4);z-index:1000;animation:slideDown 0.3s ease;">
  <i class="fas fa-check-circle"></i> {{ session('success') }}
</div>
<script>
  setTimeout(() => {
    document.querySelector('[style*="position:fixed"]')?.remove();
  }, 3000);
</script>
@endif

<script>
function useTemplate(title, message) {
  document.querySelector('[name="title"]').value = title;
  document.querySelector('[name="message"]').value = message;
}

document.getElementById('batchSelect').addEventListener('change', function() {
  const count = this.options[this.selectedIndex]?.dataset.count || 0;
  const sendTo = document.querySelector('[name="send_to"]:checked')?.value || 'students';
  
  let multiplier = 1;
  if (sendTo === 'both') multiplier = 2;
  
  document.getElementById('recipientCount').textContent = count * multiplier;
});

document.querySelectorAll('[name="send_to"]').forEach(radio => {
  radio.addEventListener('change', function() {
    const select = document.getElementById('batchSelect');
    const count = select.options[select.selectedIndex]?.dataset.count || 0;
    const sendTo = this.value;
    
    let multiplier = 1;
    if (sendTo === 'both') multiplier = 2;
    
    document.getElementById('recipientCount').textContent = count * multiplier;
  });
});
</script>

<style>
@keyframes slideDown {
  from { transform:translateX(-50%) translateY(-20px); opacity:0; }
  to { transform:translateX(-50%) translateY(0); opacity:1; }
}
</style>
@endsection

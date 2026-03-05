@extends('layouts.admin')
@section('title', 'إدخال النتائج')
@section('page-title', 'إدخال نتائج الامتحانات الورقية')

@section('content')
<div style="margin-bottom:24px;">
  <a href="{{ route('admin.secretary.index') }}" class="btn btn-ghost">
    <i class="fas fa-arrow-right"></i> رجوع للوحة السكرتارية
  </a>
</div>

<div class="card">
  <div class="card-header">
    <h3 class="card-title"><i class="fas fa-clipboard-list"></i> إدخال النتائج يدوياً</h3>
  </div>
  <div class="card-body">
    <form action="{{ route('admin.secretary.results.store') }}" method="POST">
      @csrf
      
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">الدفعة *</label>
          <select id="batchSelect" class="form-select" required>
            <option value="">-- اختر الدفعة --</option>
            @foreach($batches as $batch)
            <option value="{{ $batch->id }}">{{ $batch->name }}</option>
            @endforeach
          </select>
        </div>
        
        <div class="form-group">
          <label class="form-label">الطالب *</label>
          <select name="student_id" id="studentSelect" class="form-select" required disabled>
            <option value="">-- اختر الطالب --</option>
          </select>
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">الامتحان *</label>
        <select name="exam_id" class="form-select" required>
          <option value="">-- اختر الامتحان --</option>
          @foreach(\App\Models\Exam::where('is_published', true)->latest()->get() as $exam)
          <option value="{{ $exam->id }}">{{ $exam->title }} ({{ $exam->total_marks }} درجة)</option>
          @endforeach
        </select>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label">الدرجة المحصلة *</label>
          <input type="number" name="score" id="scoreInput" class="form-input" required min="0" step="0.5" placeholder="مثال: 45">
        </div>
        
        <div class="form-group">
          <label class="form-label">الدرجة الكلية *</label>
          <input type="number" name="total_marks" id="totalInput" class="form-input" required min="0" step="0.5" placeholder="مثال: 50">
        </div>
        
        <div class="form-group">
          <label class="form-label">النسبة المئوية</label>
          <input type="text" id="percentageDisplay" class="form-input" readonly placeholder="سيتم الحساب تلقائياً" style="background:#f7fafc;">
        </div>
      </div>

      <div style="padding:16px;background:var(--surface-2);border-radius:8px;margin-bottom:20px;">
        <h4 style="font-size:14px;font-weight:700;margin-bottom:12px;">
          <i class="fas fa-info-circle"></i> ملاحظات هامة:
        </h4>
        <ul style="font-size:13px;color:var(--text-muted);margin:0;padding-right:20px;">
          <li>تأكد من إدخال الدرجات بدقة</li>
          <li>يمكن استخدام الأرقام العشرية (مثال: 45.5)</li>
          <li>سيتم حساب النسبة المئوية تلقائياً</li>
          <li>لا يمكن تعديل النتيجة بعد الحفظ</li>
        </ul>
      </div>

      <div style="display:flex;justify-content:flex-end;gap:10px;">
        <button type="reset" class="btn btn-ghost">
          <i class="fas fa-redo"></i> إعادة تعيين
        </button>
        <button type="submit" class="btn btn-primary btn-lg">
          <i class="fas fa-save"></i> حفظ النتيجة
        </button>
      </div>
    </form>
  </div>
</div>

<!-- Recent Entries -->
<div class="card" style="margin-top:24px;">
  <div class="card-header">
    <h3 class="card-title"><i class="fas fa-history"></i> آخر النتائج المدخلة</h3>
  </div>
  <div class="card-body" style="padding:0;">
    <table class="data-table">
      <thead>
        <tr>
          <th>الطالب</th>
          <th>الامتحان</th>
          <th>الدرجة</th>
          <th>النسبة</th>
          <th>التاريخ</th>
        </tr>
      </thead>
      <tbody>
        @forelse(\App\Models\ExamAttempt::with('student', 'exam')->where('status', 'completed')->latest()->limit(10)->get() as $attempt)
        <tr>
          <td>{{ $attempt->student->name ?? 'غير محدد' }}</td>
          <td>{{ $attempt->exam?->title ?? 'غير محدد' }}</td>
          <td>{{ $attempt->score }} / {{ $attempt->total_marks }}</td>
          <td>
            <strong style="color:{{ $attempt->percentage >= 50 ? '#43e97b' : '#fa709a' }};">
              {{ round($attempt->percentage) }}%
            </strong>
          </td>
          <td>{{ $attempt->created_at->diffForHumans() }}</td>
        </tr>
        @empty
        <tr><td colspan="5" style="text-align:center;padding:30px;">لا توجد نتائج مدخلة</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<script>
// Load students when batch is selected
document.getElementById('batchSelect').addEventListener('change', function() {
  const batchId = this.value;
  const studentSelect = document.getElementById('studentSelect');
  
  if (!batchId) {
    studentSelect.disabled = true;
    studentSelect.innerHTML = '<option value="">-- اختر الطالب --</option>';
    return;
  }
  
  fetch(`{{ route('admin.secretary.students') }}?batch_id=${batchId}`)
    .then(res => res.json())
    .then(students => {
      studentSelect.disabled = false;
      studentSelect.innerHTML = '<option value="">-- اختر الطالب --</option>';
      students.forEach(student => {
        studentSelect.innerHTML += `<option value="${student.id}">${student.name} - ${student.email}</option>`;
      });
    });
});

// Calculate percentage
function calculatePercentage() {
  const score = parseFloat(document.getElementById('scoreInput').value) || 0;
  const total = parseFloat(document.getElementById('totalInput').value) || 0;
  
  if (total > 0) {
    const percentage = ((score / total) * 100).toFixed(2);
    document.getElementById('percentageDisplay').value = percentage + '%';
  } else {
    document.getElementById('percentageDisplay').value = '';
  }
}

document.getElementById('scoreInput').addEventListener('input', calculatePercentage);
document.getElementById('totalInput').addEventListener('input', calculatePercentage);
</script>
@endsection

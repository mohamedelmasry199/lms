@extends('layouts.admin')
@section('title', 'إضافة سؤال')
@section('page-title', 'سؤال جديد')

@section('content')
<div style="max-width:900px;margin:0 auto;">
  <div class="card">
    <div class="card-header">
      <h3 class="card-title"><i class="fas fa-question-circle"></i> إضافة سؤال لـ: {{ $exam->title }}</h3>
    </div>
    <div class="card-body">
      <form action="{{ route('admin.exams.questions.store', $exam) }}" method="POST">
        @csrf
        <div class="form-group">
          <label class="form-label">نص السؤال *</label>
          <textarea name="body" class="form-textarea" rows="3" required>{{ old('body') }}</textarea>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label class="form-label">نوع السؤال *</label>
            <select name="type" class="form-select" required id="questionType">
              <option value="mcq">اختيار متعدد</option>
              <option value="true_false">صح/خطأ</option>
              <option value="essay">مقالي</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">الدرجة *</label>
            <input type="number" name="marks" class="form-input" required value="{{ old('marks', 1) }}" min="1">
          </div>
        </div>

        <div id="optionsSection">
          <div class="form-group">
            <label class="form-label">الخيارات</label>
            <div id="optionsList">
              <div class="option-item" style="display:flex;gap:8px;margin-bottom:8px;">
                <input type="text" name="options[0][body]" class="form-input" placeholder="الخيار 1" required>
                <label style="display:flex;align-items:center;gap:6px;white-space:nowrap;">
                  <input type="radio" name="correct_option" value="0" required>
                  <span style="font-size:12px;">صحيح</span>
                </label>
              </div>
              <div class="option-item" style="display:flex;gap:8px;margin-bottom:8px;">
                <input type="text" name="options[1][body]" class="form-input" placeholder="الخيار 2" required>
                <label style="display:flex;align-items:center;gap:6px;white-space:nowrap;">
                  <input type="radio" name="correct_option" value="1">
                  <span style="font-size:12px;">صحيح</span>
                </label>
              </div>
            </div>
            <button type="button" class="btn btn-ghost btn-sm" onclick="addOption()" style="margin-top:8px;">
              <i class="fas fa-plus"></i> إضافة خيار
            </button>
          </div>
        </div>

        <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:24px;">
          <a href="{{ route('admin.exams.questions.index', $exam) }}" class="btn btn-ghost">إلغاء</a>
          <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ</button>
        </div>
      </form>
    </div>
  </div>
</div>

@push('scripts')
<script>
let optionCount = 2;

function addOption() {
  const optionsList = document.getElementById('optionsList');
  const newOption = document.createElement('div');
  newOption.className = 'option-item';
  newOption.style.cssText = 'display:flex;gap:8px;margin-bottom:8px;';
  newOption.innerHTML = `
    <input type="text" name="options[${optionCount}][body]" class="form-input" placeholder="الخيار ${optionCount + 1}" required>
    <label style="display:flex;align-items:center;gap:6px;white-space:nowrap;">
      <input type="radio" name="correct_option" value="${optionCount}">
      <span style="font-size:12px;">صحيح</span>
    </label>
    <button type="button" class="btn btn-ghost btn-sm" onclick="this.parentElement.remove()">
      <i class="fas fa-times"></i>
    </button>
  `;
  optionsList.appendChild(newOption);
  optionCount++;
}

document.getElementById('questionType').addEventListener('change', function() {
  const optionsSection = document.getElementById('optionsSection');
  if (this.value === 'essay') {
    optionsSection.style.display = 'none';
    document.querySelectorAll('#optionsList input').forEach(input => input.required = false);
  } else {
    optionsSection.style.display = 'block';
    document.querySelectorAll('#optionsList input[type="text"]').forEach(input => input.required = true);
  }
});
</script>
@endpush
@endsection

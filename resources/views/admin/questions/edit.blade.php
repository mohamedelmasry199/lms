@extends('layouts.admin')
@section('title', 'تعديل سؤال')
@section('page-title', 'تعديل السؤال')

@section('content')
<div style="max-width:900px;margin:0 auto;">
  <div class="card">
    <div class="card-header">
      <h3 class="card-title"><i class="fas fa-edit"></i> تعديل السؤال</h3>
    </div>
    <div class="card-body">
      <form action="{{ route('admin.questions.update', $question) }}" method="POST">
        @csrf @method('PUT')
        <div class="form-group">
          <label class="form-label">نص السؤال *</label>
          <textarea name="body" class="form-textarea" rows="3" required>{{ old('body', $question->question_text) }}</textarea>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label class="form-label">الدرجة *</label>
            <input type="number" name="marks" class="form-input" required value="{{ old('marks', $question->marks) }}" min="1">
          </div>
          <div class="form-group">
            <label class="form-label">الترتيب</label>
            <input type="number" name="order" class="form-input" value="{{ old('order', $question->order) }}">
          </div>
        </div>

        @if($question->type === 'mcq')
        <div class="form-group">
          <label class="form-label">الخيارات</label>
          @foreach($question->options as $index => $option)
          <div style="display:flex;gap:8px;margin-bottom:8px;">
            <input type="text" value="{{ $option->option_text }}" class="form-input" disabled>
            <span class="badge-pill {{ $option->is_correct ? 'badge-green' : 'badge-blue' }}">
              {{ $option->is_correct ? 'صحيح' : 'خطأ' }}
            </span>
          </div>
          @endforeach
          <small style="color:var(--text-muted);font-size:11px;">لتعديل الخيارات، يرجى حذف السؤال وإنشاء سؤال جديد</small>
        </div>
        @endif

        <div style="display:flex;gap:10px;justify-content:space-between;margin-top:24px;">
          <form action="{{ route('admin.questions.destroy', $question) }}" method="POST" onsubmit="return confirm('هل أنت متأكد؟')">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger"><i class="fas fa-trash"></i> حذف</button>
          </form>
          <div style="display:flex;gap:10px;">
            <a href="{{ route('admin.exams.questions.index', $question->exam) }}" class="btn btn-ghost">إلغاء</a>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ التعديلات</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

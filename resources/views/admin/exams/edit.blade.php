@extends('layouts.admin')
@section('title', 'تعديل امتحان')
@section('page-title', 'تعديل: ' . $exam->title)

@section('content')
<div style="max-width:900px;margin:0 auto;">
  <form action="{{ route('admin.exams.update', $exam) }}" method="POST">
    @csrf @method('PUT')
    <div class="card">
      <div class="card-header">
        <h3 class="card-title"><i class="fas fa-edit"></i> تعديل الامتحان</h3>
      </div>
      <div class="card-body">
        <div class="form-group">
          <label class="form-label">عنوان الامتحان *</label>
          <input type="text" name="title" class="form-input" required value="{{ old('title', $exam->title) }}">
        </div>

        <div class="form-group">
          <label class="form-label">الوصف</label>
          <textarea name="description" class="form-textarea">{{ old('description', $exam->description) }}</textarea>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label class="form-label">الدفعة</label>
            <select name="batch_id" class="form-select">
              <option value="">الكل</option>
              @foreach($batches as $batch)
              <option value="{{ $batch->id }}" {{ $exam->batch_id == $batch->id ? 'selected' : '' }}>{{ $batch->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">النوع *</label>
            <select name="type" class="form-select" required>
              <option value="weekly" {{ $exam->type === 'weekly' ? 'selected' : '' }}>أسبوعي</option>
              <option value="monthly" {{ $exam->type === 'monthly' ? 'selected' : '' }}>شهري</option>
              <option value="placement" {{ $exam->type === 'placement' ? 'selected' : '' }}>تحديد مستوى</option>
              <option value="practice" {{ $exam->type === 'practice' ? 'selected' : '' }}>تدريبي</option>
            </select>
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label class="form-label">المدة (بالدقائق) *</label>
            <input type="number" name="duration_minutes" class="form-input" required value="{{ old('duration_minutes', $exam->duration_minutes) }}">
          </div>
          <div class="form-group">
            <label class="form-label">إجمالي الدرجات *</label>
            <input type="number" name="total_marks" class="form-input" required value="{{ old('total_marks', $exam->total_marks) }}">
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label class="form-label">درجة النجاح *</label>
            <input type="number" name="pass_marks" class="form-input" required value="{{ old('pass_marks', $exam->pass_marks) }}">
          </div>
          <div class="form-group">
            <label class="form-label">تاريخ البدء</label>
            <input type="datetime-local" name="starts_at" class="form-input" value="{{ old('starts_at', $exam->starts_at?->format('Y-m-d\TH:i')) }}">
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">تاريخ الانتهاء</label>
          <input type="datetime-local" name="ends_at" class="form-input" value="{{ old('ends_at', $exam->ends_at?->format('Y-m-d\TH:i')) }}">
        </div>
      </div>
    </div>

    <div style="display:flex;gap:10px;justify-content:space-between;margin-top:20px;">
      <form action="{{ route('admin.exams.destroy', $exam) }}" method="POST" onsubmit="return confirm('هل أنت متأكد؟')">
        @csrf @method('DELETE')
        <button type="submit" class="btn btn-danger"><i class="fas fa-trash"></i> حذف</button>
      </form>
      <div style="display:flex;gap:10px;">
        <a href="{{ route('admin.exams.index') }}" class="btn btn-ghost">إلغاء</a>
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ التعديلات</button>
      </div>
    </div>
  </form>
</div>
@endsection

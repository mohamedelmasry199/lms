@extends('layouts.admin')
@section('title', 'إضافة امتحان')
@section('page-title', 'امتحان جديد')

@section('content')
<div style="max-width:900px;margin:0 auto;">
  <form action="{{ route('admin.exams.store') }}" method="POST">
    @csrf
    <div class="card">
      <div class="card-header">
        <h3 class="card-title"><i class="fas fa-file-alt"></i> بيانات الامتحان</h3>
      </div>
      <div class="card-body">
        <div class="form-group">
          <label class="form-label">عنوان الامتحان *</label>
          <input type="text" name="title" class="form-input" required value="{{ old('title') }}">
        </div>

        <div class="form-group">
          <label class="form-label">الوصف</label>
          <textarea name="description" class="form-textarea">{{ old('description') }}</textarea>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label class="form-label">الدفعة</label>
            <select name="batch_id" class="form-select">
              <option value="">الكل</option>
              @foreach($batches as $batch)
              <option value="{{ $batch->id }}">{{ $batch->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">النوع *</label>
            <select name="type" class="form-select" required>
              <option value="weekly">أسبوعي</option>
              <option value="monthly">شهري</option>
              <option value="placement">تحديد مستوى</option>
              <option value="practice">تدريبي</option>
            </select>
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label class="form-label">المدة (بالدقائق) *</label>
            <input type="number" name="duration_minutes" class="form-input" required value="{{ old('duration_minutes', 60) }}">
          </div>
          <div class="form-group">
            <label class="form-label">إجمالي الدرجات *</label>
            <input type="number" name="total_marks" class="form-input" required value="{{ old('total_marks', 100) }}">
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label class="form-label">درجة النجاح *</label>
            <input type="number" name="pass_marks" class="form-input" required value="{{ old('pass_marks', 50) }}">
          </div>
          <div class="form-group">
            <label class="form-label">تاريخ البدء</label>
            <input type="datetime-local" name="starts_at" class="form-input" value="{{ old('starts_at') }}">
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">تاريخ الانتهاء</label>
          <input type="datetime-local" name="ends_at" class="form-input" value="{{ old('ends_at') }}">
        </div>
      </div>
    </div>

    <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:20px;">
      <a href="{{ route('admin.exams.index') }}" class="btn btn-ghost">إلغاء</a>
      <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ</button>
    </div>
  </form>
</div>
@endsection

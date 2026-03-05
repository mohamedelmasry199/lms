@extends('layouts.admin')
@section('title', 'إضافة واجب')
@section('page-title', 'واجب جديد')

@section('content')
<div style="max-width:800px;margin:0 auto;">
  <div class="card">
    <div class="card-header">
      <h3 class="card-title"><i class="fas fa-tasks"></i> بيانات الواجب</h3>
    </div>
    <div class="card-body">
      <form action="{{ route('admin.homeworks.store') }}" method="POST">
        @csrf
        <div class="form-group">
          <label class="form-label">عنوان الواجب *</label>
          <input type="text" name="title" class="form-input" required value="{{ old('title') }}">
        </div>

        <div class="form-group">
          <label class="form-label">الوصف *</label>
          <textarea name="description" class="form-textarea" rows="4" required>{{ old('description') }}</textarea>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label class="form-label">الدفعة *</label>
            <select name="batch_id" class="form-select" required>
              <option value="">اختر الدفعة</option>
              @foreach($batches as $batch)
              <option value="{{ $batch->id }}">{{ $batch->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">تاريخ التسليم *</label>
            <input type="datetime-local" name="due_date" class="form-input" required value="{{ old('due_date') }}">
          </div>
        </div>

        <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:24px;">
          <a href="{{ route('admin.homeworks.index') }}" class="btn btn-ghost">إلغاء</a>
          <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

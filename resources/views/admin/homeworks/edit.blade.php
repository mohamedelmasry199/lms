@extends('layouts.admin')
@section('title', 'تعديل واجب')
@section('page-title', 'تعديل: ' . $homework->title)

@section('content')
<div style="max-width:800px;margin:0 auto;">
  <div class="card">
    <div class="card-header">
      <h3 class="card-title"><i class="fas fa-edit"></i> تعديل الواجب</h3>
    </div>
    <div class="card-body">
      <form action="{{ route('admin.homeworks.update', $homework) }}" method="POST">
        @csrf @method('PUT')
        <div class="form-group">
          <label class="form-label">عنوان الواجب *</label>
          <input type="text" name="title" class="form-input" required value="{{ old('title', $homework->title) }}">
        </div>

        <div class="form-group">
          <label class="form-label">الوصف *</label>
          <textarea name="description" class="form-textarea" rows="4" required>{{ old('description', $homework->description) }}</textarea>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label class="form-label">الدفعة *</label>
            <select name="batch_id" class="form-select" required>
              @foreach($batches as $batch)
              <option value="{{ $batch->id }}" {{ $homework->batch_id == $batch->id ? 'selected' : '' }}>{{ $batch->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">تاريخ التسليم *</label>
            <input type="datetime-local" name="due_date" class="form-input" required value="{{ old('due_date', $homework->due_date->format('Y-m-d\TH:i')) }}">
          </div>
        </div>

        <div style="display:flex;gap:10px;justify-content:space-between;margin-top:24px;">
          <form action="{{ route('admin.homeworks.destroy', $homework) }}" method="POST" onsubmit="return confirm('هل أنت متأكد؟')">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger"><i class="fas fa-trash"></i> حذف</button>
          </form>
          <div style="display:flex;gap:10px;">
            <a href="{{ route('admin.homeworks.index') }}" class="btn btn-ghost">إلغاء</a>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ التعديلات</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

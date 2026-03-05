@extends('layouts.admin')
@section('title', 'تعديل دفعة')
@section('page-title', 'تعديل: ' . $batch->name)

@section('content')
<div style="max-width:800px;margin:0 auto;">
  <div class="card">
    <div class="card-header">
      <h3 class="card-title"><i class="fas fa-edit"></i> تعديل بيانات الدفعة</h3>
    </div>
    <div class="card-body">
      <form action="{{ route('admin.batches.update', $batch) }}" method="POST">
        @csrf @method('PUT')
        <div class="form-group">
          <label class="form-label">اسم الدفعة *</label>
          <input type="text" name="name" class="form-input" required value="{{ old('name', $batch->name) }}">
        </div>

        <div class="form-group">
          <label class="form-label">السنة الدراسية</label>
          <input type="text" name="year" class="form-input" value="{{ old('year', $batch->year) }}">
        </div>

        <div class="form-group">
          <label class="form-label">الوصف</label>
          <textarea name="description" class="form-textarea" rows="4">{{ old('description', $batch->description) }}</textarea>
        </div>

        <div style="display:flex;gap:10px;justify-content:space-between;margin-top:24px;">
          <form action="{{ route('admin.batches.destroy', $batch) }}" method="POST" onsubmit="return confirm('هل أنت متأكد؟')">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger"><i class="fas fa-trash"></i> حذف</button>
          </form>
          <div style="display:flex;gap:10px;">
            <a href="{{ route('admin.batches.index') }}" class="btn btn-ghost">إلغاء</a>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ التعديلات</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

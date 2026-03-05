@extends('layouts.admin')
@section('title', 'إضافة دفعة')
@section('page-title', 'إضافة دفعة جديدة')

@section('content')
<div style="max-width:800px;margin:0 auto;">
  <div class="card">
    <div class="card-header">
      <h3 class="card-title"><i class="fas fa-layer-group"></i> بيانات الدفعة</h3>
    </div>
    <div class="card-body">
      <form action="{{ route('admin.batches.store') }}" method="POST">
        @csrf
        <div class="form-group">
          <label class="form-label">اسم الدفعة *</label>
          <input type="text" name="name" class="form-input" required value="{{ old('name') }}" placeholder="مثال: الصف الثالث الثانوي 2024">
        </div>

        <div class="form-group">
          <label class="form-label">السنة الدراسية</label>
          <input type="text" name="year" class="form-input" value="{{ old('year', date('Y')) }}" placeholder="2024">
        </div>

        <div class="form-group">
          <label class="form-label">الوصف</label>
          <textarea name="description" class="form-textarea" rows="4">{{ old('description') }}</textarea>
        </div>

        <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:24px;">
          <a href="{{ route('admin.batches.index') }}" class="btn btn-ghost">إلغاء</a>
          <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

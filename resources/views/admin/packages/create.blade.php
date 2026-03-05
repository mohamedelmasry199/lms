@extends('layouts.admin')
@section('title', 'إضافة باقة')
@section('page-title', 'باقة جديدة')

@section('content')
<div style="max-width:800px;margin:0 auto;">
  <div class="card">
    <div class="card-header">
      <h3 class="card-title"><i class="fas fa-gem"></i> بيانات الباقة</h3>
    </div>
    <div class="card-body">
      <form action="{{ route('admin.packages.store') }}" method="POST">
        @csrf
        <div class="form-group">
          <label class="form-label">اسم الباقة *</label>
          <input type="text" name="name" class="form-input" required value="{{ old('name') }}">
        </div>

        <div class="form-group">
          <label class="form-label">الوصف</label>
          <textarea name="description" class="form-textarea" rows="3">{{ old('description') }}</textarea>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label class="form-label">السعر (جنيه) *</label>
            <input type="number" name="price" class="form-input" required value="{{ old('price') }}" step="0.01">
          </div>
          <div class="form-group">
            <label class="form-label">المدة (أيام) *</label>
            <input type="number" name="duration_days" class="form-input" required value="{{ old('duration_days', 30) }}">
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">المميزات (كل ميزة في سطر)</label>
          <textarea name="features" class="form-textarea" rows="5" placeholder="وصول كامل للدروس&#10;امتحانات غير محدودة&#10;دعم فني">{{ old('features') }}</textarea>
        </div>

        <div class="form-group">
          <label style="display:flex;align-items:center;gap:10px;cursor:pointer;">
            <input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }}>
            <span class="form-label" style="margin:0;">باقة مميزة (الأكثر شعبية)</span>
          </label>
        </div>

        <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:24px;">
          <a href="{{ route('admin.packages.index') }}" class="btn btn-ghost">إلغاء</a>
          <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

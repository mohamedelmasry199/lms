@extends('layouts.admin')
@section('title', 'تعديل باقة')
@section('page-title', 'تعديل: ' . $package->name)

@section('content')
<div style="max-width:800px;margin:0 auto;">
  <div class="card">
    <div class="card-header">
      <h3 class="card-title"><i class="fas fa-edit"></i> تعديل الباقة</h3>
    </div>
    <div class="card-body">
      <form action="{{ route('admin.packages.update', $package) }}" method="POST">
        @csrf @method('PUT')
        <div class="form-group">
          <label class="form-label">اسم الباقة *</label>
          <input type="text" name="name" class="form-input" required value="{{ old('name', $package->name) }}">
        </div>

        <div class="form-group">
          <label class="form-label">الوصف</label>
          <textarea name="description" class="form-textarea" rows="3">{{ old('description', $package->description) }}</textarea>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label class="form-label">السعر (جنيه) *</label>
            <input type="number" name="price" class="form-input" required value="{{ old('price', $package->price) }}" step="0.01">
          </div>
          <div class="form-group">
            <label class="form-label">المدة (أيام) *</label>
            <input type="number" name="duration_days" class="form-input" required value="{{ old('duration_days', $package->duration_days) }}">
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">المميزات (كل ميزة في سطر)</label>
          <textarea name="features" class="form-textarea" rows="5">{{ old('features', $package->features) }}</textarea>
        </div>

        <div class="form-group">
          <label style="display:flex;align-items:center;gap:10px;cursor:pointer;">
            <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $package->is_featured) ? 'checked' : '' }}>
            <span class="form-label" style="margin:0;">باقة مميزة (الأكثر شعبية)</span>
          </label>
        </div>

        <div style="display:flex;gap:10px;justify-content:space-between;margin-top:24px;">
          <form action="{{ route('admin.packages.destroy', $package) }}" method="POST" onsubmit="return confirm('هل أنت متأكد؟')">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger"><i class="fas fa-trash"></i> حذف</button>
          </form>
          <div style="display:flex;gap:10px;">
            <a href="{{ route('admin.packages.index') }}" class="btn btn-ghost">إلغاء</a>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ التعديلات</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

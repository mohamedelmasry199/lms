@extends('layouts.admin')
@section('title', 'تعديل ملف')
@section('page-title', 'تعديل: ' . $material->title)

@section('content')
<div style="max-width:800px;margin:0 auto;">
  <div class="card">
    <div class="card-header">
      <h3 class="card-title"><i class="fas fa-edit"></i> تعديل الملف</h3>
    </div>
    <div class="card-body">
      <form action="{{ route('admin.materials.update', $material) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="form-group">
          <label class="form-label">عنوان الملف *</label>
          <input type="text" name="title" class="form-input" required value="{{ old('title', $material->title) }}">
        </div>

        <div class="form-group">
          <label class="form-label">الوصف</label>
          <textarea name="description" class="form-textarea" rows="3" placeholder="وصف مختصر عن محتوى الملف">{{ old('description', $material->description) }}</textarea>
        </div>

        <div class="form-group">
          <label class="form-label">الدرس</label>
          <select name="lesson_id" class="form-select">
            <option value="">اختر الدرس</option>
            @foreach($lessons as $lesson)
            <option value="{{ $lesson->id }}" {{ $material->lesson_id == $lesson->id ? 'selected' : '' }}>{{ $lesson->title }}</option>
            @endforeach
          </select>
        </div>

        <div class="form-group">
          <label style="display:flex;align-items:center;gap:10px;cursor:pointer;">
            <input type="checkbox" name="is_public" value="1" {{ $material->is_public ? 'checked' : '' }}>
            <span class="form-label" style="margin:0;">متاح لجميع الطلاب</span>
          </label>
        </div>

        <div style="padding:12px;background:var(--surface-3);border-radius:8px;margin-bottom:16px;">
          <div style="font-size:12px;color:var(--text-muted);margin-bottom:4px;">الملف الحالي:</div>
          <div style="font-size:14px;font-weight:600;margin-bottom:8px;">{{ basename($material->file_path) }}</div>
          <a href="{{ $material->file_url }}" target="_blank" class="btn btn-sm btn-ghost">
            <i class="fas fa-eye me-1"></i>عرض الملف
          </a>
        </div>

        <div class="form-group">
          <label class="form-label">تحديث الملف (اختياري)</label>
          <input type="file" name="file" class="form-input" accept=".pdf">
          <small style="color:var(--text-muted);font-size:11px;">اترك فارغاً للاحتفاظ بالملف الحالي. الحد الأقصى: 10 ميجابايت</small>
        </div>

        <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:24px;">
          <a href="{{ route('admin.materials.index') }}" class="btn btn-ghost">إلغاء</a>
          <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ التعديلات</button>
        </div>
      </form>

      <form action="{{ route('admin.materials.destroy', $material) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من الحذف؟')" style="margin-top:20px;padding-top:20px;border-top:1px solid var(--border);">
        @csrf @method('DELETE')
        <button type="submit" class="btn btn-danger"><i class="fas fa-trash"></i> حذف الملف نهائياً</button>
      </form>
    </div>
  </div>
</div>
@endsection

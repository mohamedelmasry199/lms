@extends('layouts.admin')
@section('title', 'رفع ملف')
@section('page-title', 'رفع ملف جديد')

@section('content')
<div style="max-width:800px;margin:0 auto;">
  <div class="card">
    <div class="card-header">
      <h3 class="card-title"><i class="fas fa-file-pdf"></i> رفع ملف PDF</h3>
    </div>
    <div class="card-body">
      <form action="{{ route('admin.materials.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
          <label class="form-label">عنوان الملف *</label>
          <input type="text" name="title" class="form-input" required value="{{ old('title') }}">
        </div>

        <div class="form-group">
          <label class="form-label">الوصف</label>
          <textarea name="description" class="form-textarea" rows="3" placeholder="وصف مختصر عن محتوى الملف">{{ old('description') }}</textarea>
        </div>

        <div class="form-group">
          <label class="form-label">الدرس</label>
          <select name="lesson_id" class="form-select">
            <option value="">اختر الدرس (اختياري)</option>
            @foreach($lessons as $lesson)
            <option value="{{ $lesson->id }}">{{ $lesson->title }}</option>
            @endforeach
          </select>
        </div>

        <div class="form-group">
          <label class="form-label">الملف (PDF) *</label>
          <input type="file" name="file" class="form-input" required accept=".pdf">
          <small style="color:var(--text-muted);font-size:11px;margin-top:4px;display:block;">الحد الأقصى: 10 ميجابايت</small>
        </div>

        <div class="form-group">
          <label style="display:flex;align-items:center;gap:10px;cursor:pointer;">
            <input type="checkbox" name="is_public" value="1" checked>
            <span class="form-label" style="margin:0;">متاح لجميع الطلاب</span>
          </label>
        </div>

        <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:24px;">
          <a href="{{ route('admin.materials.index') }}" class="btn btn-ghost">إلغاء</a>
          <button type="submit" class="btn btn-primary"><i class="fas fa-upload"></i> رفع</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

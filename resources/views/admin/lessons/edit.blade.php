@extends('layouts.admin')
@section('title', 'تعديل درس')
@section('page-title', 'تعديل: ' . $lesson->title)

@section('content')
<div style="max-width:900px;margin:0 auto;">
  <form action="{{ route('admin.lessons.update', $lesson) }}" method="POST">
    @csrf @method('PUT')
    <div class="card">
      <div class="card-header">
        <h3 class="card-title"><i class="fas fa-edit"></i> تعديل الدرس</h3>
      </div>
      <div class="card-body">
        <div class="form-group">
          <label class="form-label">عنوان الدرس *</label>
          <input type="text" name="title" class="form-input" required value="{{ old('title', $lesson->title) }}">
        </div>

        <div class="form-group">
          <label class="form-label">الوصف</label>
          <textarea name="description" class="form-textarea">{{ old('description', $lesson->description) }}</textarea>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label class="form-label">الدفعة *</label>
            <select name="batch_id" class="form-select" required>
              @foreach($batches as $batch)
              <option value="{{ $batch->id }}" {{ $lesson->batch_id == $batch->id ? 'selected' : '' }}>{{ $batch->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">الترتيب</label>
            <input type="number" name="order" class="form-input" value="{{ old('order', $lesson->order) }}">
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">رابط الفيديو (YouTube) *</label>
          <input type="url" name="video_url" class="form-input" required value="{{ old('video_url', $lesson->video_url) }}">
        </div>

        <div class="form-group">
          <label class="form-label">المدة (بالدقائق)</label>
          <input type="number" name="duration" class="form-input" value="{{ old('duration', $lesson->duration) }}">
        </div>
      </div>
    </div>

    <div style="display:flex;gap:10px;justify-content:space-between;margin-top:20px;">
      <form action="{{ route('admin.lessons.destroy', $lesson) }}" method="POST" onsubmit="return confirm('هل أنت متأكد؟')">
        @csrf @method('DELETE')
        <button type="submit" class="btn btn-danger"><i class="fas fa-trash"></i> حذف</button>
      </form>
      <div style="display:flex;gap:10px;">
        <a href="{{ route('admin.lessons.index') }}" class="btn btn-ghost">إلغاء</a>
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ التعديلات</button>
      </div>
    </div>
  </form>
</div>
@endsection

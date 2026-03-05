@extends('layouts.admin')
@section('title', 'إضافة درس')
@section('page-title', 'درس جديد')

@section('content')
<div style="max-width:900px;margin:0 auto;">
  <form action="{{ route('admin.lessons.store') }}" method="POST">
    @csrf
    <div class="card">
      <div class="card-header">
        <h3 class="card-title"><i class="fas fa-book-open"></i> بيانات الدرس</h3>
      </div>
      <div class="card-body">
        <div class="form-group">
          <label class="form-label">عنوان الدرس *</label>
          <input type="text" name="title" class="form-input" required value="{{ old('title') }}">
        </div>

        <div class="form-group">
          <label class="form-label">الوصف</label>
          <textarea name="description" class="form-textarea">{{ old('description') }}</textarea>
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
            <label class="form-label">الترتيب</label>
            <input type="number" name="order" class="form-input" value="{{ old('order', 0) }}">
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">رابط الفيديو (YouTube) *</label>
          <input type="url" name="video_url" class="form-input" placeholder="https://www.youtube.com/watch?v=..." required value="{{ old('video_url') }}">
        </div>

        <div class="form-group">
          <label class="form-label">المدة (بالدقائق)</label>
          <input type="number" name="duration" class="form-input" value="{{ old('duration') }}">
        </div>
      </div>
    </div>

    <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:20px;">
      <a href="{{ route('admin.lessons.index') }}" class="btn btn-ghost">إلغاء</a>
      <button type="submit" name="action" value="draft" class="btn btn-ghost">حفظ كمسودة</button>
      <button type="submit" name="action" value="publish" class="btn btn-primary"><i class="fas fa-check"></i> نشر</button>
    </div>
  </form>
</div>
@endsection

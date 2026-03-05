@extends('layouts.admin')
@section('title', 'تعديل طالب')
@section('page-title', 'تعديل بيانات الطالب')

@section('content')
<div style="max-width:800px;margin:0 auto;">
  <div class="card">
    <div class="card-header">
      <h3 class="card-title"><i class="fas fa-user-edit"></i> تعديل: {{ $student->name }}</h3>
    </div>
    <div class="card-body">
      <form action="{{ route('admin.students.update', $student) }}" method="POST">
        @csrf @method('PUT')
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">الاسم الكامل *</label>
            <input type="text" name="name" class="form-input" required value="{{ old('name', $student->name) }}">
          </div>
          <div class="form-group">
            <label class="form-label">البريد الإلكتروني *</label>
            <input type="email" name="email" class="form-input" required value="{{ old('email', $student->email) }}">
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label class="form-label">كلمة المرور (اتركها فارغة للإبقاء)</label>
            <input type="password" name="password" class="form-input">
          </div>
          <div class="form-group">
            <label class="form-label">رقم الهاتف</label>
            <input type="text" name="phone" class="form-input" value="{{ old('phone', $student->phone) }}">
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label class="form-label">الدفعة *</label>
            <select name="batch_id" class="form-select" required>
              @foreach($batches as $batch)
              <option value="{{ $batch->id }}" {{ $student->profile?->batch_id == $batch->id ? 'selected' : '' }}>{{ $batch->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">نوع الدراسة *</label>
            <select name="type" class="form-select" required>
              <option value="online" {{ $student->profile?->type === 'online' ? 'selected' : '' }}>أونلاين</option>
              <option value="center" {{ $student->profile?->type === 'center' ? 'selected' : '' }}>سنتر</option>
            </select>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">ولي الأمر</label>
          <select name="parent_id" class="form-select">
            <option value="">بدون ولي أمر</option>
            @foreach($parents as $parent)
            <option value="{{ $parent->id }}" {{ $student->profile?->parent_id == $parent->id ? 'selected' : '' }}>{{ $parent->name }}</option>
            @endforeach
          </select>
        </div>

        <div style="display:flex;gap:10px;justify-content:space-between;margin-top:24px;">
          <form action="{{ route('admin.students.destroy', $student) }}" method="POST" onsubmit="return confirm('هل أنت متأكد؟')">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger"><i class="fas fa-trash"></i> حذف</button>
          </form>
          <div style="display:flex;gap:10px;">
            <a href="{{ route('admin.students.index') }}" class="btn btn-ghost">إلغاء</a>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ التعديلات</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

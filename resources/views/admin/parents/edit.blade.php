@extends('layouts.admin')
@section('title', 'تعديل ولي أمر')
@section('page-title', 'تعديل: ' . $parent->name)

@section('content')
<div style="max-width:800px;margin:0 auto;">
  <div class="card">
    <div class="card-header">
      <h3 class="card-title"><i class="fas fa-user-edit"></i> تعديل بيانات ولي الأمر</h3>
    </div>
    <div class="card-body">
      <form action="{{ route('admin.parents.update', $parent) }}" method="POST">
        @csrf @method('PUT')
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">الاسم الكامل *</label>
            <input type="text" name="name" class="form-input" required value="{{ old('name', $parent->name) }}">
          </div>
          <div class="form-group">
            <label class="form-label">رقم الهاتف *</label>
            <input type="text" name="phone" class="form-input" required value="{{ old('phone', $parent->phone) }}">
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">البريد الإلكتروني</label>
          <input type="email" name="email" class="form-input" value="{{ old('email', $parent->email) }}">
        </div>

        <div class="form-group">
          <label class="form-label">كلمة المرور الجديدة (اتركها فارغة للإبقاء)</label>
          <input type="password" name="password" class="form-input">
        </div>

        <div class="form-group">
          <label class="form-label">الأبناء</label>
          <select name="children[]" class="form-select" multiple style="height:150px;">
            @foreach($students as $student)
            <option value="{{ $student->id }}" {{ $parent->children->contains($student->id) ? 'selected' : '' }}>
              {{ $student->name }} - {{ $student->profile?->batch?->name ?? 'بدون دفعة' }}
            </option>
            @endforeach
          </select>
          <small style="color:var(--text-muted);font-size:11px;margin-top:4px;display:block;">اضغط Ctrl للاختيار المتعدد</small>
        </div>

        <div style="display:flex;gap:10px;justify-content:space-between;margin-top:24px;">
          <form action="{{ route('admin.parents.destroy', $parent) }}" method="POST" onsubmit="return confirm('هل أنت متأكد؟')">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger"><i class="fas fa-trash"></i> حذف</button>
          </form>
          <div style="display:flex;gap:10px;">
            <a href="{{ route('admin.parents.index') }}" class="btn btn-ghost">إلغاء</a>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ التعديلات</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

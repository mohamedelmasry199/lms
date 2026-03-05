@extends('layouts.admin')
@section('title', 'إضافة ولي أمر')
@section('page-title', 'إضافة ولي أمر جديد')

@section('content')
<div style="max-width:800px;margin:0 auto;">
  <div class="card">
    <div class="card-header">
      <h3 class="card-title"><i class="fas fa-user-plus"></i> بيانات ولي الأمر</h3>
    </div>
    <div class="card-body">
      <form action="{{ route('admin.parents.store') }}" method="POST">
        @csrf
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">الاسم الكامل *</label>
            <input type="text" name="name" class="form-input" required value="{{ old('name') }}">
          </div>
          <div class="form-group">
            <label class="form-label">رقم الهاتف *</label>
            <input type="text" name="phone" class="form-input" required value="{{ old('phone') }}">
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label class="form-label">البريد الإلكتروني</label>
            <input type="email" name="email" class="form-input" value="{{ old('email') }}">
          </div>
          <div class="form-group">
            <label class="form-label">كلمة المرور *</label>
            <input type="password" name="password" class="form-input" required>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">الأبناء</label>
          <select name="children[]" class="form-select" multiple style="height:150px;">
            @foreach($students as $student)
            <option value="{{ $student->id }}">{{ $student->name }} - {{ $student->profile?->batch?->name ?? 'بدون دفعة' }}</option>
            @endforeach
          </select>
          <small style="color:var(--text-muted);font-size:11px;margin-top:4px;display:block;">اضغط Ctrl للاختيار المتعدد</small>
        </div>

        <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:24px;">
          <a href="{{ route('admin.parents.index') }}" class="btn btn-ghost">إلغاء</a>
          <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

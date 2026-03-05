@extends('layouts.admin')
@section('title', 'إضافة طالب')
@section('page-title', 'إضافة طالب جديد')

@section('content')
<div style="max-width:800px;margin:0 auto;">
  <div class="card">
    <div class="card-header">
      <h3 class="card-title"><i class="fas fa-user-plus"></i> بيانات الطالب</h3>
    </div>
    <div class="card-body">
      <form action="{{ route('admin.students.store') }}" method="POST">
        @csrf
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">الاسم الكامل *</label>
            <input type="text" name="name" class="form-input" required value="{{ old('name') }}">
          </div>
          <div class="form-group">
            <label class="form-label">البريد الإلكتروني *</label>
            <input type="email" name="email" class="form-input" required value="{{ old('email') }}">
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label class="form-label">كلمة المرور *</label>
            <input type="password" name="password" class="form-input" required>
          </div>
          <div class="form-group">
            <label class="form-label">رقم الهاتف</label>
            <input type="text" name="phone" class="form-input" value="{{ old('phone') }}">
          </div>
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
            <label class="form-label">نوع الدراسة *</label>
            <select name="type" class="form-select" required>
              <option value="online">أونلاين</option>
              <option value="center">سنتر</option>
            </select>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">ولي الأمر</label>
          <select name="parent_id" class="form-select">
            <option value="">بدون ولي أمر</option>
            @foreach($parents as $parent)
            <option value="{{ $parent->id }}">{{ $parent->name }} - {{ $parent->email }}</option>
            @endforeach
          </select>
        </div>

        <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:24px;">
          <a href="{{ route('admin.students.index') }}" class="btn btn-ghost">إلغاء</a>
          <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

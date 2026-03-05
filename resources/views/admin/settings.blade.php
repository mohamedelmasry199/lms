@extends('layouts.admin')
@section('title', 'الإعدادات')
@section('page-title', 'إعدادات النظام')

@section('content')
@if(session('success'))
<div style="padding:12px 16px;background:#43e97b;color:#fff;border-radius:8px;margin-bottom:20px;display:flex;align-items:center;gap:10px;">
  <i class="fas fa-check-circle"></i>
  <span>{{ session('success') }}</span>
</div>
@endif

<div style="max-width:900px;margin:0 auto;">
  <div class="card" style="margin-bottom:20px;">
    <div class="card-header">
      <h3 class="card-title"><i class="fas fa-building"></i> معلومات المركز</h3>
    </div>
    <div class="card-body">
      <form action="{{ route('admin.settings.update') }}" method="POST">
        @csrf
        <div class="form-group">
          <label class="form-label">اسم المركز</label>
          <input type="text" name="center_name" class="form-input" value="{{ old('center_name', $settings['center_name']) }}">
        </div>

        <div class="form-row">
          <div class="form-group">
            <label class="form-label">البريد الإلكتروني</label>
            <input type="email" name="center_email" class="form-input" value="{{ old('center_email', $settings['center_email']) }}">
          </div>
          <div class="form-group">
            <label class="form-label">رقم الهاتف</label>
            <input type="text" name="center_phone" class="form-input" value="{{ old('center_phone', $settings['center_phone']) }}">
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">العنوان</label>
          <textarea name="center_address" class="form-textarea">{{ old('center_address', $settings['center_address']) }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">
          <i class="fas fa-save"></i> حفظ التغييرات
        </button>
      </form>
    </div>
  </div>

  <div class="card" style="margin-bottom:20px;">
    <div class="card-header">
      <h3 class="card-title"><i class="fas fa-cog"></i> إعدادات الامتحانات</h3>
    </div>
    <div class="card-body">
      <form action="{{ route('admin.settings.update') }}" method="POST">
        @csrf
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">الحد الأدنى للنجاح (%)</label>
            <input type="number" name="pass_percentage" class="form-input" value="{{ old('pass_percentage', $settings['pass_percentage']) }}" min="0" max="100">
          </div>
          <div class="form-group">
            <label class="form-label">عدد المحاولات المسموحة</label>
            <input type="number" name="max_attempts" class="form-input" value="{{ old('max_attempts', $settings['max_attempts']) }}" min="1">
          </div>
        </div>

        <div class="form-group">
          <label style="display:flex;align-items:center;gap:10px;cursor:pointer;">
            <input type="checkbox" name="show_answers" value="1" {{ old('show_answers', $settings['show_answers']) ? 'checked' : '' }}>
            <span class="form-label" style="margin:0;">عرض الإجابات الصحيحة بعد الامتحان</span>
          </label>
        </div>

        <button type="submit" class="btn btn-primary">
          <i class="fas fa-save"></i> حفظ التغييرات
        </button>
      </form>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <h3 class="card-title"><i class="fas fa-palette"></i> المظهر</h3>
    </div>
    <div class="card-body">
      <form action="{{ route('admin.settings.update') }}" method="POST">
        @csrf
        <div class="form-group">
          <label class="form-label">اللون الأساسي</label>
          <input type="color" name="primary_color" class="form-input" value="{{ old('primary_color', $settings['primary_color']) }}" style="height:50px;">
        </div>

        <div class="form-group">
          <label class="form-label">شعار المركز (URL)</label>
          <input type="url" name="logo_url" class="form-input" placeholder="https://..." value="{{ old('logo_url', $settings['logo_url']) }}">
        </div>

        <button type="submit" class="btn btn-primary">
          <i class="fas fa-save"></i> حفظ التغييرات
        </button>
      </form>
    </div>
  </div>
</div>
@endsection

@extends('layouts.admin')
@section('title', 'تعديل اشتراك')
@section('page-title', 'تعديل الاشتراك')

@section('content')
<div style="max-width:800px;margin:0 auto;">
  <div class="card">
    <div class="card-header">
      <h3 class="card-title"><i class="fas fa-edit"></i> تعديل الاشتراك</h3>
    </div>
    <div class="card-body">
      <form action="{{ route('admin.subscriptions.update', $subscription) }}" method="POST">
        @csrf @method('PUT')
        
        <div class="form-group">
          <label class="form-label">الطالب</label>
          <input type="text" class="form-input" value="{{ $subscription->student->name }}" disabled>
        </div>

        <div class="form-group">
          <label class="form-label">الباقة</label>
          <input type="text" class="form-input" value="{{ $subscription->package->name }}" disabled>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label class="form-label">تاريخ البدء *</label>
            <input type="date" name="starts_at" class="form-input" required value="{{ old('starts_at', $subscription->starts_at->format('Y-m-d')) }}">
          </div>
          <div class="form-group">
            <label class="form-label">تاريخ الانتهاء *</label>
            <input type="date" name="ends_at" class="form-input" required value="{{ old('ends_at', $subscription->ends_at->format('Y-m-d')) }}">
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label class="form-label">المبلغ المدفوع *</label>
            <input type="number" name="amount_paid" class="form-input" required step="0.01" value="{{ old('amount_paid', $subscription->amount_paid) }}">
          </div>
          <div class="form-group">
            <label class="form-label">الحالة *</label>
            <select name="status" class="form-select" required>
              <option value="active" {{ $subscription->status === 'active' ? 'selected' : '' }}>نشط</option>
              <option value="expired" {{ $subscription->status === 'expired' ? 'selected' : '' }}>منتهي</option>
              <option value="cancelled" {{ $subscription->status === 'cancelled' ? 'selected' : '' }}>ملغي</option>
            </select>
          </div>
        </div>

        <div style="display:flex;gap:10px;justify-content:space-between;margin-top:24px;">
          <form action="{{ route('admin.subscriptions.destroy', $subscription) }}" method="POST" onsubmit="return confirm('هل أنت متأكد؟')">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger"><i class="fas fa-trash"></i> حذف</button>
          </form>
          <div style="display:flex;gap:10px;">
            <a href="{{ route('admin.subscriptions.index') }}" class="btn btn-ghost">إلغاء</a>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ التعديلات</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

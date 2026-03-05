@extends('layouts.admin')
@section('title', 'إضافة اشتراك')
@section('page-title', 'اشتراك جديد')

@section('content')
<div style="max-width:800px;margin:0 auto;">
  <div class="card">
    <div class="card-header">
      <h3 class="card-title"><i class="fas fa-credit-card"></i> بيانات الاشتراك</h3>
    </div>
    <div class="card-body">
      <form action="{{ route('admin.subscriptions.store') }}" method="POST">
        @csrf
        <div class="form-group">
          <label class="form-label">الطالب *</label>
          <select name="student_id" class="form-select" required>
            <option value="">اختر الطالب</option>
            @foreach($students as $student)
            <option value="{{ $student->id }}">{{ $student->name }} - {{ $student->email }}</option>
            @endforeach
          </select>
        </div>

        <div class="form-group">
          <label class="form-label">الباقة *</label>
          <select name="package_id" class="form-select" required id="packageSelect">
            <option value="">اختر الباقة</option>
            @foreach($packages as $package)
            <option value="{{ $package->id }}" data-price="{{ $package->price }}" data-days="{{ $package->duration_days }}">
              {{ $package->name }} - {{ $package->price }} جنيه
            </option>
            @endforeach
          </select>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label class="form-label">تاريخ البدء *</label>
            <input type="date" name="starts_at" class="form-input" required value="{{ old('starts_at', date('Y-m-d')) }}">
          </div>
          <div class="form-group">
            <label class="form-label">تاريخ الانتهاء *</label>
            <input type="date" name="ends_at" class="form-input" required id="endsAt">
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">المبلغ المدفوع *</label>
          <input type="number" name="amount_paid" class="form-input" required step="0.01" id="amountPaid">
        </div>

        <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:24px;">
          <a href="{{ route('admin.subscriptions.index') }}" class="btn btn-ghost">إلغاء</a>
          <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ</button>
        </div>
      </form>
    </div>
  </div>
</div>

@push('scripts')
<script>
document.getElementById('packageSelect').addEventListener('change', function() {
  const option = this.options[this.selectedIndex];
  const price = option.dataset.price;
  const days = option.dataset.days;
  
  document.getElementById('amountPaid').value = price;
  
  const startDate = document.querySelector('[name="starts_at"]').value;
  if (startDate && days) {
    const start = new Date(startDate);
    start.setDate(start.getDate() + parseInt(days));
    document.getElementById('endsAt').value = start.toISOString().split('T')[0];
  }
});
</script>
@endpush
@endsection

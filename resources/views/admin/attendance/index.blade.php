@extends('layouts.admin')
@section('title', 'الحضور')
@section('page-title', 'تسجيل الحضور')

@section('content')
<div class="card" style="margin-bottom:20px;">
  <div class="card-body">
    <form method="GET" style="display:grid;grid-template-columns:1fr 1fr auto;gap:12px;align-items:end;">
      <div class="form-group" style="margin:0;">
        <label class="form-label">الدفعة</label>
        <select name="batch" class="form-select" required>
          <option value="">اختر الدفعة</option>
          @foreach($batches as $batch)
          <option value="{{ $batch->id }}" {{ request('batch') == $batch->id ? 'selected' : '' }}>{{ $batch->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="form-group" style="margin:0;">
        <label class="form-label">التاريخ</label>
        <input type="date" name="date" class="form-input" value="{{ request('date', date('Y-m-d')) }}" required>
      </div>
      <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> عرض</button>
    </form>
  </div>
</div>

@if($students ?? false)
<form action="{{ route('admin.attendance.bulk') }}" method="POST">
  @csrf
  <input type="hidden" name="batch_id" value="{{ request('batch') }}">
  <input type="hidden" name="date" value="{{ request('date') }}">
  
  <div class="card">
    <div class="card-header">
      <h3 class="card-title"><i class="fas fa-calendar-check"></i> الحضور - {{ request('date') }}</h3>
      <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-save"></i> حفظ</button>
    </div>
    <div class="card-body" style="padding:0;">
      <table class="data-table">
        <thead>
          <tr>
            <th>الطالب</th>
            <th>الحالة</th>
            <th>ملاحظات</th>
          </tr>
        </thead>
        <tbody>
          @foreach($students as $student)
          <tr>
            <td>
              <div style="display:flex;align-items:center;gap:10px;">
                <img src="https://ui-avatars.com/api/?name={{ urlencode($student->name) }}&background=6c63ff&color=fff&size=34" class="avatar" alt="">
                <span style="font-weight:600;">{{ $student->name }}</span>
              </div>
            </td>
            <td>
              <select name="attendance[{{ $student->id }}][status]" class="form-select" style="width:150px;">
                <option value="present" {{ ($student->attendance_status ?? 'present') === 'present' ? 'selected' : '' }}>حاضر</option>
                <option value="absent" {{ ($student->attendance_status ?? '') === 'absent' ? 'selected' : '' }}>غائب</option>
                <option value="late" {{ ($student->attendance_status ?? '') === 'late' ? 'selected' : '' }}>متأخر</option>
                <option value="excused" {{ ($student->attendance_status ?? '') === 'excused' ? 'selected' : '' }}>غياب بعذر</option>
              </select>
            </td>
            <td>
              <input type="text" name="attendance[{{ $student->id }}][notes]" class="form-input" placeholder="ملاحظات..." value="{{ $student->attendance_notes ?? '' }}">
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</form>
@endif
@endsection

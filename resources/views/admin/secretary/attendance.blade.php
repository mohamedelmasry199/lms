@extends('layouts.admin')
@section('title', 'تسجيل الحضور')
@section('page-title', 'تسجيل الحضور السريع')

@section('content')
<div style="margin-bottom:24px;">
  <a href="{{ route('admin.secretary.index') }}" class="btn btn-ghost">
    <i class="fas fa-arrow-right"></i> رجوع للوحة السكرتارية
  </a>
</div>

<div class="card">
  <div class="card-header">
    <h3 class="card-title"><i class="fas fa-calendar-check"></i> تسجيل الحضور</h3>
  </div>
  <div class="card-body">
    <form method="GET" style="margin-bottom:24px;">
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">اختر الدفعة *</label>
          <select name="batch" class="form-select" required onchange="this.form.submit()">
            <option value="">-- اختر الدفعة --</option>
            @foreach($batches as $batch)
            <option value="{{ $batch->id }}" {{ $selectedBatch == $batch->id ? 'selected' : '' }}>
              {{ $batch->name }} ({{ $batch->students_count }} طالب)
            </option>
            @endforeach
          </select>
        </div>
        
        <div class="form-group">
          <label class="form-label">التاريخ *</label>
          <input type="date" name="date" class="form-input" value="{{ $date }}" onchange="this.form.submit()">
        </div>
      </div>
    </form>

    @if($students)
    <form action="{{ route('admin.secretary.attendance.store') }}" method="POST">
      @csrf
      <input type="hidden" name="batch_id" value="{{ $selectedBatch }}">
      <input type="hidden" name="date" value="{{ $date }}">
      
      <div style="margin-bottom:16px;padding:12px;background:var(--surface-2);border-radius:8px;">
        <strong>إجراءات سريعة:</strong>
        <button type="button" class="btn btn-sm btn-success" onclick="markAll('present')" style="margin:0 8px;">
          <i class="fas fa-check"></i> تحديد الكل حاضر
        </button>
        <button type="button" class="btn btn-sm btn-danger" onclick="markAll('absent')">
          <i class="fas fa-times"></i> تحديد الكل غائب
        </button>
      </div>

      <table class="data-table">
        <thead>
          <tr>
            <th style="width:50px;">#</th>
            <th>اسم الطالب</th>
            <th>البريد الإلكتروني</th>
            <th style="width:300px;">الحالة</th>
          </tr>
        </thead>
        <tbody>
          @foreach($students as $index => $student)
          <tr>
            <td>{{ $index + 1 }}</td>
            <td>
              <div style="display:flex;align-items:center;gap:10px;">
                <img src="https://ui-avatars.com/api/?name={{ urlencode($student->name) }}&background=6c63ff&color=fff&size=32" style="width:32px;height:32px;border-radius:50%;" alt="">
                <strong>{{ $student->name }}</strong>
              </div>
            </td>
            <td>{{ $student->email }}</td>
            <td>
              <div style="display:flex;gap:8px;">
                <label style="flex:1;cursor:pointer;">
                  <input type="radio" name="attendances[{{ $student->id }}]" value="present" 
                    {{ $student->attendance_status == 'present' ? 'checked' : '' }} required>
                  <span class="badge-pill badge-green" style="display:inline-block;width:100%;text-align:center;">
                    <i class="fas fa-check"></i> حاضر
                  </span>
                </label>
                
                <label style="flex:1;cursor:pointer;">
                  <input type="radio" name="attendances[{{ $student->id }}]" value="late" 
                    {{ $student->attendance_status == 'late' ? 'checked' : '' }}>
                  <span class="badge-pill badge-yellow" style="display:inline-block;width:100%;text-align:center;">
                    <i class="fas fa-clock"></i> متأخر
                  </span>
                </label>
                
                <label style="flex:1;cursor:pointer;">
                  <input type="radio" name="attendances[{{ $student->id }}]" value="absent" 
                    {{ $student->attendance_status == 'absent' ? 'checked' : '' }}>
                  <span class="badge-pill badge-red" style="display:inline-block;width:100%;text-align:center;">
                    <i class="fas fa-times"></i> غائب
                  </span>
                </label>
              </div>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>

      <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:20px;">
        <button type="submit" class="btn btn-primary btn-lg">
          <i class="fas fa-save"></i> حفظ الحضور
        </button>
      </div>
    </form>
    @else
    <div style="text-align:center;padding:60px;color:var(--text-muted);">
      <i class="fas fa-users" style="font-size:48px;margin-bottom:16px;opacity:0.3;"></i>
      <p>اختر الدفعة والتاريخ لبدء تسجيل الحضور</p>
    </div>
    @endif
  </div>
</div>

<style>
input[type="radio"] {
  display: none;
}
input[type="radio"]:checked + .badge-pill {
  box-shadow: 0 0 0 3px rgba(108, 99, 255, 0.3);
  transform: scale(1.05);
}
.badge-pill {
  transition: all 0.2s;
}
</style>

<script>
function markAll(status) {
  document.querySelectorAll(`input[type="radio"][value="${status}"]`).forEach(radio => {
    radio.checked = true;
  });
}
</script>
@endsection

@extends('layouts.admin')
@section('title', 'جدول الحصص')
@section('page-title', 'إدارة جدول الحصص الأوفلاين')

@section('content')
<div style="margin-bottom:24px;">
  <a href="{{ route('admin.secretary.index') }}" class="btn btn-ghost">
    <i class="fas fa-arrow-right"></i> رجوع للوحة السكرتارية
  </a>
</div>

<div class="g2">
  <!-- Add Schedule Form -->
  <div class="card">
    <div class="card-header">
      <h3 class="card-title"><i class="fas fa-plus-circle"></i> إضافة موعد حصة</h3>
    </div>
    <div class="card-body">
      <form action="{{ route('admin.secretary.schedules.store') }}" method="POST">
        @csrf
        <div class="form-group">
          <label class="form-label">الدرس</label>
          <select name="lesson_id" class="form-select" required>
            <option value="">-- اختر الدرس --</option>
            @foreach($lessons as $lesson)
            <option value="{{ $lesson->id }}">{{ $lesson->title }}</option>
            @endforeach
          </select>
        </div>

        <div class="form-group">
          <label class="form-label">الدفعة</label>
          <select name="batch_id" class="form-select" required>
            <option value="">-- اختر الدفعة --</option>
            @foreach($batches as $batch)
            <option value="{{ $batch->id }}">{{ $batch->name }}</option>
            @endforeach
          </select>
        </div>

        <div class="form-group">
          <label class="form-label">اليوم</label>
          <select name="day" class="form-select" required>
            <option value="Saturday">السبت</option>
            <option value="Sunday">الأحد</option>
            <option value="Monday">الاثنين</option>
            <option value="Tuesday">الثلاثاء</option>
            <option value="Wednesday">الأربعاء</option>
            <option value="Thursday">الخميس</option>
            <option value="Friday">الجمعة</option>
          </select>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label class="form-label">وقت البداية</label>
            <input type="time" name="start_time" class="form-input" required>
          </div>
          <div class="form-group">
            <label class="form-label">وقت النهاية</label>
            <input type="time" name="end_time" class="form-input" required>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">المكان</label>
          <input type="text" name="location" class="form-input" placeholder="مثال: قاعة A - الدور الأول">
        </div>

        <div class="form-group">
          <label class="form-label">ملاحظات</label>
          <textarea name="notes" class="form-textarea" rows="3" placeholder="ملاحظات إضافية..."></textarea>
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%;">
          <i class="fas fa-save"></i> حفظ الموعد
        </button>
      </form>
    </div>
  </div>

  <!-- Schedule List -->
  <div class="card">
    <div class="card-header">
      <h3 class="card-title"><i class="fas fa-calendar-alt"></i> الجدول الأسبوعي</h3>
    </div>
    <div class="card-body" style="padding:0;">
      @php
      $days = ['Saturday' => 'السبت', 'Sunday' => 'الأحد', 'Monday' => 'الاثنين', 'Tuesday' => 'الثلاثاء', 'Wednesday' => 'الأربعاء', 'Thursday' => 'الخميس', 'Friday' => 'الجمعة'];
      $groupedSchedules = $schedules->groupBy('day');
      @endphp

      @foreach($days as $dayEn => $dayAr)
      <div style="border-bottom:1px solid var(--border);padding:16px;">
        <h4 style="font-size:15px;font-weight:700;margin-bottom:12px;color:var(--accent);">
          <i class="fas fa-calendar-day"></i> {{ $dayAr }}
        </h4>
        
        @if($groupedSchedules->has($dayEn))
          @foreach($groupedSchedules[$dayEn] as $schedule)
          <div style="display:flex;justify-content:space-between;align-items:start;padding:10px;background:var(--surface-3);border-radius:8px;margin-bottom:8px;">
            <div style="flex:1;">
              <strong style="font-size:14px;">{{ $schedule->lesson->title }}</strong>
              <div style="font-size:12px;color:var(--text-muted);margin-top:4px;">
                <i class="fas fa-layer-group"></i> {{ $schedule->batch->name }}
                <span style="margin:0 8px;">•</span>
                <i class="fas fa-clock"></i> {{ date('H:i', strtotime($schedule->start_time)) }} - {{ date('H:i', strtotime($schedule->end_time)) }}
              </div>
              @if($schedule->location)
              <div style="font-size:12px;color:var(--text-muted);margin-top:2px;">
                <i class="fas fa-map-marker-alt"></i> {{ $schedule->location }}
              </div>
              @endif
            </div>
            <form action="{{ route('admin.secretary.schedules.delete', $schedule) }}" method="POST" style="display:inline;" onsubmit="return confirm('هل تريد حذف هذا الموعد؟')">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-sm btn-danger">
                <i class="fas fa-trash"></i>
              </button>
            </form>
          </div>
          @endforeach
        @else
          <p style="font-size:13px;color:var(--text-muted);padding:8px;">لا توجد حصص في هذا اليوم</p>
        @endif
      </div>
      @endforeach
    </div>
  </div>
</div>

@if(session('success'))
<script>
  alert('{{ session('success') }}');
</script>
@endif
@endsection

@extends('layouts.admin')
@section('title', 'النتائج')
@section('page-title', 'نتائج الامتحانات')

@section('content')
<div class="card" style="margin-bottom:20px;">
  <div class="card-body">
    <form method="GET" style="display:grid;grid-template-columns:1fr 1fr 1fr auto;gap:12px;align-items:end;">
      <div class="form-group" style="margin:0;">
        <label class="form-label">الامتحان</label>
        <select name="exam" class="form-select">
          <option value="">الكل</option>
          @foreach($exams as $exam)
          <option value="{{ $exam->id }}">{{ $exam->title }}</option>
          @endforeach
        </select>
      </div>
      <div class="form-group" style="margin:0;">
        <label class="form-label">الدفعة</label>
        <select name="batch" class="form-select">
          <option value="">الكل</option>
          @foreach($batches as $batch)
          <option value="{{ $batch->id }}">{{ $batch->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="form-group" style="margin:0;">
        <label class="form-label">الطالب</label>
        <input type="text" name="student" class="form-input" placeholder="اسم الطالب...">
      </div>
      <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i></button>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-body" style="padding:0;">
    <table class="data-table">
      <thead>
        <tr>
          <th>الطالب</th>
          <th>الامتحان</th>
          <th>التاريخ</th>
          <th>الدرجة</th>
          <th>الوقت</th>
          <th>الإجراءات</th>
        </tr>
      </thead>
      <tbody>
        @forelse($attempts as $attempt)
        <tr>
          <td>
            <div style="display:flex;align-items:center;gap:10px;">
              <img src="https://ui-avatars.com/api/?name={{ urlencode($attempt->student->name) }}&background=6c63ff&color=fff&size=34" class="avatar" alt="">
              <span style="font-weight:600;">{{ $attempt->student->name }}</span>
            </div>
          </td>
          <td>{{ $attempt->exam?->title ?? 'غير محدد' }}</td>
          <td>{{ $attempt->created_at->format('Y-m-d H:i') }}</td>
          <td>
            <strong style="color:{{ $attempt->score >= 50 ? 'var(--accent-3)' : 'var(--accent-2)' }};font-size:15px;">
              {{ round($attempt->score) }}%
            </strong>
          </td>
          <td>{{ gmdate('H:i:s', $attempt->time_taken ?? 0) }}</td>
          <td>
            <a href="{{ route('admin.results.show', $attempt) }}" class="btn btn-ghost btn-sm">
              <i class="fas fa-eye"></i> عرض
            </a>
          </td>
        </tr>
        @empty
        <tr><td colspan="6" style="text-align:center;padding:40px;color:var(--text-muted);">لا توجد نتائج</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<div style="margin-top:20px;">
  {{ $attempts->links('pagination.custom') }}
</div>
@endsection

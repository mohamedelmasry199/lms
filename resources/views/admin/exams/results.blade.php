@extends('layouts.admin')
@section('title', 'نتائج الامتحان')
@section('page-title', 'نتائج: ' . $exam->title)

@section('content')
<div class="card" style="margin-bottom:20px;">
  <div class="card-body">
    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px;">
      <div style="text-align:center;padding:16px;background:var(--surface-3);border-radius:10px;">
        <div style="font-size:28px;font-weight:900;color:var(--accent);">{{ $attempts->count() }}</div>
        <div style="font-size:12px;color:var(--text-muted);">إجمالي المحاولات</div>
      </div>
      <div style="text-align:center;padding:16px;background:var(--surface-3);border-radius:10px;">
        <div style="font-size:28px;font-weight:900;color:var(--accent-3);">{{ round($attempts->avg('percentage') ?? 0) }}%</div>
        <div style="font-size:12px;color:var(--text-muted);">المعدل العام</div>
      </div>
      <div style="text-align:center;padding:16px;background:var(--surface-3);border-radius:10px;">
        <div style="font-size:28px;font-weight:900;color:var(--accent-2);">{{ $attempts->where('percentage', '>=', 50)->count() }}</div>
        <div style="font-size:12px;color:var(--text-muted);">ناجح</div>
      </div>
      <div style="text-align:center;padding:16px;background:var(--surface-3);border-radius:10px;">
        <div style="font-size:28px;font-weight:900;color:var(--accent-4);">{{ $attempts->where('percentage', '<', 50)->count() }}</div>
        <div style="font-size:12px;color:var(--text-muted);">راسب</div>
      </div>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <h3 class="card-title"><i class="fas fa-list"></i> نتائج الطلاب</h3>
  </div>
  <div class="card-body" style="padding:0;">
    <table class="data-table">
      <thead>
        <tr>
          <th>الترتيب</th>
          <th>الطالب</th>
          <th>الدفعة</th>
          <th>التاريخ</th>
          <th>الدرجة</th>
          <th>الوقت</th>
          <th>الإجراءات</th>
        </tr>
      </thead>
      <tbody>
        @foreach($attempts->sortByDesc('percentage')->values() as $index => $attempt)
        <tr>
          <td>
            <div style="width:28px;height:28px;border-radius:8px;background:{{ $index < 3 ? 'var(--accent)' : 'var(--surface-3)' }};color:#fff;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:12px;">
              {{ $index + 1 }}
            </div>
          </td>
          <td>
            <div style="display:flex;align-items:center;gap:10px;">
              <img src="https://ui-avatars.com/api/?name={{ urlencode($attempt->student->name) }}&background=6c63ff&color=fff&size=34" class="avatar" alt="">
              <span style="font-weight:600;">{{ $attempt->student->name }}</span>
            </div>
          </td>
          <td>{{ $attempt->student->profile?->batch?->name ?? '-' }}</td>
          <td>{{ $attempt->submitted_at?->format('Y-m-d H:i') }}</td>
          <td>
            <strong style="color:{{ $attempt->percentage >= 50 ? 'var(--accent-3)' : 'var(--accent-2)' }};font-size:15px;">
              {{ round($attempt->percentage) }}%
            </strong>
          </td>
          <td>{{ gmdate('H:i:s', $attempt->time_taken ?? 0) }}</td>
          <td>
            <a href="{{ route('admin.results.show', $attempt) }}" class="btn btn-ghost btn-sm">
              <i class="fas fa-eye"></i> عرض
            </a>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection

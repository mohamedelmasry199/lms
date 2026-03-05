@extends('layouts.admin')
@section('title', 'تسليمات الواجب')
@section('page-title', 'تسليمات: ' . $homework->title)

@section('content')
<div class="card">
  <div class="card-header">
    <h3 class="card-title"><i class="fas fa-list"></i> التسليمات</h3>
    <span class="badge-pill badge-blue">{{ $submissions->count() }} تسليم</span>
  </div>
  <div class="card-body" style="padding:0;">
    <table class="data-table">
      <thead>
        <tr>
          <th>الطالب</th>
          <th>تاريخ التسليم</th>
          <th>الحالة</th>
          <th>الإجراءات</th>
        </tr>
      </thead>
      <tbody>
        @forelse($submissions as $submission)
        <tr>
          <td>
            <div style="display:flex;align-items:center;gap:10px;">
              <img src="https://ui-avatars.com/api/?name={{ urlencode($submission->student->name) }}&background=6c63ff&color=fff&size=34" class="avatar" alt="">
              <span style="font-weight:600;">{{ $submission->student->name }}</span>
            </div>
          </td>
          <td>{{ $submission->created_at->format('Y-m-d H:i') }}</td>
          <td>
            @if($submission->created_at <= $homework->due_date)
            <span class="badge-pill badge-green">في الموعد</span>
            @else
            <span class="badge-pill badge-red">متأخر</span>
            @endif
          </td>
          <td>
            <a href="{{ $submission->file_url }}" target="_blank" class="btn btn-ghost btn-sm">
              <i class="fas fa-download"></i> تحميل
            </a>
          </td>
        </tr>
        @empty
        <tr><td colspan="4" style="text-align:center;padding:40px;color:var(--text-muted);">لا توجد تسليمات</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<div style="margin-top:20px;">
  <a href="{{ route('admin.homeworks.show', $homework) }}" class="btn btn-ghost">
    <i class="fas fa-arrow-right"></i> العودة للواجب
  </a>
</div>
@endsection

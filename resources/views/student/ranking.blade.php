@extends('layouts.student')
@section('title', 'الترتيب')
@section('page-title', 'لوحة المتصدرين')

@section('content')
<div class="card" style="margin-bottom:20px;">
  <div class="card-bd">
    <div style="text-align:center;padding:20px;">
      <div style="font-size:48px;margin-bottom:12px;">🏆</div>
      <h2 style="font-size:24px;font-weight:900;margin-bottom:8px;">ترتيبك: #{{ $myRank }}</h2>
      <p style="color:var(--muted);">من أصل {{ $totalStudents }} طالب</p>
      <div style="margin-top:16px;">
        <span style="font-size:32px;font-weight:900;color:var(--accent);">{{ $myPoints }}</span>
        <span style="color:var(--muted);margin-right:8px;">نقطة</span>
      </div>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-hd">
    <h3 class="card-title"><i class="fas fa-trophy"></i> الترتيب العام</h3>
  </div>
  <div class="card-bd">
    @foreach($students as $index => $student)
    <div class="rank-row {{ $student->id === auth()->id() ? 'is-me' : '' }}">
      <div class="rank-pos {{ $index === 0 ? 'pos-1' : ($index === 1 ? 'pos-2' : ($index === 2 ? 'pos-3' : 'pos-n')) }}">
        {{ $index + 1 }}
      </div>
      <img src="https://ui-avatars.com/api/?name={{ urlencode($student->name) }}&background=7c6bff&color=fff&size=40" style="width:40px;height:40px;border-radius:10px;" alt="">
      <div style="flex:1;">
        <div style="font-size:14px;font-weight:700;">{{ $student->name }}</div>
        <div style="font-size:12px;color:var(--muted);">{{ round($student->avg_score) }}% معدل • {{ $student->exams_count }} امتحان</div>
      </div>
      <div style="text-align:left;">
        <div style="font-size:18px;font-weight:900;color:var(--accent);">{{ $student->points ?? 0 }}</div>
        <div style="font-size:11px;color:var(--muted);">نقطة</div>
      </div>
    </div>
    @endforeach
  </div>
</div>
@endsection

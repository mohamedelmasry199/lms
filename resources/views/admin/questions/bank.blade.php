@extends('layouts.admin')
@section('title', 'بنك الأسئلة')
@section('page-title', 'بنك الأسئلة')

@section('content')
<div style="text-align:center;padding:80px 20px;">
  <div style="font-size:80px;margin-bottom:24px;opacity:.3;">❓</div>
  <h2 style="font-size:24px;font-weight:900;margin-bottom:12px;">بنك الأسئلة</h2>
  <p style="color:var(--text-muted);font-size:16px;margin-bottom:32px;">
    قريباً: مكتبة شاملة لجميع الأسئلة مع إمكانية البحث والتصنيف
  </p>
  <a href="{{ route('admin.exams.index') }}" class="btn btn-primary">
    <i class="fas fa-arrow-right"></i> العودة للامتحانات
  </a>
</div>
@endsection

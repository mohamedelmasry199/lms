@extends('layouts.parent')
@section('title', 'لا يوجد أبناء')
@section('page-title', 'بوابة ولي الأمر')

@section('content')
<div style="text-align:center;padding:80px 20px;">
  <div style="font-size:80px;margin-bottom:24px;opacity:.3;">👨‍👩‍👦</div>
  <h2 style="font-size:24px;font-weight:900;margin-bottom:12px;">لا يوجد أبناء مسجلون</h2>
  <p style="color:var(--muted);font-size:16px;margin-bottom:32px;">
    لم يتم ربط أي طالب بحسابك حتى الآن
  </p>
  <p style="color:var(--muted);font-size:14px;">
    يرجى التواصل مع الإدارة لربط حساب أبنائك
  </p>
</div>
@endsection

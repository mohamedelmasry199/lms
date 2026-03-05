@extends('layouts.admin')
@section('title', 'الإشعارات')
@section('page-title', 'إدارة الإشعارات')

@section('content')
<div class="grid-3">
  <div class="card">
    <div class="card-header">
      <h3 class="card-title"><i class="fas fa-paper-plane"></i> إرسال إشعار جديد</h3>
    </div>
    <div class="card-body">
      <form action="{{ route('admin.notifications.send') }}" method="POST">
        @csrf
        <div class="form-group">
          <label class="form-label">المستلمون *</label>
          <select name="recipients" class="form-select" required>
            <option value="all">الجميع</option>
            <option value="students">الطلاب فقط</option>
            <option value="parents">أولياء الأمور فقط</option>
            <option value="teachers">المدرسون فقط</option>
          </select>
        </div>

        <div class="form-group">
          <label class="form-label">العنوان *</label>
          <input type="text" name="title" class="form-input" required>
        </div>

        <div class="form-group">
          <label class="form-label">الرسالة *</label>
          <textarea name="body" class="form-textarea" required></textarea>
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%;">
          <i class="fas fa-paper-plane"></i> إرسال الإشعار
        </button>
      </form>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <h3 class="card-title"><i class="fas fa-history"></i> آخر الإشعارات</h3>
    </div>
    <div class="card-body">
      @forelse($notifications as $notif)
      <div style="padding:12px 0;border-bottom:1px solid rgba(255,255,255,.04);">
        <div style="display:flex;justify-content:space-between;align-items:start;margin-bottom:6px;">
          <strong style="font-size:13px;">{{ $notif->title }}</strong>
          <span style="font-size:11px;color:var(--text-dim);">{{ $notif->created_at->diffForHumans() }}</span>
        </div>
        <p style="font-size:12px;color:var(--text-muted);">{{ Str::limit($notif->body, 80) }}</p>
        <div style="margin-top:6px;">
          <span class="badge-pill badge-blue" style="font-size:10px;">{{ $notif->recipients }}</span>
        </div>
      </div>
      @empty
      <p style="text-align:center;color:var(--text-muted);padding:20px;">لا توجد إشعارات</p>
      @endforelse
    </div>
  </div>
</div>
@endsection

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'لوحة التحكم') | EduCenter Pro</title>

<!-- Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800;900&family=Tajawal:wght@300;400;500;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
  :root {
    --primary: #1a1f3a;
    --primary-light: #252b4a;
    --accent: #6c63ff;
    --accent-2: #ff6584;
    --accent-3: #43e97b;
    --accent-4: #f7b731;
    --surface: #0f1224;
    --surface-2: #161b35;
    --surface-3: #1e2445;
    --text: #e8ecf4;
    --text-muted: #8892b0;
    --text-dim: #4a5568;
    --border: rgba(108,99,255,0.15);
    --shadow: 0 8px 32px rgba(0,0,0,0.4);
    --radius: 16px;
    --radius-sm: 10px;
    --sidebar-w: 270px;
    --font: 'Cairo', sans-serif;
  }

  * { margin:0; padding:0; box-sizing:border-box; }
  html { scroll-behavior:smooth; }

  body {
    font-family: var(--font);
    background: var(--surface);
    color: var(--text);
    min-height: 100vh;
    overflow-x: hidden;
  }

  /* ── Scrollbar ── */
  ::-webkit-scrollbar { width:6px; }
  ::-webkit-scrollbar-track { background: var(--surface); }
  ::-webkit-scrollbar-thumb { background: var(--accent); border-radius:3px; }

  /* ══════════════════════════════════════
     SIDEBAR
  ══════════════════════════════════════ */
  .sidebar {
    position: fixed; top:0; right:0;
    width: var(--sidebar-w);
    height: 100vh;
    background: var(--primary);
    border-left: 1px solid var(--border);
    display: flex; flex-direction: column;
    z-index: 100;
    transition: transform .3s ease;
    overflow-y: auto;
  }

  .sidebar-logo {
    padding: 28px 24px 20px;
    border-bottom: 1px solid var(--border);
    display: flex; align-items: center; gap:14px;
  }
  .sidebar-logo .logo-icon {
    width: 46px; height: 46px; border-radius:14px;
    background: linear-gradient(135deg, var(--accent), var(--accent-2));
    display: flex; align-items:center; justify-content:center;
    font-size:20px; flex-shrink:0;
    box-shadow: 0 4px 15px rgba(108,99,255,0.4);
  }
  .sidebar-logo h1 { font-size:18px; font-weight:800; line-height:1.2; }
  .sidebar-logo span { font-size:12px; color:var(--text-muted); font-weight:400; }

  .sidebar-nav { padding:16px 12px; flex:1; }
  .nav-section-title {
    font-size:10px; font-weight:700; color:var(--text-dim);
    text-transform:uppercase; letter-spacing:2px;
    padding: 12px 12px 6px;
  }

  .nav-item {
    display:flex; align-items:center; gap:12px;
    padding:11px 14px; border-radius:var(--radius-sm);
    color:var(--text-muted); font-size:14px; font-weight:500;
    text-decoration:none; cursor:pointer;
    transition:all .2s ease; position:relative; margin-bottom:2px;
  }
  .nav-item:hover, .nav-item.active {
    background: rgba(108,99,255,0.12);
    color: var(--text);
  }
  .nav-item.active {
    color: var(--accent);
    background: rgba(108,99,255,0.18);
    box-shadow: inset 3px 0 0 0 var(--accent);
  }
  .nav-item i { width:20px; text-align:center; font-size:15px; }
  .nav-badge {
    margin-right:auto; padding:2px 8px; border-radius:20px;
    font-size:11px; font-weight:700;
    background:var(--accent-2); color:#fff;
  }

  .sidebar-footer {
    padding:16px 12px;
    border-top:1px solid var(--border);
  }

  /* ══════════════════════════════════════
     MAIN CONTENT
  ══════════════════════════════════════ */
  .main-wrap {
    margin-right: var(--sidebar-w);
    min-height: 100vh;
    display: flex; flex-direction:column;
  }

  /* ── Topbar ── */
  .topbar {
    background: rgba(22,27,53,0.95);
    backdrop-filter: blur(10px);
    border-bottom: 1px solid var(--border);
    padding: 0 28px;
    height: 68px;
    display: flex; align-items:center; justify-content:space-between;
    position: sticky; top:0; z-index:50;
  }
  .topbar-left { display:flex; align-items:center; gap:16px; }
  .topbar-title { font-size:20px; font-weight:700; }
  .topbar-breadcrumb { font-size:13px; color:var(--text-muted); }

  .topbar-right { display:flex; align-items:center; gap:12px; }

  .icon-btn {
    width:40px; height:40px; border-radius:10px;
    background:var(--surface-3); border:1px solid var(--border);
    display:flex; align-items:center; justify-content:center;
    cursor:pointer; transition:all .2s; position:relative;
    color: var(--text-muted); font-size:15px;
  }
  .icon-btn:hover { background:var(--accent); color:#fff; border-color:transparent; }
  .icon-btn .badge {
    position:absolute; top:-4px; left:-4px;
    width:18px; height:18px; border-radius:50%;
    background:var(--accent-2); color:#fff;
    font-size:10px; font-weight:700;
    display:flex; align-items:center; justify-content:center;
  }

  .avatar-btn {
    display:flex; align-items:center; gap:10px; cursor:pointer;
    padding:6px 12px 6px 6px; border-radius:12px;
    background:var(--surface-3); border:1px solid var(--border);
    transition:all .2s;
  }
  .avatar-btn:hover { border-color:var(--accent); }
  .avatar-btn img {
    width:34px; height:34px; border-radius:8px; object-fit:cover;
  }
  .avatar-btn span { font-size:13px; font-weight:600; }

  /* ── Page Content ── */
  .page-content { padding:28px; flex:1; }

  /* ══════════════════════════════════════
     STAT CARDS
  ══════════════════════════════════════ */
  .stats-grid {
    display:grid; grid-template-columns:repeat(4,1fr); gap:20px;
    margin-bottom:24px;
  }

  .stat-card {
    background: var(--primary);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 22px;
    position: relative; overflow:hidden;
    transition: transform .2s, box-shadow .2s;
  }
  .stat-card:hover { transform:translateY(-3px); box-shadow:var(--shadow); }
  .stat-card::before {
    content:''; position:absolute; top:0; left:0; right:0; bottom:0;
    background:linear-gradient(135deg, var(--c1) 0%, transparent 60%);
    opacity:.06; pointer-events:none;
  }

  .stat-card-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:16px; }
  .stat-card-icon {
    width:46px; height:46px; border-radius:12px;
    display:flex; align-items:center; justify-content:center;
    font-size:20px; background:var(--c1);
    box-shadow: 0 4px 15px rgba(0,0,0,0.3);
  }
  .stat-card-trend {
    font-size:12px; font-weight:700; padding:4px 10px; border-radius:20px;
  }
  .trend-up { background:rgba(67,233,123,.15); color:var(--accent-3); }
  .trend-down { background:rgba(255,101,132,.15); color:var(--accent-2); }

  .stat-card-value { font-size:32px; font-weight:800; margin-bottom:4px; }
  .stat-card-label { font-size:13px; color:var(--text-muted); font-weight:500; }
  .stat-card-sub { font-size:12px; color:var(--text-dim); margin-top:4px; }
  
  .stat-icon {
    width:56px; height:56px; border-radius:14px;
    display:flex; align-items:center; justify-content:center;
    font-size:24px; color:#fff; margin-bottom:12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.3);
  }
  .stat-val { font-size:32px; font-weight:800; margin-bottom:4px; }
  .stat-lbl { font-size:13px; color:var(--text-muted); font-weight:500; }

  /* ══════════════════════════════════════
     GRID LAYOUTS
  ══════════════════════════════════════ */
  .grid-2 { display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-bottom:24px; }
  .grid-3 { display:grid; grid-template-columns:2fr 1fr; gap:20px; margin-bottom:24px; }
  .g2 { display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-bottom:24px; }
  .g3 { display:grid; grid-template-columns:repeat(3,1fr); gap:20px; margin-bottom:24px; }
  .stats-row { display:grid; grid-template-columns:repeat(4,1fr); gap:20px; margin-bottom:24px; }

  /* ══════════════════════════════════════
     CARD
  ══════════════════════════════════════ */
  .card {
    background:var(--primary);
    border:1px solid var(--border);
    border-radius:var(--radius);
    overflow:hidden;
  }
  .card-header {
    padding:18px 22px;
    border-bottom:1px solid var(--border);
    display:flex; align-items:center; justify-content:space-between;
  }
  .card-title { font-size:15px; font-weight:700; display:flex; align-items:center; gap:10px; }
  .card-title i { color:var(--accent); }
  .card-body { padding:22px; }
  .card-action { font-size:13px; color:var(--accent); font-weight:600; cursor:pointer; }

  /* ══════════════════════════════════════
     TABLE
  ══════════════════════════════════════ */
  .data-table { width:100%; border-collapse:collapse; }
  .data-table th {
    padding:12px 16px; text-align:right; font-size:12px; font-weight:700;
    color:var(--text-dim); text-transform:uppercase; letter-spacing:1px;
    border-bottom:1px solid var(--border); background:var(--surface-3);
  }
  .data-table td {
    padding:14px 16px; font-size:13px; font-weight:500;
    border-bottom:1px solid rgba(255,255,255,.04);
  }
  .data-table tr:hover td { background:rgba(108,99,255,.05); }
  .data-table tr:last-child td { border-bottom:none; }

  /* ══════════════════════════════════════
     STATUS / BADGES
  ══════════════════════════════════════ */
  .badge-pill {
    padding:4px 12px; border-radius:20px; font-size:11px; font-weight:700;
    display:inline-flex; align-items:center; gap:5px;
  }
  .badge-green { background:rgba(67,233,123,.15); color:#43e97b; }
  .badge-red   { background:rgba(255,101,132,.15); color:#ff6584; }
  .badge-blue  { background:rgba(108,99,255,.2);   color:#a29bfe; }
  .badge-yellow{ background:rgba(247,183,49,.15);  color:#f7b731; }

  /* ══════════════════════════════════════
     AVATAR STACK
  ══════════════════════════════════════ */
  .avatar { width:34px; height:34px; border-radius:10px; object-fit:cover; }
  .avatar-circle {
    width:34px; height:34px; border-radius:50%; object-fit:cover;
    border:2px solid var(--surface);
  }
  .avatar-initials {
    width:34px; height:34px; border-radius:10px;
    display:inline-flex; align-items:center; justify-content:center;
    font-size:13px; font-weight:700; color:#fff;
  }

  /* ══════════════════════════════════════
     PROGRESS BAR
  ══════════════════════════════════════ */
  .progress-bar {
    height:6px; background:var(--surface-3); border-radius:3px; overflow:hidden;
  }
  .progress-fill { height:100%; border-radius:3px; transition:width .6s ease; }

  /* ══════════════════════════════════════
     BUTTONS
  ══════════════════════════════════════ */
  .btn {
    padding:9px 18px; border-radius:10px; font-family:var(--font);
    font-size:13px; font-weight:700; cursor:pointer; border:none;
    display:inline-flex; align-items:center; gap:8px; transition:all .2s;
  }
  .btn-primary {
    background:linear-gradient(135deg, var(--accent), #8b85ff);
    color:#fff; box-shadow:0 4px 15px rgba(108,99,255,.35);
  }
  .btn-primary:hover { transform:translateY(-1px); box-shadow:0 6px 20px rgba(108,99,255,.5); }
  .btn-ghost { background:transparent; color:var(--text-muted); border:1px solid var(--border); }
  .btn-ghost:hover { background:var(--surface-3); color:var(--text); }
  .btn-danger { background:rgba(255,101,132,.15); color:var(--accent-2); border:1px solid rgba(255,101,132,.2); }
  .btn-success { background:linear-gradient(135deg, #43e97b, #38f9d7); color:#fff; box-shadow:0 4px 15px rgba(67,233,123,.35); }
  .btn-success:hover { transform:translateY(-1px); box-shadow:0 6px 20px rgba(67,233,123,.5); }
  .btn-warning { background:linear-gradient(135deg, #f7b731, #ffeaa7); color:#333; box-shadow:0 4px 15px rgba(247,183,49,.35); }
  .btn-warning:hover { transform:translateY(-1px); box-shadow:0 6px 20px rgba(247,183,49,.5); }
  .btn-info { background:linear-gradient(135deg, #667eea, #764ba2); color:#fff; box-shadow:0 4px 15px rgba(102,126,234,.35); }
  .btn-info:hover { transform:translateY(-1px); box-shadow:0 6px 20px rgba(102,126,234,.5); }
  .btn-sm { padding:6px 14px; font-size:12px; }

  /* ══════════════════════════════════════
     CHART WRAPPER (uses Chart.js)
  ══════════════════════════════════════ */
  .chart-wrap { position:relative; height:240px; }

  /* ══════════════════════════════════════
     TOP STUDENTS
  ══════════════════════════════════════ */
  .rank-item {
    display:flex; align-items:center; gap:14px; padding:12px 0;
    border-bottom:1px solid rgba(255,255,255,.04);
  }
  .rank-item:last-child { border-bottom:none; }
  .rank-num {
    width:28px; height:28px; border-radius:8px;
    display:flex; align-items:center; justify-content:center;
    font-size:12px; font-weight:800;
  }
  .rank-1 { background:linear-gradient(135deg,#f7b731,#ffeaa7); color:#333; }
  .rank-2 { background:linear-gradient(135deg,#b2bec3,#dfe6e9); color:#333; }
  .rank-3 { background:linear-gradient(135deg,#a29bfe,#fd79a8); color:#fff; }
  .rank-n { background:var(--surface-3); color:var(--text-muted); }

  /* ══════════════════════════════════════
     NOTIFICATIONS PANEL
  ══════════════════════════════════════ */
  .notif-panel {
    position:absolute; top:58px; left:0; width:340px;
    background:var(--primary-light); border:1px solid var(--border);
    border-radius:var(--radius); box-shadow:var(--shadow);
    z-index:200; display:none; overflow:hidden;
  }
  .notif-panel.open { display:block; }
  .notif-header { padding:14px 18px; border-bottom:1px solid var(--border); display:flex; justify-content:space-between; align-items:center; }
  .notif-item { padding:14px 18px; border-bottom:1px solid rgba(255,255,255,.04); display:flex; gap:12px; align-items:flex-start; cursor:pointer; transition:background .2s; }
  .notif-item:hover { background:rgba(108,99,255,.07); }
  .notif-icon { width:38px; height:38px; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:16px; flex-shrink:0; }
  .notif-text h4 { font-size:13px; font-weight:600; margin-bottom:2px; }
  .notif-text p  { font-size:12px; color:var(--text-muted); }
  .notif-time    { font-size:11px; color:var(--text-dim); margin-top:4px; }

  /* ══════════════════════════════════════
     MODAL
  ══════════════════════════════════════ */
  .modal-overlay {
    position:fixed; inset:0; background:rgba(0,0,0,.65);
    backdrop-filter:blur(4px); z-index:500;
    display:none; align-items:center; justify-content:center;
  }
  .modal-overlay.open { display:flex; }
  .modal {
    background:var(--primary-light); border:1px solid var(--border);
    border-radius:20px; width:90%; max-width:560px; max-height:90vh;
    overflow-y:auto; box-shadow:0 20px 60px rgba(0,0,0,.6);
    animation:slideUp .3s ease;
  }
  @keyframes slideUp { from{transform:translateY(30px);opacity:0} to{transform:translateY(0);opacity:1} }
  .modal-header { padding:22px 26px; border-bottom:1px solid var(--border); display:flex; align-items:center; justify-content:space-between; }
  .modal-body   { padding:26px; }
  .modal-footer { padding:18px 26px; border-top:1px solid var(--border); display:flex; gap:10px; justify-content:flex-end; }

  /* ── Form ── */
  .form-group { margin-bottom:18px; }
  .form-label { display:block; font-size:13px; font-weight:600; color:var(--text-muted); margin-bottom:8px; }
  .form-input, .form-select, .form-textarea {
    width:100%; padding:11px 14px; border-radius:10px;
    background:var(--surface-3); border:1px solid var(--border);
    color:var(--text); font-family:var(--font); font-size:14px;
    transition:border-color .2s;
  }
  .form-input:focus, .form-select:focus, .form-textarea:focus {
    outline:none; border-color:var(--accent);
    box-shadow:0 0 0 3px rgba(108,99,255,.15);
  }
  .form-textarea { resize:vertical; min-height:100px; }
  .form-row { display:grid; grid-template-columns:1fr 1fr; gap:16px; }

  /* ══════════════════════════════════════
     ACTIVITY FEED
  ══════════════════════════════════════ */
  .activity-item { display:flex; gap:14px; padding:12px 0; border-bottom:1px solid rgba(255,255,255,.04); }
  .activity-item:last-child { border-bottom:none; }
  .activity-dot { width:10px; height:10px; border-radius:50%; margin-top:5px; flex-shrink:0; }
  .activity-content h4 { font-size:13px; font-weight:600; margin-bottom:3px; }
  .activity-content p  { font-size:12px; color:var(--text-muted); }
  .activity-time { font-size:11px; color:var(--text-dim); margin-top:3px; }

  /* ══════════════════════════════════════
     RESPONSIVE
  ══════════════════════════════════════ */
  @media(max-width:1200px) { .stats-grid { grid-template-columns:repeat(2,1fr); } }
  @media(max-width:900px) { .grid-2,.grid-3 { grid-template-columns:1fr; } }
  @media(max-width:768px) {
    .sidebar { transform:translateX(100%); }
    .sidebar.open { transform:translateX(0); }
    .main-wrap { margin-right:0; }
  }
</style>
@stack('styles')
</head>
<body>

<!-- ══ SIDEBAR ══ -->
<aside class="sidebar" id="sidebar">
  <div class="sidebar-logo">
    <div class="logo-icon">🎓</div>
    <div>
      <h1>EduCenter</h1>
      <span>لوحة التحكم</span>
    </div>
  </div>

  <nav class="sidebar-nav">
    <div class="nav-section-title">الرئيسية</div>
    <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
      <i class="fas fa-chart-pie"></i> لوحة التحكم
    </a>

    <div class="nav-section-title">الإدارة</div>
    <a href="{{ route('admin.students.index') }}" class="nav-item {{ request()->routeIs('admin.students*') ? 'active' : '' }}">
      <i class="fas fa-user-graduate"></i> الطلاب
      <span class="nav-badge">{{ $totalStudents ?? 0 }}</span>
    </a>
    <a href="{{ route('admin.parents.index') }}" class="nav-item {{ request()->routeIs('admin.parents*') ? 'active' : '' }}">
      <i class="fas fa-users"></i> أولياء الأمور
    </a>
    <a href="{{ route('admin.teachers.index') }}" class="nav-item {{ request()->routeIs('admin.teachers*') ? 'active' : '' }}">
      <i class="fas fa-chalkboard-teacher"></i> المدرسون
    </a>
    <a href="{{ route('admin.batches.index') }}" class="nav-item {{ request()->routeIs('admin.batches*') ? 'active' : '' }}">
      <i class="fas fa-layer-group"></i> الدفعات
    </a>

    <div class="nav-section-title">المحتوى</div>
    <a href="{{ route('admin.lessons.index') }}" class="nav-item {{ request()->routeIs('admin.lessons*') ? 'active' : '' }}">
      <i class="fas fa-book-open"></i> الدروس
    </a>
    <a href="{{ route('admin.exams.index') }}" class="nav-item {{ request()->routeIs('admin.exams*') ? 'active' : '' }}">
      <i class="fas fa-file-alt"></i> الامتحانات
    </a>
    <a href="{{ route('admin.questions.bank') }}" class="nav-item {{ request()->routeIs('admin.questions*') ? 'active' : '' }}">
      <i class="fas fa-question-circle"></i> بنك الأسئلة
    </a>
    <a href="{{ route('admin.materials.index') }}" class="nav-item">
      <i class="fas fa-file-pdf"></i> المواد التعليمية
    </a>

    <div class="nav-section-title">المتابعة</div>
    <a href="{{ route('admin.secretary.index') }}" class="nav-item {{ request()->routeIs('admin.secretary*') ? 'active' : '' }}">
      <i class="fas fa-user-tie"></i> السكرتارية
    </a>
    <a href="{{ route('admin.attendance.index') }}" class="nav-item">
      <i class="fas fa-calendar-check"></i> الحضور
    </a>
    <a href="{{ route('admin.results.index') }}" class="nav-item">
      <i class="fas fa-poll"></i> النتائج
    </a>
    <a href="{{ route('admin.homeworks.index') }}" class="nav-item">
      <i class="fas fa-tasks"></i> الواجبات
    </a>

    <div class="nav-section-title">التجارة</div>
    <a href="{{ route('admin.packages.index') }}" class="nav-item">
      <i class="fas fa-gem"></i> الباقات
    </a>
    <a href="{{ route('admin.subscriptions.index') }}" class="nav-item">
      <i class="fas fa-credit-card"></i> الاشتراكات
    </a>

    <div class="nav-section-title">النظام</div>
    <a href="{{ route('chat.index') }}" class="nav-item {{ request()->routeIs('chat*') ? 'active' : '' }}">
      <i class="fas fa-comments"></i> المحادثات
      @if((auth()->user()->conversations->sum(fn($c) => $c->unreadCount(auth()->id())) ?? 0) > 0)
        <span class="nav-badge">{{ auth()->user()->conversations->sum(fn($c) => $c->unreadCount(auth()->id())) }}</span>
      @endif
    </a>
    <a href="{{ route('admin.notifications.index') }}" class="nav-item">
      <i class="fas fa-bell"></i> الإشعارات
      @if(($unreadNotif ?? 0) > 0)
        <span class="nav-badge">{{ $unreadNotif }}</span>
      @endif
    </a>
    <a href="{{ route('admin.settings') }}" class="nav-item">
      <i class="fas fa-cog"></i> الإعدادات
    </a>
  </nav>

  <div class="sidebar-footer">
    <div class="nav-item" style="background:var(--surface-3); border-radius:12px;">
      <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name ?? 'Admin') }}&background=6c63ff&color=fff&size=34" style="width:34px;height:34px;border-radius:8px;" alt="">
      <div style="flex:1; min-width:0;">
        <div style="font-size:13px; font-weight:700; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ auth()->user()->name ?? 'المدير' }}</div>
        <div style="font-size:11px; color:var(--text-dim);">مدير النظام</div>
      </div>
      <form action="{{ route('logout') }}" method="POST" style="margin:0;">
        @csrf
        <button type="submit" style="background:none;border:none;cursor:pointer;color:var(--text-muted);font-size:16px;" title="تسجيل الخروج">
          <i class="fas fa-sign-out-alt"></i>
        </button>
      </form>
    </div>
  </div>
</aside>

<!-- ══ MAIN ══ -->
<div class="main-wrap">

  <!-- Topbar -->
  <header class="topbar">
    <div class="topbar-left">
      <button class="icon-btn" onclick="toggleSidebar()" id="menu-btn" style="display:none;">
        <i class="fas fa-bars"></i>
      </button>
      <div>
        <div class="topbar-title">@yield('page-title', 'لوحة التحكم')</div>
        <div class="topbar-breadcrumb">@yield('breadcrumb', 'الرئيسية')</div>
      </div>
    </div>
    <div class="topbar-right">
      <!-- Search -->
      <div style="position:relative;">
        <input type="text" placeholder="بحث سريع..." class="form-input" style="width:220px;padding:8px 38px 8px 14px;font-size:13px;">
        <i class="fas fa-search" style="position:absolute;top:50%;right:12px;transform:translateY(-50%);color:var(--text-dim);font-size:13px;"></i>
      </div>

      <!-- Notifications -->
      <div style="position:relative;">
        <div class="icon-btn" onclick="toggleNotif()">
          <i class="fas fa-bell"></i>
          @if(($unreadNotif ?? 0) > 0)
          <span class="badge">{{ $unreadNotif }}</span>
          @endif
        </div>
        <div class="notif-panel" id="notif-panel">
          <div class="notif-header">
            <span style="font-size:14px;font-weight:700;">الإشعارات</span>
            <span style="font-size:12px;color:var(--accent);cursor:pointer;">تحديد الكل كمقروء</span>
          </div>
          @foreach(($notifications ?? collect())->take(5) as $notif)
          <div class="notif-item">
            <div class="notif-icon" style="background:rgba(108,99,255,.15);color:var(--accent);">
              <i class="fas fa-bell"></i>
            </div>
            <div class="notif-text">
              <h4>{{ $notif->title }}</h4>
              <p>{{ Str::limit($notif->body, 60) }}</p>
              <div class="notif-time">{{ $notif->created_at->diffForHumans() }}</div>
            </div>
          </div>
          @endforeach
        </div>
      </div>

      <div class="avatar-btn">
        <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name ?? 'Admin') }}&background=6c63ff&color=fff&size=34" alt="">
        <span>{{ auth()->user()->name ?? 'المدير' }}</span>
        <i class="fas fa-chevron-down" style="font-size:11px;color:var(--text-muted);"></i>
      </div>
    </div>
  </header>

  <!-- Page Content -->
  <main class="page-content">
    @yield('content')
  </main>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<script>
Chart.defaults.color = '#8892b0';
Chart.defaults.borderColor = 'rgba(108,99,255,0.1)';
Chart.defaults.font.family = "'Cairo', sans-serif";

function toggleNotif() {
  document.getElementById('notif-panel').classList.toggle('open');
}
function toggleSidebar() {
  document.getElementById('sidebar').classList.toggle('open');
}
document.addEventListener('click', e => {
  if (!e.target.closest('.notif-panel') && !e.target.closest('.icon-btn')) {
    document.querySelectorAll('.notif-panel').forEach(p => p.classList.remove('open'));
  }
});

// Responsive
function checkWidth() {
  const btn = document.getElementById('menu-btn');
  if(btn) btn.style.display = window.innerWidth <= 768 ? 'flex' : 'none';
}
checkWidth();
window.addEventListener('resize', checkWidth);
</script>

@stack('scripts')
</body>
</html>

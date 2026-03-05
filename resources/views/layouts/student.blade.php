<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'بوابة الطالب') | EduCenter Pro</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
:root {
  --bg:       #080c1a;
  --bg2:      #0d1228;
  --surface:  #111627;
  --surface2: #161e35;
  --surface3: #1c2640;
  --accent:   #7c6bff;
  --accent2:  #ff6b9d;
  --accent3:  #00d68f;
  --accent4:  #ffbe0b;
  --accent5:  #00b4d8;
  --text:     #e2e8f8;
  --muted:    #7a86a4;
  --dim:      #3d4a68;
  --border:   rgba(124,107,255,0.12);
  --r:        14px;
  --r2:       10px;
  --shadow:   0 12px 40px rgba(0,0,0,.5);
  --font:     'Cairo', sans-serif;
  --sidebar:  260px;
}
*{margin:0;padding:0;box-sizing:border-box;}
html{scroll-behavior:smooth;}
body{font-family:var(--font);background:var(--bg);color:var(--text);min-height:100vh;overflow-x:hidden;}
::-webkit-scrollbar{width:5px;}
::-webkit-scrollbar-track{background:var(--bg);}
::-webkit-scrollbar-thumb{background:var(--accent);border-radius:3px;}

/* ── Sidebar ── */
.sidebar{
  position:fixed;top:0;right:0;width:var(--sidebar);height:100vh;
  background:var(--surface);border-left:1px solid var(--border);
  display:flex;flex-direction:column;z-index:100;overflow-y:auto;
  transition:transform .3s;
}
.sidebar-brand{
  padding:22px 20px;border-bottom:1px solid var(--border);
  display:flex;align-items:center;gap:12px;
}
.brand-icon{
  width:42px;height:42px;border-radius:12px;flex-shrink:0;
  background:linear-gradient(135deg,var(--accent),var(--accent2));
  display:flex;align-items:center;justify-content:center;font-size:18px;
  box-shadow:0 4px 14px rgba(124,107,255,.4);
}
.brand-text h2{font-size:16px;font-weight:800;line-height:1.2;}
.brand-text span{font-size:11px;color:var(--muted);}

.student-card{
  margin:16px 12px;padding:14px;border-radius:var(--r);
  background:linear-gradient(135deg,rgba(124,107,255,.15),rgba(255,107,157,.08));
  border:1px solid rgba(124,107,255,.2);
}
.student-card img{width:46px;height:46px;border-radius:12px;object-fit:cover;margin-bottom:10px;}
.student-card h3{font-size:14px;font-weight:700;margin-bottom:2px;}
.student-card p{font-size:11px;color:var(--muted);margin-bottom:10px;}
.xp-bar-wrap{background:var(--bg2);border-radius:3px;height:5px;overflow:hidden;}
.xp-bar{height:100%;background:linear-gradient(90deg,var(--accent),var(--accent2));border-radius:3px;}
.xp-label{display:flex;justify-content:space-between;font-size:10px;color:var(--muted);margin-top:4px;}

.nav-group-title{
  font-size:10px;font-weight:700;color:var(--dim);
  text-transform:uppercase;letter-spacing:2px;padding:14px 16px 4px;
}
.nav-link{
  display:flex;align-items:center;gap:10px;padding:10px 14px;
  margin:1px 8px;border-radius:var(--r2);color:var(--muted);
  font-size:13px;font-weight:600;text-decoration:none;transition:all .2s;
}
.nav-link:hover,.nav-link.active{background:rgba(124,107,255,.12);color:var(--text);}
.nav-link.active{color:var(--accent);box-shadow:inset 3px 0 0 var(--accent);}
.nav-link i{width:18px;text-align:center;font-size:14px;}
.nav-link .badge{margin-right:auto;background:var(--accent2);color:#fff;font-size:10px;font-weight:700;padding:2px 7px;border-radius:10px;}

.sidebar-footer{
  padding:14px 12px;border-top:1px solid var(--border);margin-top:auto;
}

/* ── Main wrap ── */
.main{margin-right:var(--sidebar);min-height:100vh;display:flex;flex-direction:column;}

/* ── Topbar ── */
.topbar{
  height:64px;background:rgba(13,18,40,.9);backdrop-filter:blur(10px);
  border-bottom:1px solid var(--border);padding:0 24px;
  display:flex;align-items:center;justify-content:space-between;
  position:sticky;top:0;z-index:50;
}
.topbar-title{font-size:18px;font-weight:800;}
.topbar-right{display:flex;align-items:center;gap:10px;}

.icon-btn{
  width:38px;height:38px;border-radius:9px;
  background:var(--surface2);border:1px solid var(--border);
  display:flex;align-items:center;justify-content:center;
  cursor:pointer;transition:all .2s;color:var(--muted);font-size:14px;
  position:relative;
}
.icon-btn:hover{background:var(--accent);color:#fff;border-color:transparent;}
.icon-btn .dot{
  position:absolute;top:-3px;left:-3px;width:14px;height:14px;
  border-radius:50%;background:var(--accent2);color:#fff;
  font-size:8px;font-weight:700;display:flex;align-items:center;justify-content:center;
  border:2px solid var(--bg);
}

.streak-badge{
  display:flex;align-items:center;gap:6px;padding:6px 12px;
  border-radius:9px;background:rgba(255,190,11,.1);border:1px solid rgba(255,190,11,.2);
  font-size:13px;font-weight:700;color:var(--accent4);
}

/* ── Content ── */
.content{padding:24px;flex:1;}

/* ── Cards ── */
.card{background:var(--surface);border:1px solid var(--border);border-radius:var(--r);overflow:hidden;}
.card-hd{padding:16px 20px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;}
.card-title{font-size:14px;font-weight:700;display:flex;align-items:center;gap:8px;}
.card-title i{color:var(--accent);}
.card-bd{padding:20px;}
.card-action{font-size:12px;font-weight:700;color:var(--accent);cursor:pointer;text-decoration:none;}

/* ── Stats ── */
.stats-row{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:20px;}
.stat-mini{
  background:var(--surface);border:1px solid var(--border);border-radius:var(--r);
  padding:18px;transition:transform .2s;
}
.stat-mini:hover{transform:translateY(-2px);}
.stat-mini-icon{width:40px;height:40px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:18px;margin-bottom:12px;}
.stat-mini-val{font-size:26px;font-weight:900;margin-bottom:2px;}
.stat-mini-lbl{font-size:12px;color:var(--muted);font-weight:600;}

/* ── Grid layouts ── */
.g2{display:grid;grid-template-columns:1fr 1fr;gap:18px;margin-bottom:18px;}
.g3{display:grid;grid-template-columns:2fr 1fr;gap:18px;margin-bottom:18px;}

/* ── Progress ring ── */
.ring-wrap{display:flex;align-items:center;gap:20px;padding:16px 0;}
.ring-svg{transform:rotate(-90deg);}
.ring-val{font-size:22px;font-weight:900;text-anchor:middle;dominant-baseline:middle;transform:rotate(90deg);}

/* ── Exam card ── */
.exam-card{
  background:var(--surface2);border:1px solid var(--border);border-radius:var(--r);
  padding:18px;transition:all .2s;cursor:pointer;
}
.exam-card:hover{border-color:var(--accent);transform:translateY(-2px);box-shadow:0 8px 25px rgba(124,107,255,.15);}
.exam-type-badge{
  display:inline-flex;align-items:center;gap:5px;padding:3px 10px;
  border-radius:20px;font-size:11px;font-weight:700;margin-bottom:10px;
}

/* ── Ranking item ── */
.rank-row{display:flex;align-items:center;gap:12px;padding:10px 0;border-bottom:1px solid rgba(255,255,255,.04);}
.rank-row:last-child{border-bottom:none;}
.rank-pos{width:26px;height:26px;border-radius:7px;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:800;flex-shrink:0;}
.pos-1{background:linear-gradient(135deg,#ffbe0b,#ffd166);color:#333;}
.pos-2{background:linear-gradient(135deg,#b2bec3,#dfe6e9);color:#333;}
.pos-3{background:linear-gradient(135deg,#fd79a8,#a29bfe);color:#fff;}
.pos-n{background:var(--surface3);color:var(--muted);}
.rank-row.is-me{background:rgba(124,107,255,.08);border-radius:10px;padding:10px 10px;margin:0 -10px;}

/* ── Badge collection ── */
.badge-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:10px;}
.badge-item{
  background:var(--surface2);border:1px solid var(--border);border-radius:10px;
  padding:14px 10px;text-align:center;transition:all .2s;
}
.badge-item:hover{border-color:var(--accent);transform:scale(1.04);}
.badge-item.locked{opacity:.35;filter:grayscale(1);}
.badge-emoji{font-size:28px;display:block;margin-bottom:6px;}
.badge-name{font-size:11px;font-weight:700;color:var(--muted);}

/* ── Table ── */
.tbl{width:100%;border-collapse:collapse;}
.tbl th{padding:10px 14px;text-align:right;font-size:11px;font-weight:700;color:var(--dim);text-transform:uppercase;letter-spacing:1px;border-bottom:1px solid var(--border);background:var(--surface2);}
.tbl td{padding:12px 14px;font-size:13px;border-bottom:1px solid rgba(255,255,255,.03);}
.tbl tr:hover td{background:rgba(124,107,255,.04);}
.tbl tr:last-child td{border-bottom:none;}

/* ── Pill ── */
.pill{padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700;display:inline-flex;align-items:center;gap:4px;}
.pill-g{background:rgba(0,214,143,.12);color:var(--accent3);}
.pill-r{background:rgba(255,107,157,.12);color:var(--accent2);}
.pill-b{background:rgba(124,107,255,.15);color:#a89aff;}
.pill-y{background:rgba(255,190,11,.12);color:var(--accent4);}

/* ── Chart wrap ── */
.chart-h200{position:relative;height:200px;}
.chart-h260{position:relative;height:260px;}

/* ── Buttons ── */
.btn{padding:8px 16px;border-radius:9px;font-family:var(--font);font-size:13px;font-weight:700;cursor:pointer;border:none;display:inline-flex;align-items:center;gap:7px;transition:all .2s;}
.btn-prim{background:linear-gradient(135deg,var(--accent),#9b8fff);color:#fff;box-shadow:0 4px 14px rgba(124,107,255,.35);}
.btn-prim:hover{transform:translateY(-1px);box-shadow:0 6px 20px rgba(124,107,255,.5);}
.btn-ghost{background:transparent;color:var(--muted);border:1px solid var(--border);}
.btn-ghost:hover{background:var(--surface2);color:var(--text);}
.btn-green{background:rgba(0,214,143,.12);color:var(--accent3);border:1px solid rgba(0,214,143,.2);}
.btn-sm{padding:5px 12px;font-size:12px;}

/* ── Notification dropdown ── */
.notif-drop{position:absolute;top:52px;left:0;width:320px;background:var(--surface);border:1px solid var(--border);border-radius:var(--r);box-shadow:var(--shadow);z-index:200;display:none;}
.notif-drop.open{display:block;}

/* ── Countdown ── */
.countdown{display:flex;gap:8px;justify-content:center;margin:10px 0;}
.countdown-unit{background:var(--surface3);border-radius:8px;padding:8px 14px;text-align:center;min-width:54px;}
.countdown-unit .val{font-size:22px;font-weight:900;color:var(--accent);}
.countdown-unit .lbl{font-size:10px;color:var(--muted);}

/* ── Modal ── */
.overlay{position:fixed;inset:0;background:rgba(0,0,0,.7);backdrop-filter:blur(4px);z-index:500;display:none;align-items:center;justify-content:center;}
.overlay.open{display:flex;}
.modal{background:var(--surface);border:1px solid var(--border);border-radius:20px;width:90%;max-width:520px;max-height:90vh;overflow-y:auto;animation:su .3s ease;}
@keyframes su{from{transform:translateY(25px);opacity:0}to{transform:translateY(0);opacity:1}}
.modal-hd{padding:20px 24px;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;}
.modal-bd{padding:24px;}
.modal-ft{padding:16px 24px;border-top:1px solid var(--border);display:flex;gap:10px;justify-content:flex-end;}

.form-lbl{display:block;font-size:12px;font-weight:700;color:var(--muted);margin-bottom:7px;}
.form-inp{width:100%;padding:10px 13px;border-radius:9px;background:var(--surface2);border:1px solid var(--border);color:var(--text);font-family:var(--font);font-size:13px;transition:border-color .2s;}
.form-inp:focus{outline:none;border-color:var(--accent);}
.form-grp{margin-bottom:16px;}

@media(max-width:900px){.stats-row{grid-template-columns:repeat(2,1fr);}.g2,.g3{grid-template-columns:1fr;}}
@media(max-width:768px){.sidebar{transform:translateX(100%);}.sidebar.open{transform:translateX(0);}.main{margin-right:0;}}
</style>
@stack('styles')
</head>
<body>

<!-- ══ SIDEBAR ══ -->
<aside class="sidebar" id="sidebar">
  <div class="sidebar-brand">
    <div class="brand-icon">🎓</div>
    <div class="brand-text"><h2>EduCenter</h2><span>بوابة الطالب</span></div>
  </div>

  <!-- Student mini-profile -->
  <div class="student-card">
    <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=7c6bff&color=fff&size=46" alt="">
    <h3>{{ auth()->user()->name }}</h3>
    <p>{{ auth()->user()->profile?->batch?->name ?? 'بدون دفعة' }} • {{ auth()->user()->profile?->type === 'online' ? 'أونلاين' : 'سنتر' }}</p>
    <div class="xp-bar-wrap">
      <div class="xp-bar" style="width:{{ min(($points ?? 0) % 100, 100) }}%;"></div>
    </div>
    <div class="xp-label">
      <span>🏅 {{ $points ?? 0 }} نقطة</span>
      <span>المستوى {{ intdiv($points ?? 0, 100) + 1 }}</span>
    </div>
  </div>

  <nav style="flex:1;">
    <div class="nav-group-title">الرئيسية</div>
    <a href="{{ route('student.dashboard') }}" class="nav-link {{ request()->routeIs('student.dashboard') ? 'active' : '' }}">
      <i class="fas fa-home"></i> الرئيسية
    </a>

    <div class="nav-group-title">التعلم</div>
    <a href="{{ route('student.lessons') }}" class="nav-link {{ request()->routeIs('student.lessons*') ? 'active' : '' }}">
      <i class="fas fa-play-circle"></i> الدروس
    </a>
    <a href="{{ route('student.exams') }}" class="nav-link {{ request()->routeIs('student.exams*') ? 'active' : '' }}">
      <i class="fas fa-file-alt"></i> الامتحانات
      @if(($upcomingCount ?? 0) > 0)<span class="badge">{{ $upcomingCount }}</span>@endif
    </a>
    <a href="{{ route('student.materials') }}" class="nav-link">
      <i class="fas fa-file-pdf"></i> الملخصات
    </a>

    <div class="nav-group-title">أدوات الدراسة</div>
    <a href="{{ route('student.study.notes') }}" class="nav-link {{ request()->routeIs('student.study.notes*') ? 'active' : '' }}">
      <i class="fas fa-sticky-note"></i> ملاحظاتي
    </a>
    <a href="{{ route('student.study.flashcards') }}" class="nav-link {{ request()->routeIs('student.study.flashcards*') ? 'active' : '' }}">
      <i class="fas fa-layer-group"></i> البطاقات التعليمية
    </a>
    <a href="{{ route('student.study.timer') }}" class="nav-link {{ request()->routeIs('student.study.timer*') ? 'active' : '' }}">
      <i class="fas fa-clock"></i> مؤقت الدراسة
    </a>
    <a href="{{ route('student.study.messages') }}" class="nav-link {{ request()->routeIs('student.study.messages*') ? 'active' : '' }}">
      <i class="fas fa-comments"></i> رسائل المعلمين
    </a>

    <div class="nav-group-title">التحليل</div>
    <a href="{{ route('student.ranking') }}" class="nav-link {{ request()->routeIs('student.ranking') ? 'active' : '' }}">
      <i class="fas fa-trophy"></i> الترتيب
    </a>
    <a href="{{ route('student.profile') }}" class="nav-link {{ request()->routeIs('student.profile') ? 'active' : '' }}">
      <i class="fas fa-user-circle"></i> ملفي
    </a>
  </nav>

  <div class="sidebar-footer">
    <div style="display:flex;align-items:center;justify-content:space-between;padding:10px 12px;background:var(--surface2);border-radius:10px;">
      <div style="font-size:12px;font-weight:600;">{{ auth()->user()->name }}</div>
      <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button style="background:none;border:none;cursor:pointer;color:var(--muted);font-size:15px;"><i class="fas fa-sign-out-alt"></i></button>
      </form>
    </div>
  </div>
</aside>

<!-- ══ MAIN ══ -->
<div class="main">
  <header class="topbar">
    <div style="display:flex;align-items:center;gap:14px;">
      <button class="icon-btn" id="menu-btn" onclick="document.getElementById('sidebar').classList.toggle('open')" style="display:none;">
        <i class="fas fa-bars"></i>
      </button>
      <div class="topbar-title">@yield('page-title', 'لوحة الطالب')</div>
    </div>
    <div class="topbar-right">
      <div class="streak-badge"><i class="fas fa-fire"></i> {{ $streak ?? 0 }} يوم</div>
      <div style="position:relative;">
        <div class="icon-btn" onclick="toggleNotif()">
          <i class="fas fa-bell"></i>
          @if(($unread ?? 0) > 0)<span class="dot">{{ $unread }}</span>@endif
        </div>
        <div class="notif-drop" id="notif-drop">
          <div style="padding:12px 16px;border-bottom:1px solid var(--border);font-size:13px;font-weight:700;">الإشعارات</div>
          @foreach(($notifications ?? collect())->take(5) as $n)
          <div style="padding:12px 16px;border-bottom:1px solid rgba(255,255,255,.03);cursor:pointer;font-size:12px;">
            <div style="font-weight:600;margin-bottom:2px;">{{ $n->title }}</div>
            <div style="color:var(--muted);">{{ Str::limit($n->body,60) }}</div>
            <div style="color:var(--dim);font-size:10px;margin-top:3px;">{{ $n->created_at->diffForHumans() }}</div>
          </div>
          @endforeach
        </div>
      </div>
    </div>
  </header>

  <main class="content">
    @yield('content')
  </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
Chart.defaults.color = '#7a86a4';
Chart.defaults.borderColor = 'rgba(124,107,255,0.08)';
Chart.defaults.font.family = "'Cairo',sans-serif";

function toggleNotif(){document.getElementById('notif-drop').classList.toggle('open');}
document.addEventListener('click',e=>{if(!e.target.closest('.notif-drop')&&!e.target.closest('.icon-btn'))document.querySelectorAll('.notif-drop').forEach(d=>d.classList.remove('open'));});

function openModal(id){document.getElementById(id).classList.add('open');}
function closeModal(id){document.getElementById(id).classList.remove('open');}
document.querySelectorAll('.overlay').forEach(o=>o.addEventListener('click',e=>{if(e.target===o)o.classList.remove('open');}));

(function(){
  const btn=document.getElementById('menu-btn');
  function check(){if(btn)btn.style.display=window.innerWidth<=768?'flex':'none';}
  check();window.addEventListener('resize',check);
})();
</script>
@stack('scripts')
</body>
</html>

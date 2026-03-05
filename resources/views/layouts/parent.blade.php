<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title','بوابة ولي الأمر') | EduCenter Pro</title>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
:root{
  --bg:#06090f;--bg2:#0a0e19;--surface:#0f1520;--surface2:#141c2c;--surface3:#192234;
  --accent:#4facfe;--accent2:#f77f00;--accent3:#38ef7d;--accent4:#f72585;--accent5:#7b2d8b;
  --text:#dde8f8;--muted:#6b7fa3;--dim:#374461;--border:rgba(79,172,254,0.1);
  --r:14px;--r2:10px;--shadow:0 16px 48px rgba(0,0,0,.6);--font:'Cairo',sans-serif;
  --sidebar:260px;
}
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:var(--font);background:var(--bg);color:var(--text);min-height:100vh;}
::-webkit-scrollbar{width:5px;}
::-webkit-scrollbar-track{background:var(--bg);}
::-webkit-scrollbar-thumb{background:var(--accent);border-radius:3px;}

.sidebar{
  position:fixed;top:0;right:0;width:var(--sidebar);height:100vh;
  background:var(--surface);border-left:1px solid var(--border);
  display:flex;flex-direction:column;z-index:100;overflow-y:auto;
}
.sidebar-brand{padding:22px 20px;border-bottom:1px solid var(--border);display:flex;align-items:center;gap:12px;}
.brand-icon{width:42px;height:42px;border-radius:12px;background:linear-gradient(135deg,var(--accent),var(--accent5));display:flex;align-items:center;justify-content:center;font-size:18px;box-shadow:0 4px 14px rgba(79,172,254,.3);}

.children-tabs{padding:12px;border-bottom:1px solid var(--border);}
.child-tab{
  display:flex;align-items:center;gap:10px;padding:10px 12px;border-radius:10px;
  cursor:pointer;transition:all .2s;margin-bottom:4px;border:2px solid transparent;
}
.child-tab:hover{background:rgba(79,172,254,.06);}
.child-tab.active{background:rgba(79,172,254,.1);border-color:rgba(79,172,254,.2);}
.child-tab img{width:38px;height:38px;border-radius:10px;}
.child-tab-info h4{font-size:13px;font-weight:700;margin-bottom:2px;}
.child-tab-info p{font-size:11px;color:var(--muted);}
.child-score{font-size:14px;font-weight:900;color:var(--accent);margin-right:auto;}

.nav-section{font-size:10px;font-weight:700;color:var(--dim);text-transform:uppercase;letter-spacing:2px;padding:12px 16px 4px;}
.nav-link{display:flex;align-items:center;gap:10px;padding:10px 14px;margin:1px 8px;border-radius:var(--r2);color:var(--muted);font-size:13px;font-weight:600;text-decoration:none;transition:all .2s;}
.nav-link:hover,.nav-link.active{background:rgba(79,172,254,.08);color:var(--text);}
.nav-link.active{color:var(--accent);box-shadow:inset 3px 0 0 var(--accent);}
.nav-link i{width:18px;text-align:center;}

.main{margin-right:var(--sidebar);min-height:100vh;display:flex;flex-direction:column;}
.topbar{height:64px;background:rgba(10,14,25,.9);backdrop-filter:blur(10px);border-bottom:1px solid var(--border);padding:0 24px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:50;}
.content{padding:24px;flex:1;}

.card{background:var(--surface);border:1px solid var(--border);border-radius:var(--r);overflow:hidden;}
.card-hd{padding:16px 20px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;}
.card-title{font-size:14px;font-weight:700;display:flex;align-items:center;gap:8px;}
.card-title i{color:var(--accent);}
.card-bd{padding:20px;}

.stats-row{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:20px;}
.stat-card{background:var(--surface);border:1px solid var(--border);border-radius:var(--r);padding:18px;transition:transform .2s;}
.stat-card:hover{transform:translateY(-2px);}
.stat-icon{width:42px;height:42px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:18px;margin-bottom:12px;}
.stat-val{font-size:28px;font-weight:900;margin-bottom:2px;}
.stat-lbl{font-size:12px;color:var(--muted);font-weight:600;}

.g2{display:grid;grid-template-columns:1fr 1fr;gap:18px;margin-bottom:18px;}
.g3{display:grid;grid-template-columns:2fr 1fr;gap:18px;margin-bottom:18px;}

.tbl{width:100%;border-collapse:collapse;}
.tbl th{padding:10px 14px;text-align:right;font-size:11px;font-weight:700;color:var(--dim);letter-spacing:1px;border-bottom:1px solid var(--border);background:var(--surface2);text-transform:uppercase;}
.tbl td{padding:12px 14px;font-size:13px;border-bottom:1px solid rgba(255,255,255,.03);}
.tbl tr:hover td{background:rgba(79,172,254,.03);}
.tbl tr:last-child td{border-bottom:none;}

.pill{padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700;display:inline-flex;align-items:center;gap:4px;}
.pill-g{background:rgba(56,239,125,.1);color:var(--accent3);}
.pill-r{background:rgba(247,37,133,.1);color:var(--accent4);}
.pill-b{background:rgba(79,172,254,.12);color:var(--accent);}
.pill-y{background:rgba(247,127,0,.1);color:var(--accent2);}

.chart-h240{position:relative;height:240px;}
.chart-h200{position:relative;height:200px;}

.btn{padding:8px 16px;border-radius:9px;font-family:var(--font);font-size:13px;font-weight:700;cursor:pointer;border:none;display:inline-flex;align-items:center;gap:7px;transition:all .2s;}
.btn-prim{background:linear-gradient(135deg,var(--accent),#007cf0);color:#fff;box-shadow:0 4px 14px rgba(79,172,254,.3);}
.btn-prim:hover{transform:translateY(-1px);}
.btn-ghost{background:transparent;color:var(--muted);border:1px solid var(--border);}
.btn-ghost:hover{background:var(--surface2);color:var(--text);}
.btn-sm{padding:5px 12px;font-size:12px;}

.alert-box{padding:14px 18px;border-radius:10px;display:flex;align-items:flex-start;gap:12px;margin-bottom:12px;}
.alert-warn{background:rgba(247,127,0,.08);border:1px solid rgba(247,127,0,.2);}
.alert-danger{background:rgba(247,37,133,.08);border:1px solid rgba(247,37,133,.2);}
.alert-info{background:rgba(79,172,254,.08);border:1px solid rgba(79,172,254,.2);}

.icon-btn{width:38px;height:38px;border-radius:9px;background:var(--surface2);border:1px solid var(--border);display:flex;align-items:center;justify-content:center;cursor:pointer;transition:all .2s;color:var(--muted);font-size:14px;position:relative;}
.icon-btn:hover{background:var(--accent);color:#fff;border-color:transparent;}
.dot{position:absolute;top:-3px;left:-3px;width:14px;height:14px;border-radius:50%;background:var(--accent4);color:#fff;font-size:8px;font-weight:700;display:flex;align-items:center;justify-content:center;border:2px solid var(--bg);}

@media(max-width:900px){.stats-row,.g2,.g3{grid-template-columns:1fr 1fr;}}
@media(max-width:600px){.stats-row,.g2,.g3{grid-template-columns:1fr;}.main{margin-right:0;}.sidebar{display:none;}}
</style>
@stack('styles')
</head>
<body>

<aside class="sidebar">
  <div class="sidebar-brand">
    <div class="brand-icon">👨‍👩‍👦</div>
    <div>
      <h2 style="font-size:15px;font-weight:800;">EduCenter</h2>
      <span style="font-size:11px;color:var(--muted);">بوابة ولي الأمر</span>
    </div>
  </div>

  <!-- Children tabs -->
  <div class="children-tabs">
    <div style="font-size:11px;color:var(--dim);font-weight:700;margin-bottom:8px;">أبنائي</div>
    @foreach($children as $child)
    <div class="child-tab {{ $activeChild->id === $child->id ? 'active' : '' }}"
      onclick="window.location='{{ route('parent.student.detail', $child) }}'">
      <img src="https://ui-avatars.com/api/?name={{ urlencode($child->name) }}&background=4facfe&color=fff&size=38" alt="">
      <div class="child-tab-info">
        <h4>{{ $child->name }}</h4>
        <p>{{ $child->profile?->batch?->name ?? 'بدون دفعة' }}</p>
      </div>
      <div class="child-score">{{ round($child->avg_score ?? 0) }}%</div>
    </div>
    @endforeach
  </div>

  <nav style="flex:1;">
    <div class="nav-section">المتابعة</div>
    <a href="{{ route('parent.dashboard') }}" class="nav-link {{ request()->routeIs('parent.dashboard') ? 'active' : '' }}">
      <i class="fas fa-chart-line"></i> نظرة عامة
    </a>
    <a href="#attendance" class="nav-link"><i class="fas fa-calendar-check"></i> الحضور</a>
    <a href="#grades" class="nav-link"><i class="fas fa-chart-bar"></i> الدرجات</a>
    <a href="#alerts" class="nav-link"><i class="fas fa-bell"></i> التنبيهات</a>

    <div class="nav-section">التقارير</div>
    <a href="{{ route('parent.report', $activeChild) }}" class="nav-link"><i class="fas fa-file-pdf"></i> التقرير الشهري</a>
  </nav>

  <div style="padding:14px 12px;border-top:1px solid var(--border);">
    <div style="display:flex;align-items:center;justify-content:space-between;padding:10px 12px;background:var(--surface2);border-radius:10px;">
      <div style="font-size:12px;font-weight:600;">{{ auth()->user()->name }}</div>
      <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button style="background:none;border:none;cursor:pointer;color:var(--muted);font-size:15px;"><i class="fas fa-sign-out-alt"></i></button>
      </form>
    </div>
  </div>
</aside>

<div class="main">
  <header class="topbar">
    <div style="font-size:18px;font-weight:800;">@yield('page-title','لوحة المتابعة')</div>
    <div style="display:flex;align-items:center;gap:10px;">
      <button class="btn btn-prim btn-sm" onclick="window.open('{{ route('parent.report', $activeChild) }}','_blank')">
        <i class="fas fa-download"></i> تقرير PDF
      </button>
      <div class="icon-btn">
        <i class="fas fa-bell"></i>
        @if(($unreadAlerts ?? 0) > 0)<span class="dot">{{ $unreadAlerts }}</span>@endif
      </div>
    </div>
  </header>

  <main class="content">
    @yield('content')
  </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
Chart.defaults.color='#6b7fa3';
Chart.defaults.borderColor='rgba(79,172,254,0.07)';
Chart.defaults.font.family="'Cairo',sans-serif";
</script>
@stack('scripts')
</body>
</html>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>تسجيل الدخول | EduCenter Pro</title>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
  * { margin:0; padding:0; box-sizing:border-box; }
  body {
    font-family:'Cairo',sans-serif;
    background:#0f1224;
    color:#e8ecf4;
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    position:relative;
    overflow-x:hidden;
    overflow-y:auto;
    padding:60px 20px;
  }
  
  @media(max-height:800px) {
    body {
      padding:30px 20px;
      align-items:flex-start;
    }
  }

  /* Animated background */
  .bg-orbs { position:fixed;inset:0;pointer-events:none;z-index:0; }
  .orb {
    position:absolute;border-radius:50%;filter:blur(80px);opacity:.12;
    animation:float 8s ease-in-out infinite;
  }
  .orb-1 { width:500px;height:500px;background:#6c63ff;top:-100px;right:-100px;animation-delay:0s; }
  .orb-2 { width:400px;height:400px;background:#ff6584;bottom:-100px;left:-100px;animation-delay:-3s; }
  .orb-3 { width:300px;height:300px;background:#43e97b;top:50%;left:50%;animation-delay:-6s; }
  @keyframes float { 0%,100%{transform:translateY(0) scale(1)} 50%{transform:translateY(-30px) scale(1.05)} }

  /* Card */
  .auth-card {
    position:relative;z-index:10;
    background:rgba(26,31,58,0.95);
    backdrop-filter:blur(20px);
    border:1px solid rgba(108,99,255,0.25);
    border-radius:24px;
    padding:44px 40px;
    width:95%;
    max-width:500px;
    box-shadow:0 20px 60px rgba(0,0,0,0.6), 0 0 0 1px rgba(255,255,255,0.05) inset;
    margin:auto;
    max-height:none;
    overflow:visible;
  }
  
  /* Custom scrollbar for card if needed */
  .auth-card::-webkit-scrollbar {
    width:6px;
  }
  .auth-card::-webkit-scrollbar-track {
    background:rgba(0,0,0,0.2);
    border-radius:3px;
  }
  .auth-card::-webkit-scrollbar-thumb {
    background:rgba(108,99,255,0.5);
    border-radius:3px;
  }
  .auth-card::-webkit-scrollbar-thumb:hover {
    background:rgba(108,99,255,0.7);
  }
  
  /* Tablet and up */
  @media(min-width:768px) {
    .auth-card {
      width:85%;
      max-width:550px;
      padding:48px 44px;
    }
  }
  
  /* Desktop */
  @media(min-width:1024px) {
    .auth-card {
      width:75%;
      max-width:650px;
      padding:56px 52px;
    }
    .auth-logo .icon {
      width:72px;
      height:72px;
      font-size:34px;
    }
    .auth-logo h1 { font-size:26px; }
    .form-input { font-size:15px; }
  }
  
  /* Large Desktop */
  @media(min-width:1440px) {
    .auth-card {
      width:65%;
      max-width:800px;
      padding:64px 60px;
    }
    .auth-logo .icon {
      width:80px;
      height:80px;
      font-size:38px;
      margin-bottom:16px;
    }
    .auth-logo h1 { font-size:32px; margin-bottom:6px; }
    .auth-logo p { font-size:17px; }
    .form-input { font-size:16px; padding:15px 44px 15px 18px; }
    .form-label { font-size:14px; margin-bottom:10px; }
    .submit-btn { padding:17px; font-size:17px; }
    .tab-switcher { padding:6px; margin-bottom:32px; }
    .tab-btn { padding:13px; font-size:16px; }
  }
  
  /* Extra Large Desktop */
  @media(min-width:1920px) {
    .auth-card {
      width:55%;
      max-width:950px;
      padding:72px 68px;
    }
    .auth-logo .icon {
      width:90px;
      height:90px;
      font-size:42px;
      margin-bottom:20px;
    }
    .auth-logo h1 { font-size:36px; margin-bottom:8px; }
    .auth-logo p { font-size:19px; }
    .form-input { font-size:17px; padding:17px 46px 17px 20px; }
    .form-label { font-size:15px; margin-bottom:11px; }
    .submit-btn { padding:19px; font-size:18px; }
    .tab-switcher { padding:7px; margin-bottom:36px; }
    .tab-btn { padding:15px; font-size:17px; }
    .role-label { padding:18px 12px; font-size:15px; }
    .role-label i { font-size:26px; }
  }
  
  /* Ultra Wide */
  @media(min-width:2560px) {
    .auth-card {
      width:50%;
      max-width:1100px;
      padding:80px 76px;
    }
    .auth-logo .icon {
      width:100px;
      height:100px;
      font-size:48px;
      margin-bottom:24px;
    }
    .auth-logo h1 { font-size:40px; margin-bottom:10px; }
    .auth-logo p { font-size:21px; }
    .form-input { font-size:18px; padding:19px 48px 19px 22px; }
    .form-label { font-size:16px; margin-bottom:12px; }
    .submit-btn { padding:21px; font-size:19px; }
    .tab-switcher { padding:8px; margin-bottom:40px; }
    .tab-btn { padding:17px; font-size:18px; }
    .role-label { padding:20px 14px; font-size:16px; }
    .role-label i { font-size:28px; }
  }

  .auth-logo {
    text-align:center;margin-bottom:32px;
  }
  .auth-logo .icon {
    width:64px;height:64px;border-radius:18px;
    background:linear-gradient(135deg,#6c63ff,#ff6584);
    display:inline-flex;align-items:center;justify-content:center;
    font-size:28px;margin-bottom:14px;
    box-shadow:0 8px 25px rgba(108,99,255,.4);
  }
  .auth-logo h1 { font-size:24px;font-weight:800;margin-bottom:4px; }
  .auth-logo p  { font-size:14px;color:#8892b0; }

  .tab-switcher {
    display:flex;background:#161b35;border-radius:12px;padding:4px;margin-bottom:28px;
  }
  .tab-btn {
    flex:1;padding:10px;border-radius:9px;border:none;background:none;
    font-family:'Cairo',sans-serif;font-size:14px;font-weight:600;
    cursor:pointer;color:#8892b0;transition:all .3s;
    position:relative;
  }
  .tab-btn.active { 
    background:linear-gradient(135deg,#6c63ff,#8b85ff);
    color:#fff;
    box-shadow:0 4px 12px rgba(108,99,255,.35);
  }
  .tab-btn:not(.active):hover {
    color:#a29bfe;
    background:rgba(108,99,255,0.1);
  }

  .form-group { margin-bottom:18px; }
  .form-label { display:block;font-size:13px;font-weight:600;color:#8892b0;margin-bottom:8px; }
  .input-wrap { position:relative; }
  .input-wrap i { position:absolute;top:50%;right:14px;transform:translateY(-50%);color:#4a5568;font-size:14px; }
  .form-input {
    width:100%;padding:12px 40px 12px 14px;border-radius:10px;
    background:#161b35;border:1px solid rgba(108,99,255,.15);
    color:#e8ecf4;font-family:'Cairo',sans-serif;font-size:14px;
    transition:all .2s;
  }
  .form-input:focus { 
    outline:none;
    border-color:#6c63ff;
    box-shadow:0 0 0 3px rgba(108,99,255,.15);
    background:#1a1f3a;
  }
  .form-input::placeholder {
    color:#4a5568;
  }

  .role-select {
    display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-bottom:18px;
  }
  .role-opt { display:none; }
  .role-label {
    display:flex;flex-direction:column;align-items:center;gap:6px;
    padding:12px 8px;border-radius:10px;border:1px solid rgba(108,99,255,.15);
    cursor:pointer;font-size:12px;font-weight:700;color:#8892b0;
    transition:all .3s;text-align:center;
    background:rgba(22,27,53,0.5);
  }
  .role-label:hover {
    border-color:rgba(108,99,255,.4);
    background:rgba(108,99,255,.08);
    transform:translateY(-2px);
  }
  .role-label i { font-size:20px; transition:transform .3s; }
  .role-opt:checked + .role-label {
    background:rgba(108,99,255,.15);
    border-color:#6c63ff;
    color:#a29bfe;
    box-shadow:0 4px 12px rgba(108,99,255,.25);
  }
  .role-opt:checked + .role-label i {
    transform:scale(1.1);
  }

  .submit-btn {
    width:100%;padding:14px;border-radius:12px;border:none;
    background:linear-gradient(135deg,#6c63ff,#8b85ff);
    color:#fff;font-family:'Cairo',sans-serif;font-size:15px;font-weight:800;
    cursor:pointer;transition:all .2s;
    box-shadow:0 4px 20px rgba(108,99,255,.4);
    position:relative;
    overflow:hidden;
  }
  .submit-btn:hover { 
    transform:translateY(-2px);
    box-shadow:0 6px 25px rgba(108,99,255,.6);
  }
  .submit-btn:active {
    transform:translateY(0);
  }
  .submit-btn::before {
    content:'';
    position:absolute;
    top:0;left:-100%;
    width:100%;height:100%;
    background:linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition:left 0.5s;
  }
  .submit-btn:hover::before {
    left:100%;
  }

  .divider {
    display:flex;align-items:center;gap:12px;margin:20px 0;
    color:#4a5568;font-size:13px;
  }
  .divider::before,.divider::after {
    content:'';flex:1;height:1px;background:rgba(108,99,255,.1);
  }

  .alert-error {
    background:rgba(255,101,132,.1);border:1px solid rgba(255,101,132,.3);
    border-radius:10px;padding:12px 16px;margin-bottom:18px;
    font-size:13px;color:#ff6584;
  }

  .tab-content { display:none; }
  .tab-content.active { display:block; }
</style>
</head>
<body>
<div class="bg-orbs">
  <div class="orb orb-1"></div>
  <div class="orb orb-2"></div>
  <div class="orb orb-3"></div>
</div>

<div class="auth-card">
  <div class="auth-logo">
    <div class="icon">🎓</div>
    <h1>EduCenter Pro</h1>
    <p>منصة التعليم والمتابعة المتكاملة</p>
  </div>

  <div class="tab-switcher">
    <button class="tab-btn active" onclick="switchTab('login')">تسجيل الدخول</button>
    <button class="tab-btn" onclick="switchTab('register')">حساب جديد</button>
  </div>

  @if(session('error'))
  <div class="alert-error"><i class="fas fa-exclamation-circle" style="margin-left:8px;"></i>{{ session('error') }}</div>
  @endif

  <!-- LOGIN -->
  <div class="tab-content active" id="tab-login">
    <form action="{{ route('login.post') }}" method="POST">
      @csrf
      <div class="form-group">
        <label class="form-label">البريد الإلكتروني أو الهاتف</label>
        <div class="input-wrap">
          <i class="fas fa-envelope"></i>
          <input type="text" name="login" class="form-input" required placeholder="email@example.com أو 01xxxxxxxxx">
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">كلمة المرور</label>
        <div class="input-wrap">
          <i class="fas fa-lock" id="passIcon" style="cursor:pointer;" onclick="togglePass()"></i>
          <input type="password" name="password" id="passInput" class="form-input" required placeholder="كلمة المرور">
        </div>
      </div>
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
        <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:13px;">
          <input type="checkbox" name="remember" style="accent-color:#6c63ff;"> تذكرني
        </label>
        <a href="#" style="font-size:13px;color:#6c63ff;font-weight:600;">نسيت كلمة المرور؟</a>
      </div>
      <button type="submit" class="submit-btn"><i class="fas fa-sign-in-alt" style="margin-left:8px;"></i>دخول</button>
    </form>
  </div>

  <!-- REGISTER -->
  <div class="tab-content" id="tab-register">
    <form action="{{ route('register.post') }}" method="POST">
      @csrf
      <div class="form-group">
        <label class="form-label">نوع الحساب</label>
        <div class="role-select">
          <div>
            <input type="radio" name="role" value="student" id="r-student" class="role-opt" checked>
            <label for="r-student" class="role-label"><i class="fas fa-user-graduate"></i>طالب</label>
          </div>
          <div>
            <input type="radio" name="role" value="parent" id="r-parent" class="role-opt">
            <label for="r-parent" class="role-label"><i class="fas fa-users"></i>ولي أمر</label>
          </div>
          <div>
            <input type="radio" name="role" value="teacher" id="r-teacher" class="role-opt">
            <label for="r-teacher" class="role-label"><i class="fas fa-chalkboard-teacher"></i>مدرس</label>
          </div>
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">الاسم الكامل *</label>
        <div class="input-wrap">
          <i class="fas fa-user"></i>
          <input type="text" name="name" class="form-input" required placeholder="الاسم بالكامل">
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">رقم الهاتف *</label>
        <div class="input-wrap">
          <i class="fas fa-phone"></i>
          <input type="tel" name="phone" class="form-input" required placeholder="01xxxxxxxxx">
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">البريد الإلكتروني</label>
        <div class="input-wrap">
          <i class="fas fa-envelope"></i>
          <input type="email" name="email" class="form-input" placeholder="اختياري">
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">كلمة المرور *</label>
        <div class="input-wrap">
          <i class="fas fa-lock"></i>
          <input type="password" name="password" class="form-input" required placeholder="8 أحرف على الأقل">
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">تأكيد كلمة المرور *</label>
        <div class="input-wrap">
          <i class="fas fa-lock"></i>
          <input type="password" name="password_confirmation" class="form-input" required placeholder="أعد كتابة كلمة المرور">
        </div>
      </div>
      <button type="submit" class="submit-btn"><i class="fas fa-user-plus" style="margin-left:8px;"></i>إنشاء الحساب</button>
    </form>
  </div>
</div>

<script>
function switchTab(tab) {
  document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('active'));
  document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
  document.getElementById('tab-'+tab).classList.add('active');
  event.currentTarget.classList.add('active');
}
function togglePass() {
  const inp = document.getElementById('passInput');
  inp.type = inp.type === 'password' ? 'text' : 'password';
}
</script>
</body>
</html>

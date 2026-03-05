@extends('layouts.admin')
@section('title', 'بحث عن طالب')
@section('page-title', 'البحث السريع')

@section('content')
<div style="margin-bottom:24px;">
  <a href="{{ route('admin.secretary.index') }}" class="btn btn-ghost">
    <i class="fas fa-arrow-right"></i> رجوع للوحة السكرتارية
  </a>
</div>

<div class="card">
  <div class="card-header">
    <h3 class="card-title"><i class="fas fa-search"></i> بحث عن طالب</h3>
  </div>
  <div class="card-body">
    <form method="GET" action="{{ route('admin.secretary.search') }}">
      <div style="display:flex;gap:12px;margin-bottom:24px;">
        <input type="text" name="q" class="form-input" placeholder="ابحث بالاسم أو البريد الإلكتروني..." 
          value="{{ $query ?? '' }}" style="flex:1;" autofocus>
        <button type="submit" class="btn btn-primary">
          <i class="fas fa-search"></i> بحث
        </button>
      </div>
    </form>

    @if(isset($students))
      @if($students->count() > 0)
      <div style="display:grid;gap:16px;">
        @foreach($students as $student)
        <div class="card" style="border:1px solid var(--border);">
          <div class="card-body">
            <div style="display:flex;gap:20px;align-items:start;">
              <!-- Student Avatar -->
              <img src="https://ui-avatars.com/api/?name={{ urlencode($student->name) }}&background=6c63ff&color=fff&size=80" 
                style="width:80px;height:80px;border-radius:12px;" alt="">
              
              <!-- Student Info -->
              <div style="flex:1;">
                <h3 style="font-size:18px;font-weight:700;margin-bottom:8px;">{{ $student->name }}</h3>
                
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:12px;margin-bottom:16px;">
                  <div>
                    <div style="font-size:11px;color:var(--text-muted);margin-bottom:4px;">البريد الإلكتروني</div>
                    <div style="font-size:13px;font-weight:600;">{{ $student->email }}</div>
                  </div>
                  
                  <div>
                    <div style="font-size:11px;color:var(--text-muted);margin-bottom:4px;">الدفعة</div>
                    <div style="font-size:13px;font-weight:600;">{{ $student->profile?->batch?->name ?? 'غير محدد' }}</div>
                  </div>
                  
                  <div>
                    <div style="font-size:11px;color:var(--text-muted);margin-bottom:4px;">النوع</div>
                    <div style="font-size:13px;font-weight:600;">
                      {{ $student->profile?->type == 'online' ? 'أونلاين' : 'حضوري' }}
                    </div>
                  </div>
                  
                  <div>
                    <div style="font-size:11px;color:var(--text-muted);margin-bottom:4px;">حالة الاشتراك</div>
                    <div>
                      @if($student->activeSubscription)
                      <span class="badge-pill badge-green">نشط</span>
                      @else
                      <span class="badge-pill badge-red">غير نشط</span>
                      @endif
                    </div>
                  </div>
                </div>

                <!-- Subscription Details -->
                @if($student->activeSubscription)
                <div style="padding:12px;background:var(--surface-2);border-radius:8px;margin-bottom:12px;">
                  <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;">
                    <div>
                      <strong style="font-size:13px;">{{ $student->activeSubscription->package->name }}</strong>
                      <div style="font-size:11px;color:var(--text-muted);">
                        ينتهي في {{ $student->activeSubscription->ends_at->format('Y-m-d') }}
                        ({{ $student->activeSubscription->ends_at->diffForHumans() }})
                      </div>
                    </div>
                    <div style="font-size:13px;font-weight:700;color:#6c63ff;">
                      {{ number_format($student->activeSubscription->amount_paid, 2) }} جنيه
                    </div>
                  </div>
                </div>
                @endif

                <!-- Quick Actions -->
                <div style="display:flex;gap:8px;flex-wrap:wrap;">
                  <a href="{{ route('admin.students.show', $student) }}" class="btn btn-sm btn-primary">
                    <i class="fas fa-eye"></i> عرض الملف
                  </a>
                  
                  <a href="{{ route('admin.students.edit', $student) }}" class="btn btn-sm btn-ghost">
                    <i class="fas fa-edit"></i> تعديل
                  </a>
                  
                  @if($student->activeSubscription)
                  <a href="{{ route('admin.subscriptions.edit', $student->activeSubscription) }}" class="btn btn-sm btn-success">
                    <i class="fas fa-credit-card"></i> إدارة الاشتراك
                  </a>
                  @else
                  <a href="{{ route('admin.subscriptions.create') }}?student={{ $student->id }}" class="btn btn-sm btn-warning">
                    <i class="fas fa-plus"></i> إضافة اشتراك
                  </a>
                  @endif
                  
                  <button type="button" class="btn btn-sm btn-info" onclick="showAttendance({{ $student->id }})">
                    <i class="fas fa-calendar-check"></i> الحضور
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
        @endforeach
      </div>
      @else
      <div style="text-align:center;padding:60px;">
        <i class="fas fa-search" style="font-size:48px;color:var(--text-muted);opacity:0.3;margin-bottom:16px;"></i>
        <p style="color:var(--text-muted);">لم يتم العثور على نتائج للبحث "{{ $query }}"</p>
        <p style="font-size:13px;color:var(--text-dim);margin-top:8px;">جرب البحث باسم مختلف أو بريد إلكتروني</p>
      </div>
      @endif
    @else
    <div style="text-align:center;padding:60px;">
      <i class="fas fa-search" style="font-size:64px;color:var(--text-muted);opacity:0.2;margin-bottom:16px;"></i>
      <p style="color:var(--text-muted);font-size:16px;">ابدأ البحث عن طالب</p>
      <p style="font-size:13px;color:var(--text-dim);margin-top:8px;">يمكنك البحث بالاسم أو البريد الإلكتروني</p>
    </div>
    @endif
  </div>
</div>

<!-- Quick Stats -->
@if(isset($students) && $students->count() > 0)
<div class="g3" style="margin-top:24px;">
  <div class="card">
    <div class="card-body" style="text-align:center;">
      <div style="font-size:36px;font-weight:900;color:#6c63ff;margin-bottom:8px;">
        {{ $students->count() }}
      </div>
      <div style="font-size:13px;color:var(--text-muted);">نتائج البحث</div>
    </div>
  </div>
  
  <div class="card">
    <div class="card-body" style="text-align:center;">
      <div style="font-size:36px;font-weight:900;color:#43e97b;margin-bottom:8px;">
        {{ $students->filter(fn($s) => $s->activeSubscription)->count() }}
      </div>
      <div style="font-size:13px;color:var(--text-muted);">اشتراك نشط</div>
    </div>
  </div>
  
  <div class="card">
    <div class="card-body" style="text-align:center;">
      <div style="font-size:36px;font-weight:900;color:#fa709a;margin-bottom:8px;">
        {{ $students->filter(fn($s) => !$s->activeSubscription)->count() }}
      </div>
      <div style="font-size:13px;color:var(--text-muted);">بدون اشتراك</div>
    </div>
  </div>
</div>
@endif

<script>
function showAttendance(studentId) {
  // This would open a modal or redirect to attendance page
  window.location.href = `{{ route('admin.attendance.index') }}?student=${studentId}`;
}
</script>
@endsection

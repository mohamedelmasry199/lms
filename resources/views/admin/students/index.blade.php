@extends('layouts.admin')
@section('title', 'إدارة الطلاب')
@section('page-title', 'الطلاب')
@section('breadcrumb', 'الرئيسية / الطلاب')

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;">
  <div>
    <h2 style="font-size:24px;font-weight:900;margin-bottom:4px;">إدارة الطلاب</h2>
    <p style="color:var(--text-muted);font-size:14px;">إجمالي {{ $students->total() }} طالب</p>
  </div>
  <div style="display:flex;gap:10px;">
    <a href="{{ route('admin.students.export') }}" class="btn btn-ghost btn-sm">
      <i class="fas fa-download"></i> تصدير Excel
    </a>
    <a href="{{ route('admin.students.create') }}" class="btn btn-primary">
      <i class="fas fa-plus"></i> إضافة طالب
    </a>
  </div>
</div>

<!-- Filters -->
<div class="card" style="margin-bottom:20px;">
  <div class="card-body">
    <form method="GET" style="display:grid;grid-template-columns:repeat(4,1fr) auto;gap:12px;align-items:end;">
      <div class="form-group" style="margin:0;">
        <label class="form-label">البحث</label>
        <input type="text" name="search" class="form-input" placeholder="اسم أو بريد..." value="{{ request('search') }}">
      </div>
      <div class="form-group" style="margin:0;">
        <label class="form-label">الدفعة</label>
        <select name="batch" class="form-select">
          <option value="">الكل</option>
          @foreach($batches as $batch)
          <option value="{{ $batch->id }}" {{ request('batch') == $batch->id ? 'selected' : '' }}>{{ $batch->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="form-group" style="margin:0;">
        <label class="form-label">النوع</label>
        <select name="type" class="form-select">
          <option value="">الكل</option>
          <option value="online" {{ request('type') == 'online' ? 'selected' : '' }}>أونلاين</option>
          <option value="center" {{ request('type') == 'center' ? 'selected' : '' }}>سنتر</option>
        </select>
      </div>
      <div class="form-group" style="margin:0;">
        <label class="form-label">الحالة</label>
        <select name="status" class="form-select">
          <option value="">الكل</option>
          <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>نشط</option>
          <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>غير نشط</option>
        </select>
      </div>
      <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> بحث</button>
    </form>
  </div>
</div>

<!-- Table -->
<div class="card">
  <div class="card-body" style="padding:0;">
    <table class="data-table">
      <thead>
        <tr>
          <th>الطالب</th>
          <th>الدفعة</th>
          <th>النوع</th>
          <th>ولي الأمر</th>
          <th>المعدل</th>
          <th>الحضور</th>
          <th>الحالة</th>
          <th>الإجراءات</th>
        </tr>
      </thead>
      <tbody>
        @forelse($students as $student)
        <tr>
          <td>
            <div style="display:flex;align-items:center;gap:10px;">
              <img src="https://ui-avatars.com/api/?name={{ urlencode($student->name) }}&background=6c63ff&color=fff&size=34" class="avatar" alt="">
              <div>
                <div style="font-weight:700;font-size:13px;">{{ $student->name }}</div>
                <div style="font-size:11px;color:var(--text-muted);">{{ $student->email }}</div>
              </div>
            </div>
          </td>
          <td>{{ $student->profile?->batch?->name ?? '-' }}</td>
          <td><span class="badge-pill {{ $student->profile?->type === 'online' ? 'badge-blue' : 'badge-yellow' }}">{{ $student->profile?->type === 'online' ? 'أونلاين' : 'سنتر' }}</span></td>
          <td>{{ $student->profile?->parent?->name ?? '-' }}</td>
          <td><strong style="color:var(--accent);">{{ round($student->avg_score ?? 0) }}%</strong></td>
          <td>{{ round($student->attendance_rate ?? 0) }}%</td>
          <td>
            <form action="{{ route('admin.students.toggle', $student) }}" method="POST" style="display:inline;">
              @csrf @method('PATCH')
              <button type="submit" class="badge-pill {{ $student->is_active ? 'badge-green' : 'badge-red' }}" style="border:none;cursor:pointer;">
                {{ $student->is_active ? 'نشط' : 'معطل' }}
              </button>
            </form>
          </td>
          <td>
            <div style="display:flex;gap:6px;">
              <a href="{{ route('admin.students.show', $student) }}" class="btn btn-ghost btn-sm" title="عرض"><i class="fas fa-eye"></i></a>
              <a href="{{ route('admin.students.edit', $student) }}" class="btn btn-ghost btn-sm" title="تعديل"><i class="fas fa-edit"></i></a>
              <a href="{{ route('admin.students.report', $student) }}" class="btn btn-ghost btn-sm" title="تقرير"><i class="fas fa-file-pdf"></i></a>
            </div>
          </td>
        </tr>
        @empty
        <tr><td colspan="8" style="text-align:center;padding:40px;color:var(--text-muted);">لا توجد بيانات</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<div style="margin-top:20px;">
  {{ $students->links('pagination.custom') }}
</div>
@endsection

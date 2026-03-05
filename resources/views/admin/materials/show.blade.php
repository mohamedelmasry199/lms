@extends('layouts.admin')

@section('title', 'عرض المادة')

@section('content')
<div class="container-fluid px-4 py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">{{ $material->title }}</h2>
            <p class="text-muted mb-0">
                <i class="fas fa-layer-group me-2"></i>{{ $material->lesson->batch->name ?? 'غير محدد' }}
            </p>
        </div>
        <div>
            <a href="{{ route('admin.materials.edit', $material) }}" class="btn btn-primary">
                <i class="fas fa-edit me-2"></i>تعديل
            </a>
            <a href="{{ route('admin.materials.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-right me-2"></i>رجوع
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Material Info -->
        <div class="col-lg-8">
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="card-title mb-3">
                        <i class="fas fa-info-circle me-2"></i>معلومات المادة
                    </h5>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p class="mb-2"><strong>العنوان:</strong></p>
                            <p class="text-muted">{{ $material->title }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-2"><strong>الدفعة:</strong></p>
                            <p class="text-muted">{{ $material->lesson->batch->name ?? 'غير محدد' }}</p>
                        </div>
                    </div>

                    @if($material->description)
                    <div class="mb-3">
                        <p class="mb-2"><strong>الوصف:</strong></p>
                        <p class="text-muted">{{ $material->description }}</p>
                    </div>
                    @endif

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p class="mb-2"><strong>الحالة:</strong></p>
                            <span class="badge {{ $material->is_public ? 'bg-success' : 'bg-secondary' }}">
                                {{ $material->is_public ? 'عام' : 'خاص' }}
                            </span>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-2"><strong>تاريخ الإضافة:</strong></p>
                            <p class="text-muted">{{ $material->created_at->format('Y-m-d') }}</p>
                        </div>
                    </div>

                    @if($material->file_path)
                    <div class="mb-3">
                        <p class="mb-2"><strong>الملف:</strong></p>
                        <a href="{{ $material->file_url }}" target="_blank" class="btn btn-outline-primary">
                            <i class="fas fa-file-pdf me-2"></i>عرض الملف
                        </a>
                        <a href="{{ $material->file_url }}" download class="btn btn-outline-secondary">
                            <i class="fas fa-download me-2"></i>تحميل
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Stats -->
        <div class="col-lg-4">
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="card-title mb-3">
                        <i class="fas fa-chart-bar me-2"></i>الإحصائيات
                    </h5>
                    
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                        <div>
                            <i class="fas fa-eye text-primary me-2"></i>
                            <span>المشاهدات</span>
                        </div>
                        <strong>{{ $material->views_count ?? 0 }}</strong>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                        <div>
                            <i class="fas fa-download text-success me-2"></i>
                            <span>التحميلات</span>
                        </div>
                        <strong>{{ $material->downloads_count ?? 0 }}</strong>
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <i class="fas fa-calendar text-info me-2"></i>
                            <span>آخر تحديث</span>
                        </div>
                        <strong>{{ $material->updated_at->diffForHumans() }}</strong>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title mb-3">
                        <i class="fas fa-cog me-2"></i>الإجراءات
                    </h5>
                    
                    <form action="{{ route('admin.materials.destroy', $material) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من الحذف؟')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger w-100">
                            <i class="fas fa-trash me-2"></i>حذف المادة
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card {
    border: none;
    border-radius: 12px;
}
.card-title {
    color: #2d3748;
    font-weight: 600;
}
</style>
@endsection

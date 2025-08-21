@extends('layouts.admin')

@section('content')
<div class="row">
    <div class="col-md-10 mx-auto">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4><i class="fas fa-flask"></i> تفاصيل طلب التحليل #{{ $labTest->id }}</h4>
                <div>
                    <a href="{{ route('admin.lab-tests.edit', $labTest) }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i> تعديل
                    </a>
                </div>
            </div>
            <div class="card-body">
                {{-- قسم معلومات المريض والطبيب (لا تغيير هنا) --}}
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h5><i class="fas fa-user"></i> معلومات المريض</h5>
                        <p><strong>الاسم:</strong> {{ $labTest->appointment->patient->user->name }}</p>
                        <p><strong>رقم الهاتف:</strong> {{ $labTest->appointment->patient->phone }}</p>
                    </div>
                    <div class="col-md-6">
                        <h5><i class="fas fa-user-md"></i> معلومات الطبيب</h5>
                        <p><strong>الاسم:</strong> {{ $labTest->appointment->doctor->user->name }}</p>
                        <p><strong>التخصص:</strong> {{ $labTest->appointment->doctor->specialization }}</p>
                    </div>
                </div>

                {{-- قسم معلومات التحليل والحالة (لا تغيير هنا) --}}
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h5><i class="fas fa-info-circle"></i> معلومات التحليل</h5>
                        <p><strong>نوع التحليل:</strong> 
                            @switch($labTest->test_type)
                                @case('lab') مختبر @break
                                @case('xray') أشعة @break
                                @case('mri') رنين مغناطيسي @break
                                @case('ct_scan') أشعة مقطعية @break
                                @case('ultrasound') سونار @break
                            @endswitch
                        </p>
                        <p><strong>اسم التحليل:</strong> {{ $labTest->test_name }}</p>
                        <p><strong>تاريخ الطلب:</strong> {{ $labTest->requested_at->format('Y-m-d H:i') }}</p>
                        <p><strong>تاريخ الإكمال:</strong> {{ $labTest->completed_at ? $labTest->completed_at->format('Y-m-d H:i') : '-' }}</p>
                    </div>
                    <div class="col-md-6">
                        <h5><i class="fas fa-cog"></i> الحالة</h5>
                        <p><strong>الحالة:</strong> 
                            @switch($labTest->status)
                                @case('requested') <span class="badge bg-warning">مطلوب</span> @break
                                @case('in_progress') <span class="badge bg-info">قيد التنفيذ</span> @break
                                @case('completed') <span class="badge bg-success">مكتمل</span> @break
                                @case('cancelled') <span class="badge bg-danger">ملغى</span> @break
                            @endswitch
                        </p>
                        @if($labTest->performed_by)
                            <p><strong>تم التنفيذ بواسطة:</strong> {{ $labTest->performedBy->name ?? '-' }}</p>
                        @endif
                    </div>
                </div>

                {{-- قسم الوصف والنتيجة النصية (لا تغيير هنا) --}}
                @if($labTest->description)
                    <div class="alert alert-info">
                        <h5><i class="fas fa-sticky-note"></i> الوصف</h5>
                        <p>{{ $labTest->description }}</p>
                    </div>
                @endif

                @if($labTest->result)
                    <div class="alert alert-success">
                        <h5><i class="fas fa-file-medical"></i> النتيجة النصية</h5>
                        <p>{{ $labTest->result }}</p>
                    </div>
                @endif

                {{-- ▼▼▼ الخطوة 1: استبدال عرض الملف الواحد بقائمة الملفات المتعددة ▼▼▼ --}}
                <div class="card mt-4">
                    <div class="card-header">
                        <h5><i class="fas fa-file-download"></i> ملفات النتائج المرفوعة ({{ $labTest->files->count() }})</h5>
                    </div>
                    <div class="card-body">
                        @if($labTest->files->isNotEmpty())
                            <ul class="list-group">
                                @foreach($labTest->files as $file)
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <a href="{{ Storage::url($file->file_path) }}" target="_blank">
                                            <i class="fas fa-file-alt"></i> {{ $file->original_name ?? 'ملف' }}
                                        </a>
                                        {{-- يمكنك إضافة زر حذف هنا في المستقبل --}}
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-muted mb-0">لم يتم رفع أي ملفات بعد.</p>
                        @endif
                    </div>
                </div>
                {{-- ▲▲▲▲▲▲▲▲▲▲ نهاية قسم عرض الملفات الجديد ▲▲▲▲▲▲▲▲▲▲ --}}


                {{-- ▼▼▼ الخطوة 2: تعديل نموذج الرفع لدعم الملفات المتعددة ▼▼▼ --}}
                <form action="{{ route('admin.lab-tests.uploadResult', $labTest) }}" method="POST" enctype="multipart/form-data" class="mt-4">
                    @csrf
                    <div class="card">
                        <div class="card-header">
                            <h5><i class="fas fa-upload"></i> رفع نتيجة التحليل</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label for="result_files" class="form-label">ملفات النتائج (يمكنك اختيار أكثر من ملف)</label>
                                {{-- التغييرات هنا: name="result_files[]" و multiple --}}
                                <input type="file" name="result_files[]" id="result_files" class="form-control" multiple>
                            </div>
                            <div class="mb-3">
                                <label for="result" class="form-label">النتيجة النصية</label>
                                <textarea name="result" id="result" class="form-control" rows="3">{{ old('result', $labTest->result) }}</textarea>
                            </div>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-upload"></i> رفع النتيجة
                            </button>
                        </div>
                    </div>
                </form>
                {{-- ▲▲▲▲▲▲▲▲▲▲ نهاية نموذج الرفع المعدل ▲▲▲▲▲▲▲▲▲▲ --}}

                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('admin.lab-tests.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-right"></i> رجوع
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

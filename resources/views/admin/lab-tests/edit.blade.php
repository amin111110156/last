@extends('layouts.admin')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        {{-- الفورم الرئيسي للتحديث --}}
        <form action="{{ route('admin.lab-tests.update', $labTest) }}" method="POST" enctype="multipart/form-data" id="updateLabTestForm">
            @csrf
            @method('PUT')

            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4><i class="fas fa-flask"></i> تعديل طلب التحليل #{{ $labTest->id }}</h4>
                    <a href="{{ route('admin.lab-tests.show', $labTest) }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-right"></i> رجوع إلى التفاصيل
                    </a>
                </div>
                <div class="card-body">
                    {{-- ... كل حقول التحديث تبقى كما هي بدون تغيير ... --}}
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="appointment_id" class="form-label">اختر الموعد</label>
                                <select name="appointment_id" id="appointment_id" class="form-select" required>
                                    <option value="">اختر الموعد</option>
                                    @foreach($appointments as $appointment)
                                        <option value="{{ $appointment->id }}" {{ $labTest->appointment_id == $appointment->id ? 'selected' : '' }}>
                                            #{{ $appointment->id }} - {{ $appointment->patient->user->name }} - 
                                            {{ $appointment->doctor->user->name }} - 
                                            {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('Y-m-d H:i') }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="test_type" class="form-label">نوع التحليل</label>
                        <select name="test_type" id="test_type" class="form-select" required>
                            <option value="">اختر النوع</option>
                            <option value="lab" {{ $labTest->test_type == 'lab' ? 'selected' : '' }}>مختبر</option>
                            <option value="xray" {{ $labTest->test_type == 'xray' ? 'selected' : '' }}>أشعة</option>
                            <option value="mri" {{ $labTest->test_type == 'mri' ? 'selected' : '' }}>رنين مغناطيسي</option>
                            <option value="ct_scan" {{ $labTest->test_type == 'ct_scan' ? 'selected' : '' }}>أشعة مقطعية</option>
                            <option value="ultrasound" {{ $labTest->test_type == 'ultrasound' ? 'selected' : '' }}>سونار</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="test_name" class="form-label">اسم التحليل</label>
                        <input type="text" name="test_name" id="test_name" class="form-control @error('test_name') is-invalid @enderror" 
                               value="{{ old('test_name', $labTest->test_name) }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">الوصف</label>
                        <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" 
                                  rows="3">{{ old('description', $labTest->description) }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label for="status" class="form-label">الحالة</label>
                        <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                            <option value="">اختر الحالة</option>
                            <option value="requested" {{ $labTest->status == 'requested' ? 'selected' : '' }}>مطلوب</option>
                            <option value="in_progress" {{ $labTest->status == 'in_progress' ? 'selected' : '' }}>قيد التنفيذ</option>
                            <option value="completed" {{ $labTest->status == 'completed' ? 'selected' : '' }}>مكتمل</option>
                            <option value="cancelled" {{ $labTest->status == 'cancelled' ? 'selected' : '' }}>ملغى</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="result" class="form-label">النتيجة النصية</label>
                        <textarea name="result" id="result" class="form-control @error('result') is-invalid @enderror" 
                                  rows="3">{{ old('result', $labTest->result) }}</textarea>
                    </div>
                    {{-- ... نهاية الحقول ... --}}

                    {{-- قسم إدارة الملفات (تمت إعادة كتابته بالكامل) --}}
                    <div class="card mt-4 mb-3">
                        <div class="card-header">
                            <h5><i class="fas fa-file-download"></i> ملفات النتائج الحالية</h5>
                        </div>
                        <div class="card-body">
                            @if($labTest->files->isNotEmpty())
                                <ul class="list-group">
                                    @foreach($labTest->files as $file)
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            <a href="{{ Storage::url($file->file_path) }}" target="_blank">
                                                <i class="fas fa-file-alt"></i> {{ $file->original_name ?? 'ملف' }}
                                            </a>
                                            {{-- ▼▼▼ زر الحذف الجديد الذي لا يستخدم فورم داخلي ▼▼▼ --}}
                                            <button type="button" class="btn btn-sm btn-danger delete-file-btn" 
                                                    data-url="{{ route('admin.lab-tests.files.destroy', $file->id) }}">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <p class="text-muted mb-0">لا توجد ملفات مرفوعة حاليًا.</p>
                            @endif
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="result_files" class="form-label">إضافة ملفات نتائج جديدة (اختياري)</label>
                        <input type="file" name="result_files[]" id="result_files" class="form-control" multiple>
                    </div>
                </div>

                <div class="card-footer d-flex justify-content-between">
                    <a href="{{ route('admin.lab-tests.show', $labTest) }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-right"></i> رجوع
                    </a>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save"></i> تحديث الطلب
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- فورم الحذف الخفي الذي سنستخدمه عبر JavaScript --}}
<form id="deleteFileForm" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // ابحث عن كل أزرار حذف الملفات
    const deleteButtons = document.querySelectorAll('.delete-file-btn');
    
    // لكل زر، أضف مستمع حدث
    deleteButtons.forEach(button => {
        button.addEventListener('click', function (event) {
            event.preventDefault(); // امنع السلوك الافتراضي للزر
            
            // اسأل المستخدم للتأكيد
            if (confirm('هل أنت متأكد من رغبتك في حذف هذا الملف؟')) {
                // احصل على رابط الحذف من الزر
                const deleteUrl = this.dataset.url;
                
                // احصل على الفورم الخفي
                const deleteForm = document.getElementById('deleteFileForm');
                
                // قم بتعيين رابط الحذف للفورم الخفي
                deleteForm.action = deleteUrl;
                
                // قم بإرسال الفورم الخفي
                deleteForm.submit();
            }
        });
    });
});
</script>
@endpush

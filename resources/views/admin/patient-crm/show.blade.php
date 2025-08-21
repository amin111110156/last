@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4><i class="fas fa-user"></i> ملف المريض: {{ $patient->user->name }}</h4>
                    <a href="{{ route('admin.patient-crm.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> العودة للقائمة
                    </a>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    <!-- معلومات المريض الأساسية -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header bg-primary text-white">
                                    <h5>معلومات المريض</h5>
                                </div>
                                <div class="card-body">
                                    <p><strong>الاسم:</strong> {{ $patient->user->name }}</p>
                                    <p><strong>الهاتف:</strong> {{ $patient->phone }}</p>
                                    <p><strong>تاريخ الميلاد:</strong> {{ $patient->dob ? \Carbon\Carbon::parse($patient->dob)->format('Y-m-d') : '-' }}</p>
                                    <p><strong>الجنس:</strong> {{ $patient->gender }}</p>
                                    <p><strong>العنوان:</strong> {{ $patient->address ?? '-' }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header bg-success text-white">
                                    <h5>البيانات الطبية</h5>
                                </div>
                                <div class="card-body">
                                    <p><strong>الحالات المزمنة:</strong> {{ implode(', ', $patient->chronic_conditions ?? []) }}</p>
                                    <p><strong>الحساسيات:</strong> {{ implode(', ', $patient->allergies ?? []) }}</p>
                                    <p><strong>التاريخ العائلي:</strong> {{ implode(', ', $patient->family_history ?? []) }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- المعلومات الخاصة بالـ CRM -->
                    @if($patient->crm)
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header bg-warning text-white">
                                        <h5>معلومات CRM</h5>
                                    </div>
                                    <div class="card-body">
                                        <p><strong>الطبيب المفضل:</strong> {{ $patient->crm->preferredDoctor ? $patient->crm->preferredDoctor->user->name : 'غير محدد' }}</p>
                                        <p><strong>وقت التفضيل:</strong> {{ $patient->crm->preferred_time ?? 'غير محدد' }}</p>
                                        <p><strong>الإتصال المفضل:</strong> {{ $patient->crm->communication_preferences ? implode(', ', $patient->crm->communication_preferences) : 'غير محدد' }}</p>
                                        <p><strong>الإجمالي المستهلك:</strong> {{ number_format($patient->crm->total_spent, 2) }} ج.م</p>
                                        <p><strong>نقط الولاء:</strong> {{ $patient->crm->loyalty_points }}</p>
                                        <p><strong>عدد الزيارات:</strong> {{ $patient->crm->total_visits }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header bg-info text-white">
                                        <h5>الإحصائيات</h5>
                                    </div>
                                    <div class="card-body">
                                        <p><strong>آخر زيارة:</strong> {{ $patient->crm->last_visit ? \Carbon\Carbon::parse($patient->crm->last_visit)->format('Y-m-d') : 'غير محددة' }}</p>
                                        <p><strong>الزيارة القادمة:</strong> {{ $patient->crm->next_appointment ? \Carbon\Carbon::parse($patient->crm->next_appointment)->format('Y-m-d') : 'غير محددة' }}</p>
                                        <p><strong>الحالة:</strong> 
                                            @if($patient->crm->status == 'active')
                                                <span class="badge bg-success">نشط</span>
                                            @elseif($patient->crm->status == 'inactive')
                                                <span class="badge bg-danger">غير نشط</span>
                                            @else
                                                <span class="badge bg-secondary">{{ $patient->crm->status }}</span>
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- الأزرار -->
                    <div class="d-flex gap-2">
                        <!-- ✅ تم تصحيح الرابط هنا -->
                        <a href="{{ route('admin.patient-crm.editProfile', $patient) }}" class="btn btn-primary">
                            <i class="fas fa-edit"></i> تعديل الملف
                        </a>
                        <a href="{{ route('admin.patient-crm.reminders', $patient) }}" class="btn btn-info">
                            <i class="fas fa-bell"></i> التذكيرات
                        </a>
                        <a href="{{ route('admin.patient-crm.feedback', $patient) }}" class="btn btn-warning">
                            <i class="fas fa-star"></i> التقييمات
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4><i class="fas fa-calendar-alt"></i> تفاصيل الموعد #{{ $appointment->id }}</h4>
                    <div class="btn-group">
                        <a href="{{ route('admin.appointments.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-right"></i> رجوع
                        </a>
                        <a href="{{ route('admin.appointments.edit', $appointment) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> تعديل
                        </a>
                        @if($appointment->status !== 'completed' && $appointment->status !== 'cancelled')
                            <a href="{{ route('admin.appointments.manage', $appointment) }}" class="btn btn-success">
                                <i class="fas fa-cog"></i> إدارة الحالة
                            </a>
                        @endif
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- معلومات المريض -->
                        <div class="col-md-6">
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5><i class="fas fa-user"></i> معلومات المريض</h5>
                                </div>
                                <div class="card-body">
                                    <p><strong>الاسم:</strong> {{ $appointment->patient->user->name }}</p>
                                    <p><strong>رقم الهاتف:</strong> {{ $appointment->patient->phone ?? 'غير محدد' }}</p>
                                    <p><strong>البريد الإلكتروني:</strong> {{ $appointment->patient->user->email ?? 'غير محدد' }}</p>
                                    <p><strong>العنوان:</strong> {{ $appointment->patient->address ?? 'غير محدد' }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- معلومات الطبيب -->
                        <div class="col-md-6">
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5><i class="fas fa-user-md"></i> معلومات الطبيب</h5>
                                </div>
                                <div class="card-body">
                                    <p><strong>الاسم:</strong> {{ $appointment->doctor->user->name }}</p>
                                    <p><strong>التخصص:</strong> {{ $appointment->doctor->specialization }}</p>
                                    <p><strong>رقم الهاتف:</strong> {{ $appointment->doctor->phone ?? 'غير محدد' }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- تفاصيل الموعد -->
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5><i class="fas fa-calendar-check"></i> تفاصيل الموعد</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <p><strong>تاريخ الموعد:</strong> {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('Y-m-d') }}</p>
                                            <p><strong>وقت الموعد:</strong> {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('g:i A') }}</p>
                                            <p><strong>الحالة:</strong> 
                                                @if($appointment->status === 'pending')
                                                    <span class="badge bg-warning">معلق</span>
                                                @elseif($appointment->status === 'confirmed')
                                                    <span class="badge bg-primary">مؤكد</span>
                                                @elseif($appointment->status === 'completed')
                                                    <span class="badge bg-success">مكتمل</span>
                                                @elseif($appointment->status === 'cancelled')
                                                    <span class="badge bg-danger">ملغى</span>
                                                @endif
                                            </p>
                                        </div>
                                        <div class="col-md-6">
                                            @if($appointment->service)
                                                <p><strong>الخدمة:</strong> {{ $appointment->service->name }}</p>
                                                <p><strong>السعر:</strong> {{ number_format($appointment->service->price, 2) }} ج.م</p>
                                            @else
                                                <p><strong>الخدمة:</strong> <span class="text-muted">بدون خدمة</span></p>
                                            @endif
                                            @if($appointment->notes)
                                                <p><strong>الملاحظات:</strong> {{ $appointment->notes }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- معلومات إضافية -->
                        @if($appointment->invoice || $appointment->prescription)
                        <div class="col-md-12 mt-4">
                            <div class="card">
                                <div class="card-header">
                                    <h5><i class="fas fa-info-circle"></i> معلومات إضافية</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        @if($appointment->invoice)
                                        <div class="col-md-6">
                                            <p><strong>رقم الفاتورة:</strong> #{{ $appointment->invoice->id }}</p>
                                            <p><strong>إجمالي المبلغ:</strong> {{ number_format($appointment->invoice->total_amount, 2) }} ج.م</p>
                                            <p><strong>حالة الفاتورة:</strong> 
                                                @if($appointment->invoice->status === 'paid')
                                                    <span class="badge bg-success">مدفوعة</span>
                                                @else
                                                    <span class="badge bg-warning">غير مدفوعة</span>
                                                @endif
                                            </p>
                                            <a href="{{ route('admin.invoices.show', $appointment->invoice) }}" class="btn btn-primary btn-sm">
                                                <i class="fas fa-file-invoice"></i> عرض الفاتورة
                                            </a>
                                        </div>
                                        @endif

                                        @if($appointment->prescription)
                                        <div class="col-md-6">
                                            <p><strong>الروشة الطبية:</strong> متوفرة</p>
                                            <a href="{{ route('admin.prescriptions.show', $appointment->prescription) }}" class="btn btn-info btn-sm">
                                                <i class="fas fa-prescription"></i> عرض الروشة
                                            </a>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

<style>
.card-header {
    background-color: #f8f9fa;
    border-bottom: 1px solid #dee2e6;
}

.badge {
    font-size: 0.85em;
}

.btn-group .btn {
    margin-left: 5px;
}
</style>

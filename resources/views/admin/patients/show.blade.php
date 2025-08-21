@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="fas fa-user-injured"></i> ملف المريض #{{ $patient->id }}</h2>
                <div class="btn-group">
                    <a href="{{ route('admin.patients.edit', $patient) }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i> تعديل
                    </a>
                    <a href="{{ route('admin.patients.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-right"></i> رجوع
                    </a>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h4><i class="fas fa-user"></i> معلومات المريض</h4>
                        </div>
                        <div class="card-body">
                            <p><strong>الاسم:</strong> {{ $patient->user->name }}</p>
                            <p><strong>البريد الإلكتروني:</strong> {{ $patient->user->email }}</p>
                            <p><strong>رقم الهاتف:</strong> {{ $patient->phone }}</p>
                            
                            <!-- ✅ استبدال تاريخ الميلاد بالعمر -->
                            <p><strong>العمر:</strong> {{ $patient->age }} سنة</p>
                            
                            <p><strong>الجنس:</strong> {{ $patient->gender == 'male' ? 'ذكر' : 'أنثى' }}</p>
                            <p><strong>العنوان:</strong> {{ $patient->address ?? '-' }}</p>
                            <p><strong>التاريخ المرضي:</strong> {{ $patient->medical_history ?? '-' }}</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h4><i class="fas fa-info-circle"></i> معلومات إضافية</h4>
                        </div>
                        <div class="card-body">
                            <p><strong>تاريخ التسجيل:</strong> {{ $patient->created_at->format('Y-m-d H:i') }}</p>
                            <p><strong>آخر تحديث:</strong> {{ $patient->updated_at->format('Y-m-d H:i') }}</p>
                            @if($patient->allergies)
                                <p><strong>الحساسية:</strong> {{ implode(', ', $patient->allergies) }}</p>
                            @endif
                            @if($patient->chronic_conditions)
                                <p><strong>الأمراض المزمنة:</strong> {{ implode(', ', $patient->chronic_conditions) }}</p>
                            @endif
                            @if($patient->family_history)
                                <p><strong>التاريخ العائلي:</strong> {{ implode(', ', $patient->family_history) }}</p>
                            @endif
                            @if($patient->insurance_info)
                                <p><strong>معلومات التأمين:</strong> {{ $patient->insurance_info }}</p>
                            @endif
                            @if($patient->emergency_contact)
                                <p><strong>جهة الطوارئ:</strong> {{ $patient->emergency_contact }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4><i class="fas fa-calendar-check"></i> المواعيد القادمة (أسبوع)</h4>
                            <a href="{{ route('admin.appointments.index') }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-eye"></i> عرض الكل
                            </a>
                        </div>
                        <div class="card-body">
                            @if($patient->appointments->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>رقم الموعد</th>
                                                <th>اسم الطبيب</th>
                                                <th>رقم الهاتف</th>
                                                <th>اسم الخدمة</th>
                                                <th>سعر الخدمة</th>
                                                <th>تاريخ الموعد</th>
                                                <th>الحالة</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($patient->appointments->take(5) as $appointment)
                                            <tr>
                                                <td>{{ $appointment->id }}</td>
                                                <td>{{ $appointment->doctor->user->name }}</td>
                                                <td>{{ $appointment->doctor->phone }}</td>
                                                <td>{{ $appointment->service->name ?? 'بدون خدمة' }}</td>
                                                <td>{{ number_format($appointment->service->price ?? 0, 2) }} ج.م</td>
                                                <td>{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('Y-m-d H:i') }}</td>
                                                <td>
                                                    @switch($appointment->status)
                                                        @case('pending')
                                                            <span class="badge bg-warning">معلق</span>
                                                            @break
                                                        @case('confirmed')
                                                            <span class="badge bg-primary">مؤكد</span>
                                                            @break
                                                        @case('completed')
                                                            <span class="badge bg-success">مكتمل</span>
                                                            @break
                                                        @case('cancelled')
                                                            <span class="badge bg-danger">ملغى</span>
                                                            @break
                                                    @endswitch
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-3">
                                    <i class="fas fa-calendar-times fa-2x text-muted mb-2"></i>
                                    <p class="text-muted">لا توجد مواعيد</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4><i class="fas fa-prescription"></i> الروشتات الأخيرة</h4>
                            <a href="{{ route('admin.prescriptions.index') }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-eye"></i> عرض الكل
                            </a>
                        </div>
                        <div class="card-body">
                            @if($patient->prescriptions->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>رقم الروشته</th>
                                                <th>اسم الطبيب</th>
                                                <th>التاريخ</th>
                                                <th>الحالة</th>
                                                <th>الإجراءات</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($patient->prescriptions->take(5) as $prescription)
                                            <tr>
                                                <td>{{ $prescription->id }}</td>
                                                <td>{{ $prescription->appointment->doctor->user->name }}</td>
                                                <td>{{ $prescription->created_at->format('Y-m-d') }}</td>
                                                <td>
                                                    @switch($prescription->status)
                                                        @case('active')
                                                            <span class="badge bg-success">نشطة</span>
                                                            @break
                                                        @case('inactive')
                                                            <span class="badge bg-secondary">غير نشطة</span>
                                                            @break
                                                        @case('expired')
                                                            <span class="badge bg-danger">منتهية</span>
                                                            @break
                                                    @endswitch
                                                </td>
                                                <td>
                                                    <!-- زر عرض الروشته -->
                                                    <a href="{{ route('admin.prescriptions.show', $prescription) }}" 
                                                       class="btn btn-sm btn-info">
                                                        <i class="fas fa-eye"></i> عرض
                                                    </a>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-3">
                                    <i class="fas fa-prescription fa-2x text-muted mb-2"></i>
                                    <p class="text-muted">لا توجد روشتات</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4><i class="fas fa-file-invoice-dollar"></i> الفواتير الأخيرة</h4>
                            <a href="{{ route('admin.invoices.index') }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-eye"></i> عرض الكل
                            </a>
                        </div>
                        <div class="card-body">
                            @if($patient->invoices->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>رقم الفاتورة</th>
                                                <th>المبلغ الإجمالي</th>
                                                <th>المدفوع</th>
                                                <th>المتبقي</th>
                                                <th>الحالة</th>
                                                <th>التاريخ</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($patient->invoices->take(5) as $invoice)
                                            <tr>
                                                <td>{{ $invoice->id }}</td>
                                                <td>{{ number_format($invoice->total_amount, 2) }} ج.م</td>
                                                <td>{{ number_format($invoice->payments->sum('amount'), 2) }} ج.م</td>
                                                <td>{{ number_format($invoice->total_amount - $invoice->payments->sum('amount'), 2) }} ج.م</td>
                                                <td>
                                                    @switch($invoice->status)
                                                        @case('paid')
                                                            <span class="badge bg-success">مدفوعة</span>
                                                            @break
                                                        @case('unpaid')
                                                            <span class="badge bg-danger">غير مدفوعة</span>
                                                            @break
                                                        @case('partial')
                                                            <span class="badge bg-warning">مدفوعة جزئياً</span>
                                                            @break
                                                    @endswitch
                                                </td>
                                                <td>{{ $invoice->created_at->format('Y-m-d') }}</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-3">
                                    <i class="fas fa-file-invoice-dollar fa-2x text-muted mb-2"></i>
                                    <p class="text-muted">لا توجد فواتير</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('admin.patients.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-right"></i> رجوع
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
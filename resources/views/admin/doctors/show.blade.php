@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4><i class="fas fa-user-md"></i> ملف الطبيب #{{ $doctor->id }}</h4>
                    <div class="btn-group">
                        <a href="{{ route('admin.doctors.edit', $doctor) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> تعديل
                        </a>
                        <form action="{{ route('admin.doctors.destroy', $doctor) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('هل أنت متأكد من حذف هذا الطبيب؟')">
                                <i class="fas fa-trash"></i> حذف
                            </button>
                        </form>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- قسم معلومات الطبيب -->
                        <div class="col-md-6">
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5><i class="fas fa-user"></i> معلومات الطبيب</h5>
                                </div>
                                <div class="card-body">
                                    <p><strong>الاسم:</strong> {{ $doctor->user->name }}</p>
                                    <p><strong>البريد الإلكتروني:</strong> {{ $doctor->user->email }}</p>
                                    <p><strong>التخصص:</strong> {{ $doctor->specialization }}</p>
                                    <p><strong>رقم الترخيص:</strong> {{ $doctor->license_number }}</p>
                                    <p><strong>رقم الهاتف:</strong> {{ $doctor->phone }}</p>
                                    
                                    <!-- حقل العنوان الجديد -->
                                    @if($doctor->address)
                                        <p><strong>العنوان:</strong> {{ $doctor->address }}</p>
                                    @endif
                                    
                                    @if($doctor->bio)
                                        <p><strong>السيرة الذاتية:</strong> {{ $doctor->bio }}</p>
                                    @endif
                                    <p><strong>تاريخ التسجيل:</strong> {{ $doctor->created_at->format('Y-m-d H:i') }}</p>
                                    <p><strong>آخر تحديث:</strong> {{ $doctor->updated_at->format('Y-m-d H:i') }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- قسم الإحصائيات -->
                        <div class="col-md-6">
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5><i class="fas fa-info-circle"></i> الإحصائيات</h5>
                                </div>
                                <div class="card-body">
                                    <p><strong>عدد المواعيد:</strong> 
                                        {{ $doctor->appointments ? $doctor->appointments->count() : 0 }}
                                    </p>
                                    <p><strong>عدد الروشتات:</strong> 
                                        {{ $doctor->prescriptions ? $doctor->prescriptions->count() : 0 }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- قسم أحدث المواعيد -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5><i class="fas fa-calendar-check"></i> أحدث المواعيد</h5>
                        </div>
                        <div class="card-body">
                            @if($doctor->appointments && $doctor->appointments->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>رقم الموعد</th>
                                                <th>اسم المريض</th>
                                                <th>الخدمة</th>
                                                <th>التاريخ والوقت</th>
                                                <th>الحالة</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($doctor->appointments->take(5) as $appointment)
                                            <tr>
                                                <td>{{ $appointment->id }}</td>
                                                <td>{{ $appointment->patient->user->name }}</td>
                                                <td>{{ $appointment->service->name ?? 'بدون خدمة' }}</td>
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

                    <!-- قسم أحدث الروشتات -->
                    <div class="card">
                        <div class="card-header">
                            <h5><i class="fas fa-prescription"></i> أحدث الروشتات</h5>
                        </div>
                        <div class="card-body">
                            @if($doctor->prescriptions && $doctor->prescriptions->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>رقم الروشته</th>
                                                <th>اسم المريض</th>
                                                <th>التاريخ</th>
                                                <th>الحالة</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($doctor->prescriptions->take(5) as $prescription)
                                            <tr>
                                                <td>{{ $prescription->id }}</td>
                                                <td>{{ $prescription->appointment->patient->user->name }}</td>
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

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('admin.doctors.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-right"></i> رجوع
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
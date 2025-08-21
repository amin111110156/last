@extends('layouts.patient')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h4><i class="fas fa-calendar-check"></i> تفاصيل الموعد #{{ $appointment->id }}</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h5><i class="fas fa-user-md"></i> معلومات الطبيب</h5>
                        <p><strong>الاسم:</strong> {{ $appointment->doctor->user->name }}</p>
                        <p><strong>التخصص:</strong> {{ $appointment->doctor->specialization }}</p>
                        <p><strong>رقم الترخيص:</strong> {{ $appointment->doctor->license_number }}</p>
                    </div>
                    <div class="col-md-6">
                        <h5><i class="fas fa-user"></i> معلومات الموعد</h5>
                        <p><strong>التاريخ والوقت:</strong> {{ $appointment->appointment_time->format('Y-m-d H:i') }}</p>
                        <p><strong>الخدمة:</strong> {{ $appointment->service->name ?? 'بدون خدمة' }}</p>
                        <p><strong>السعر:</strong> {{ $appointment->service->price ? number_format($appointment->service->price, 2) . ' ج.م' : 'غير محدد' }}</p>
                        <p><strong>الحالة:</strong> 
                            @switch($appointment->status)
                                @case('pending')
                                    <span class="badge bg-warning">معلق</span>
                                    @break
                                @case('confirmed')
                                    <span class="badge bg-success">مؤكد</span>
                                    @break
                                @case('completed')
                                    <span class="badge bg-info">مكتمل</span>
                                    @break
                                @case('cancelled')
                                    <span class="badge bg-danger">ملغى</span>
                                    @break
                            @endswitch
                        </p>
                    </div>
                </div>

                @if($appointment->status == 'confirmed')
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> تم تأكيد موعدك! نتطلع لرؤيتك في الموعد المحدد.
                    </div>
                @elseif($appointment->status == 'pending')
                    <div class="alert alert-warning">
                        <i class="fas fa-clock"></i> موعدك قيد الانتظار للموافقة. سيتم إعلامك عند التأكيد.
                    </div>
                @elseif($appointment->status == 'cancelled')
                    <div class="alert alert-danger">
                        <i class="fas fa-times-circle"></i> تم إلغاء هذا الموعد. يمكنك حجز موعد جديد.
                    </div>
                @endif

                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('patient.appointments.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-right"></i> رجوع
                    </a>
                    @if($appointment->status == 'pending')
                        <button class="btn btn-warning" disabled>
                            <i class="fas fa-edit"></i> تعديل الموعد
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
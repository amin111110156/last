@extends('layouts.patient')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-calendar-check"></i> المواعيد</h2>
            <a href="{{ route('patient.appointments.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> حجز موعد جديد
            </a>
        </div>

        <div class="card">
            <div class="card-body">
                @if($appointments->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>رقم الموعد</th>
                                    <th>الطبيب</th>
                                    <th>التخصص</th>
                                    <th>الخدمة</th>
                                    <th>تاريخ الموعد</th>
                                    <th>الحالة</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($appointments as $appointment)
                                <tr>
                                    <td>{{ $appointment->id }}</td>
                                    <td>{{ $appointment->doctor->user->name }}</td>
                                    <td>{{ $appointment->doctor->specialization }}</td>
                                    <td>{{ $appointment->service->name ?? 'بدون خدمة' }}</td>
                                    <td>{{ $appointment->appointment_time->format('Y-m-d H:i') }}</td>
                                    <td>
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
                                    </td>
                                    <td>
                                        <a href="{{ route('patient.appointments.show', $appointment) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i> عرض
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-calendar fa-3x text-muted mb-3"></i>
                        <h4>لا توجد مواعيد</h4>
                        <p class="text-muted">يمكنك حجز موعد جديد بالضغط على الزر أعلاه</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
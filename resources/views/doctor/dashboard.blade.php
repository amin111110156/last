@extends('layouts.doctor')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h1><i class="fas fa-tachometer-alt"></i> لوحة تحكم الطبيب</h1>
            <p class="lead">مرحباً بك، دكتور {{ Auth::user()->name }}</p>
        </div>
    </div>

    <div class="row">
        <div class="col-md-3">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-calendar-check"></i> المواعيد اليوم</h5>
                    <p class="card-text display-4">{{ $todayAppointments ?? 0 }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-user-injured"></i> المرضى الجدد</h5>
                    <p class="card-text display-4">{{ $newPatients ?? 0 }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-info mb-3">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-prescription"></i> الروشتات</h5>
                    <p class="card-text display-4">0</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-warning mb-3">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-flask"></i> التحاليل المطلوبة</h5>
                    <p class="card-text display-4">0</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4><i class="fas fa-calendar-check"></i> المواعيد القادمة (أسبوع)</h4>
                </div>
                <div class="card-body">
                    @if(isset($upcomingAppointments) && $upcomingAppointments->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>رقم الموعد</th>
                                        <th>اسم المريض</th>
                                        <th>رقم الهاتف</th>
                                        <th>التاريخ والوقت</th>
                                        <th>الخدمة</th>
                                        <th>الحالة</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($upcomingAppointments as $appointment)
                                    <tr>
                                        <td>{{ $appointment->id }}</td>
                                        <td>{{ $appointment->patient->user->name }}</td>
                                        <td>{{ $appointment->patient->phone }}</td>
                                        <td>{{ $appointment->appointment_time->format('Y-m-d H:i') }}</td>
                                        <td>{{ $appointment->service->name ?? 'بدون خدمة' }}</td>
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
                            <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                            <h4>لا توجد مواعيد قادمة</h4>
                            <p class="text-muted">ستظهر المواعيد القادمة هنا</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h1><i class="fas fa-tachometer-alt"></i> لوحة التحكم الرئيسية</h1>
            <p class="lead">مرحباً بك، {{ Auth::user()->name }}</p>
        </div>
    </div>

    <div class="row">
        <div class="col-md-3">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-users"></i> المستخدمون</h5>
                    <p class="card-text display-4">{{ \App\Models\User::count() }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-user-injured"></i> المرضى</h5>
                    <p class="card-text display-4">{{ \App\Models\Patient::count() }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-info mb-3">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-user-md"></i> الأطباء</h5>
                    <p class="card-text display-4">{{ \App\Models\Doctor::count() }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-warning mb-3">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-calendar-check"></i> المواعيد</h5>
                    <p class="card-text display-4">{{ \App\Models\Appointment::count() }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4><i class="fas fa-calendar-check"></i> المواعيد القادمة</h4>
                    <a href="{{ route('admin.appointments.index') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-eye"></i> عرض الكل
                    </a>
                </div>
                <div class="card-body">
                    @php
                        $upcomingAppointments = \App\Models\Appointment::where('appointment_time', '>', now())
                            ->orderBy('appointment_time')
                            ->limit(5)
                            ->with(['patient.user', 'doctor.user'])
                            ->get();
                    @endphp

                    @if($upcomingAppointments->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>المريض</th>
                                        <th>الطبيب</th>
                                        <th>التاريخ والوقت</th>
                                        <th>الحالة</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($upcomingAppointments as $appointment)
                                    <tr>
                                        <td>{{ $appointment->patient->user->name }}</td>
                                        <td>{{ $appointment->doctor->user->name }}</td>
                                        <td>{{ is_string($appointment->appointment_time) ? \Carbon\Carbon::parse($appointment->appointment_time)->format('Y-m-d H:i') : $appointment->appointment_time->format('Y-m-d H:i') }}</td>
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

    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4><i class="fas fa-chart-bar"></i> الإحصائيات الشهرية</h4>
                </div>
                <div class="card-body">
                    <canvas id="monthlyChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4><i class="fas fa-user-friends"></i> أحدث المرضى</h4>
                </div>
                <div class="card-body">
                    @php
                        $recentPatients = \App\Models\Patient::with('user')
                            ->orderBy('created_at', 'desc')
                            ->limit(5)
                            ->get();
                    @endphp

                    @if($recentPatients->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>الاسم</th>
                                        <th>رقم الهاتف</th>
                                        <th>تاريخ التسجيل</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentPatients as $patient)
                                    <tr>
                                        <td>{{ $patient->user->name }}</td>
                                        <td>{{ $patient->phone }}</td>
                                        <td>{{ $patient->created_at->format('Y-m-d') }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted text-center">لا توجد مرضى مسجلين حديثًا</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // مثال بسيط للرسم البياني
    const ctx = document.getElementById('monthlyChart').getContext('2d');
    const chart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو'],
            datasets: [{
                label: 'عدد المرضى',
                data: [12, 19, 3, 5, 2, 3],
                borderColor: 'rgb(75, 192, 192)',
                tension: 0.1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top',
                },
                title: {
                    display: true,
                    text: 'عدد المرضى الشهرية'
                }
            }
        }
    });
</script>
@endsection
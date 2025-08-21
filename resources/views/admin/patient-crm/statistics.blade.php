@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="fas fa-chart-bar"></i> إحصائيات CRM المرضى</h2>
                <a href="{{ route('admin.patient-crm.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-right"></i> رجوع لقائمة المرضى
                </a>
            </div>

            <!-- بطاقات الإحصائيات الرئيسية -->
            <div class="row">
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-primary shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                        إجمالي المرضى
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalPatients }}</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-users fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-success shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                        المرضى الجدد هذا الشهر
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $newPatientsThisMonth }}</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-user-plus fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-info shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                        متوسط التقييم
                                    </div>
                                    <div class="row no-gutters align-items-center">
                                        <div class="col-auto">
                                            <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800">
                                                {{ number_format($averageRating, 1) }}/5
                                            </div>
                                        </div>
                                        <div class="col">
                                            <div class="progress progress-sm mr-2">
                                                <div class="progress-bar bg-info" role="progressbar"
                                                     style="width: {{ ($averageRating / 5) * 100 }}%"
                                                     aria-valuenow="{{ $averageRating }}"
                                                     aria-valuemin="0" aria-valuemax="5">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-star fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-warning shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                        إجمالي التقييمات
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalFeedbacks }}</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-comments fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- الجداول والرسوم البيانية -->
            <div class="row">
                <div class="col-xl-6 col-lg-6">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                            <h6 class="m-0 font-weight-bold text-primary">
                                <i class="fas fa-users"></i> المرضى الأكثر إنفاقاً
                            </h6>
                        </div>
                        <div class="card-body">
                            @if($patientsWithHighSpending && $patientsWithHighSpending->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>الترتيب</th>
                                                <th>الاسم</th>
                                                <th>الإنفاق الإجمالي</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($patientsWithHighSpending as $index => $crm)
                                                <tr>
                                                    <td>
                                                        @if($index == 0)
                                                            <span class="badge badge-gold">🥇</span>
                                                        @elseif($index == 1)
                                                            <span class="badge badge-silver">🥈</span>
                                                        @elseif($index == 2)
                                                            <span class="badge badge-bronze">🥉</span>
                                                        @else
                                                            {{ $index + 1 }}
                                                        @endif
                                                    </td>
                                                    <td>{{ $crm->patient->user->name ?? 'غير متوفر' }}</td>
                                                    <td>
                                                        <span class="badge badge-success">
                                                            {{ number_format($crm->total_spent ?? 0, 2) }} ج.م
                                                        </span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center text-muted py-4">
                                    <i class="fas fa-info-circle fa-2x mb-2"></i>
                                    <p>لا توجد بيانات متاحة</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-xl-6 col-lg-6">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                            <h6 class="m-0 font-weight-bold text-success">
                                <i class="fas fa-medal"></i> المرضى الأكثر ولاءً
                            </h6>
                        </div>
                        <div class="card-body">
                            @if($loyalPatients && $loyalPatients->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>الترتيب</th>
                                                <th>الاسم</th>
                                                <th>نقاط الولاء</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($loyalPatients as $index => $crm)
                                                <tr>
                                                    <td>
                                                        @if($index == 0)
                                                            <span class="badge badge-gold">🥇</span>
                                                        @elseif($index == 1)
                                                            <span class="badge badge-silver">🥈</span>
                                                        @elseif($index == 2)
                                                            <span class="badge badge-bronze">🥉</span>
                                                        @else
                                                            {{ $index + 1 }}
                                                        @endif
                                                    </td>
                                                    <td>{{ $crm->patient->user->name ?? 'غير متوفر' }}</td>
                                                    <td>
                                                        <span class="badge badge-warning">
                                                            {{ $crm->loyalty_points ?? 0 }}
                                                        </span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center text-muted py-4">
                                    <i class="fas fa-info-circle fa-2x mb-2"></i>
                                    <p>لا توجد بيانات متاحة</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- معلومات إضافية -->
            <div class="row">
                <div class="col-xl-4 col-md-6 mb-4">
                    <div class="card border-left-info shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                        المواعيد القادمة (أسبوع)
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $upcomingAppointments }}</div>
                                    <div class="text-muted small">موعد مجدول</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-calendar-check fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4 col-md-6 mb-4">
                    <div class="card border-left-warning shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                        متوسط الزيارات
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        @php
                                            $avgVisits = $totalPatients > 0 ? 
                                                ($patientsWithHighSpending->sum('total_visits') / $totalPatients) : 0;
                                        @endphp
                                        {{ number_format($avgVisits, 1) }}
                                    </div>
                                    <div class="text-muted small">زيارة لكل مريض</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-sync fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4 col-md-12 mb-4">
                    <div class="card border-left-primary shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                        معدل الولاء
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        @php
                                            $loyaltyRate = $totalPatients > 0 ? 
                                                (count($loyalPatients) / $totalPatients) * 100 : 0;
                                        @endphp
                                        {{ number_format($loyaltyRate, 1) }}%
                                    </div>
                                    <div class="text-muted small">مرضى مخلصون</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-heart fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.badge-gold {
    background-color: #FFD700 !important;
    color: #000 !important;
}

.badge-silver {
    background-color: #C0C0C0 !important;
    color: #000 !important;
}

.badge-bronze {
    background-color: #CD7F32 !important;
    color: #fff !important;
}

.progress {
    height: 10px;
}

.border-left-primary {
    border-left: .25rem solid #4e73df !important;
}

.border-left-success {
    border-left: .25rem solid #1cc88a !important;
}

.border-left-info {
    border-left: .25rem solid #36b9cc !important;
}

.border-left-warning {
    border-left: .25rem solid #f6c23e !important;
}

.shadow {
    box-shadow: 0 .15rem 1.75rem 0 rgba(58, 59, 69, .15) !important;
}

.text-xs {
    font-size: .7rem;
}

.text-gray-800 {
    color: #5a5c69 !important;
}
</style>
@endsection
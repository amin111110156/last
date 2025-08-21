@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="fas fa-user-md"></i> تقرير أداء الأطباء</h2>
                <a href="{{ route('admin.reports.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-right"></i> رجوع
                </a>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <h4><i class="fas fa-filter"></i> فلترة البيانات</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.reports.doctor-performance') }}" method="GET" class="d-flex">
                        <input type="date" name="start_date" class="form-control me-2" 
                               value="{{ $startDate ?? now()->subMonth()->format('Y-m-d') }}">
                        <input type="date" name="end_date" class="form-control me-2" 
                               value="{{ $endDate ?? now()->format('Y-m-d') }}">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="fas fa-filter"></i> فلترة
                        </button>
                    </form>
                </div>
            </div>

            <div class="row">
                <div class="col-md-3">
                    <div class="card text-white bg-primary mb-3">
                        <div class="card-body">
                            <h5 class="card-title"><i class="fas fa-user-md"></i> إجمالي الأطباء</h5>
                            <p class="card-text display-4">{{ number_format($doctors->count()) }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-white bg-success mb-3">
                        <div class="card-body">
                            <h5 class="card-title"><i class="fas fa-calendar-check"></i> إجمالي المواعيد</h5>
                            <p class="card-text display-4">{{ number_format($doctors->sum('appointments_count')) }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-white bg-info mb-3">
                        <div class="card-body">
                            <h5 class="card-title"><i class="fas fa-prescription"></i> إجمالي الروشتات</h5>
                            <p class="card-text display-4">0</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-white bg-warning mb-3">
                        <div class="card-body">
                            <h5 class="card-title"><i class="fas fa-file-invoice-dollar"></i> إجمالي الإيرادات</h5>
                            <p class="card-text display-4">0.00 ج.م</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h4><i class="fas fa-list"></i> قائمة الأطباء وبيانات الأداء</h4>
                        </div>
                        <div class="card-body">
                            @if($doctors->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>الطبيب</th>
                                                <th>التخصص</th>
                                                <th>رقم الترخيص</th>
                                                <th>عدد المواعيد</th>
                                                <th>الإيرادات</th>
                                                <th>متوسط التقييم</th>
                                                <th>الإجراءات</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($doctors as $doctor)
                                            <tr>
                                                <td>{{ $doctor->user->name }}</td>
                                                <td>{{ $doctor->specialization }}</td>
                                                <td>{{ $doctor->license_number }}</td>
                                                <td>{{ number_format($doctor->appointments_count) }}</td>
                                                <td>{{ number_format($doctor->total_revenue ?? 0, 2) }} ج.م</td>
                                                <td>
                                                    @if($doctor->average_rating)
                                                        {{ number_format($doctor->average_rating, 1) }}/5
                                                        <div class="progress">
                                                            <div class="progress-bar" role="progressbar" 
                                                                 style="width: {{ ($doctor->average_rating / 5) * 100 }}%" 
                                                                 aria-valuenow="{{ $doctor->average_rating }}" 
                                                                 aria-valuemin="0" aria-valuemax="5">
                                                            </div>
                                                        </div>
                                                    @else
                                                        <span class="text-muted">لا توجد تقييمات</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <a href="{{ route('admin.doctors.show', $doctor) }}" 
                                                           class="btn btn-sm btn-info">
                                                            <i class="fas fa-eye"></i> عرض
                                                        </a>
                                                        <a href="{{ route('admin.doctors.edit', $doctor) }}" 
                                                           class="btn btn-sm btn-warning">
                                                            <i class="fas fa-edit"></i> تعديل
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-5">
                                    <i class="fas fa-user-md fa-3x text-muted mb-3"></i>
                                    <h4>لا توجد بيانات أطباء</h4>
                                    <p class="text-muted">يمكنك فلترة البيانات لعرض الأطباء</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('admin.reports.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-right"></i> رجوع
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
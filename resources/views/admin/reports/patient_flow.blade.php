@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="fas fa-user-friends"></i> تحليل تدفق المرضى</h2>
                <a href="{{ route('admin.reports.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-right"></i> رجوع
                </a>
            </div>

            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4><i class="fas fa-filter"></i> فلترة البيانات</h4>
                    <form action="{{ route('admin.reports.patient-flow') }}" method="GET" class="d-flex">
                        <input type="date" name="start_date" class="form-control me-2" 
                               value="{{ $startDate ?? now()->subMonth()->format('Y-m-d') }}">
                        <input type="date" name="end_date" class="form-control me-2" 
                               value="{{ $endDate ?? now()->format('Y-m-d') }}">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="fas fa-filter"></i> فلترة
                        </button>
                    </form>
                </div>
                <div class="card-body">
                    @if(isset($monthlyPatients) && $monthlyPatients->count() > 0)
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h5><i class="fas fa-chart-bar"></i> تحليل المرضى الجدد شهريًا</h5>
                                    </div>
                                    <div class="card-body">
                                        <canvas id="patientFlowChart"></canvas>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h5><i class="fas fa-calendar-check"></i> تحليل المواعيد شهريًا</h5>
                                    </div>
                                    <div class="card-body">
                                        <canvas id="appointmentFlowChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-user-friends fa-3x text-muted mb-3"></i>
                            <h4>لا توجد بيانات تدفق مرضى</h4>
                            <p class="text-muted">يمكنك فلترة البيانات لعرض تحليل تدفق المرضى</p>
                        </div>
                    @endif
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

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // تحليل المرضى الجدد
    const patientCtx = document.getElementById('patientFlowChart').getContext('2d');
    const patientChart = new Chart(patientCtx, {
        type: 'line',
         {
            labels: @json($monthlyPatients->pluck('month')),
            datasets: [{
                label: 'عدد المرضى الجدد',
                 @json($monthlyPatients->pluck('count')),
                borderColor: 'rgb(75, 192, 192)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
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
                    text: 'تحليل تدفق المرضى الجدد'
                }
            }
        }
    });

    // تحليل المواعيد
    const appointmentCtx = document.getElementById('appointmentFlowChart').getContext('2d');
    const appointmentChart = new Chart(appointmentCtx, {
        type: 'line',
         {
            labels: @json($monthlyAppointments->pluck('month')),
            datasets: [{
                label: 'عدد المواعيد',
                 @json($monthlyAppointments->pluck('count')),
                borderColor: 'rgb(255, 99, 132)',
                backgroundColor: 'rgba(255, 99, 132, 0.2)',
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
                    text: 'تحليل المواعيد الشهرية'
                }
            }
        }
    });
});
</script>
@endsection
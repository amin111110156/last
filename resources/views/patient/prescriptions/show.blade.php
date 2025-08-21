@extends('layouts.patient')

@section('content')
<div class="row">
    <div class="col-md-10 mx-auto">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4><i class="fas fa-prescription"></i> روشته طبية #{{ $prescription->id }}</h4>
                <button onclick="window.print()" class="btn btn-outline-primary">
                    <i class="fas fa-print"></i> طباعة
                </button>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h5><i class="fas fa-user-md"></i> معلومات الطبيب</h5>
                        <p><strong>الاسم:</strong> {{ $prescription->appointment->doctor->user->name }}</p>
                        <p><strong>التخصص:</strong> {{ $prescription->appointment->doctor->specialization }}</p>
                        <p><strong>رقم الترخيص:</strong> {{ $prescription->appointment->doctor->license_number }}</p>
                    </div>
                    <div class="col-md-6">
                        <h5><i class="fas fa-user"></i> معلومات المريض</h5>
                        <p><strong>الاسم:</strong> {{ $prescription->appointment->patient->user->name }}</p>
                        <p><strong>التاريخ:</strong> {{ $prescription->created_at->format('Y-m-d') }}</p>
                        <p><strong>رقم الموعد:</strong> {{ $prescription->appointment->id }}</p>
                    </div>
                </div>

                @if($prescription->followup_date)
                    <div class="alert alert-info">
                        <h5><i class="fas fa-calendar-check"></i> موعد المراجعة القادم</h5>
                        <p><strong>التاريخ والوقت:</strong> {{ $prescription->followup_date->format('Y-m-d H:i') }}</p>
                        @if($prescription->followup_reason)
                            <p><strong>السبب:</strong> {{ $prescription->followup_reason }}</p>
                        @endif
                    </div>
                @endif

                @if($prescription->notes)
                    <div class="alert alert-info">
                        <h5><i class="fas fa-sticky-note"></i> ملاحظات الطبيب</h5>
                        <p>{{ $prescription->notes }}</p>
                    </div>
                @endif

                <h5><i class="fas fa-pills"></i> الأدوية الموصوفة</h5>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>اسم الدواء</th>
                                <th>الجرعة</th>
                                <th>عدد المرات</th>
                                <th>المدة</th>
                                <th>التعليمات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($prescription->medications as $medication)
                            <tr>
                                <td>{{ $medication->medication_name }}</td>
                                <td>{{ $medication->dosage }}</td>
                                <td>{{ $medication->frequency }}</td>
                                <td>{{ $medication->duration_days }} يوم</td>
                                <td>{{ $medication->instructions ?? '-' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center">لا توجد أدوية موصوفة</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="alert alert-warning mt-4">
                    <i class="fas fa-exclamation-triangle"></i> 
                    <strong>تنبيه مهم:</strong> يرجى اتباع تعليمات الطبيب بدقة وعدم تغيير الجرعة أو التوقف عن الدواء دون استشارة الطبيب.
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('patient.prescriptions.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-right"></i> رجوع
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    body * {
        visibility: hidden;
    }
    .card, .card * {
        visibility: visible;
    }
    .card {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
    }
    .btn {
        display: none !important;
    }
}
</style>
@endsection
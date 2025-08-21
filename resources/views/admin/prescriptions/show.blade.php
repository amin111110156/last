@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4><i class="fas fa-prescription"></i> تفاصيل الروشته #{{ $prescription->id }}</h4>
                    <div class="btn-group">
                        <a href="#" onclick="printPrescription()" class="btn btn-info">
                            <i class="fas fa-print"></i> طباعة
                        </a>
                        <a href="{{ route('admin.prescriptions.edit', $prescription) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> تعديل
                        </a>
                        <form action="{{ route('admin.prescriptions.destroy', $prescription) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('هل أنت متأكد من حذف هذه الروشته؟')">
                                <i class="fas fa-trash"></i> حذف
                            </button>
                        </form>
                        <a href="{{ route('admin.prescriptions.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-right"></i> رجوع
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <!-- === 1. عنوان الروشة === -->
                    <div class="text-center mb-3">
                        <h2 style="color: #007bff; font-weight: bold; font-size: 22px; margin: 0;">
                            <i class="fas fa-prescription"></i> الروشة #{{ $prescription->id }}
                        </h2>
                    </div>

                    <!-- === 2. معلومات الطبيب والمرضى === -->
                    <div class="row mb-3" style="font-size: 13px;">
                        <div class="col-6">
                            <div class="bg-light p-2 rounded">
                                <h6 class="mb-1"><i class="fas fa-user-md"></i> الطبيب</h6>
                                <p class="mb-0"><strong>الاسم:</strong> {{ optional($prescription->appointment->doctor->user)->name }}</p>
                                <p class="mb-0"><strong>التخصص:</strong> {{ $prescription->appointment->doctor->specialization ?? '-' }}</p>
                                <p class="mb-0"><strong><i class="fas fa-phone"></i>:</strong> {{ $prescription->appointment->doctor->phone ?? '-' }}</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="bg-light p-2 rounded">
                                <h6 class="mb-1"><i class="fas fa-user"></i> المريض</h6>
                                <p class="mb-0"><strong>الاسم:</strong> {{ optional($prescription->appointment->patient->user)->name }}</p>
                                <p class="mb-0"><strong>العمر:</strong> {{ $prescription->appointment->patient->age ?? '-' }} سنة</p>
                                <p class="mb-0"><strong>الجنس:</strong> 
                                    @if($prescription->appointment->patient->gender == 'male')
                                        ذكر
                                    @elseif($prescription->appointment->patient->gender == 'female')
                                        أنثى
                                    @else
                                        غير محدد
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- === 3. الأدوية الموصوفة === -->
                    <div class="mb-3">
                        <div class="bg-light p-2 rounded">
                            <h6 class="mb-2"><i class="fas fa-pills"></i> الأدوية الموصوفة</h6>
                            @if($prescription->medications && $prescription->medications->count() > 0)
                                <div class="table-responsive" style="font-size: 12px;">
                                    <table class="table table-bordered" style="margin: 0;">
                                        <thead>
                                            <tr>
                                                <th>الدواء</th>
                                                <th>الجرعة</th>
                                                <th>المرات</th>
                                                <th>الأيام</th>
                                                <th>التعليمات</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($prescription->medications as $medication)
                                            <tr>
                                                <td>{{ $medication->medication_name }}</td>
                                                <td>{{ $medication->pivot->dosage }}</td>
                                                <td>{{ $medication->pivot->frequency }}</td>
                                                <td>{{ $medication->pivot->duration_days }}</td>
                                                <td>{{ $medication->pivot->instructions ?? '-' }}</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <p class="text-muted mb-0" style="font-size: 12px;">لا توجد أدوية موصوفة</p>
                            @endif
                        </div>
                    </div>

                    <!-- === 4. موعد المراجعة القادم === -->
                    @if($prescription->followup_date || $prescription->followup_reason)
                    <div class="mb-3">
                        <div class="bg-light p-2 rounded">
                            <h6 class="mb-2"><i class="fas fa-calendar-check"></i> موعد المراجعة القادم</h6>
                            <div class="row" style="font-size: 12px; margin: 0;">
                                <div class="col-6" style="padding: 0 5px;">
                                    <p class="mb-0"><strong><i class="fas fa-clock"></i>:</strong> 
                                        {{ $prescription->followup_date ? \Carbon\Carbon::parse($prescription->followup_date)->format('Y-m-d H:i') : '-' }}
                                    </p>
                                </div>
                                <div class="col-6" style="padding: 0 5px;">
                                    <p class="mb-0"><strong><i class="fas fa-comment"></i>:</strong> {{ $prescription->followup_reason ?? '-' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- === 5. ملاحظات الطبيب === -->
                    @if($prescription->notes)
                        <div class="mb-3">
                            <div class="bg-light p-2 rounded">
                                <h6 class="mb-2"><i class="fas fa-sticky-note"></i> ملاحظات الطبيب</h6>
                                <p class="mb-0" style="font-size: 12px;">{{ $prescription->notes }}</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ====== JavaScript للطباعة ====== -->
<script>
function printPrescription() {
    window.print();
}
</script>

<!-- ====== CSS للطباعة ====== -->
<style>
@media print {
    body {
        font-family: 'Arial', sans-serif;
        direction: rtl;
        font-size: 11px;
        margin: 8px;
        padding: 8px;
        background: white;
    }

    .container, .card {
        max-width: 100%;
        border: none;
        box-shadow: none;
        background-color: white !important;
        margin: 0;
        padding: 6px;
    }

    .btn, .btn-group {
        display: none;
    }

    .table {
        font-size: 10px;
        page-break-inside: avoid;
    }

    .table th, .table td {
        padding: 3px !important;
        text-align: right;
    }

    h2 { font-size: 16px; margin: 0; color: #007bff; }
    h6 { font-size: 12px; margin-bottom: 4px; }
    p  { font-size: 11px; margin: 0 0 2px; }
}
</style>
@endsection

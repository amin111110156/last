@extends('layouts.patient')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-prescription"></i> الروشتات الطبية</h2>
        </div>

        <div class="card">
            <div class="card-body">
                @if($prescriptions->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>رقم الروشته</th>
                                    <th>الطبيب</th>
                                    <th>التاريخ</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($prescriptions as $prescription)
                                <tr>
                                    <td>{{ $prescription->id }}</td>
                                    <td>{{ $prescription->appointment->doctor->user->name }}</td>
                                    <td>{{ $prescription->created_at->format('Y-m-d') }}</td>
                                    <td>
                                        <a href="{{ route('patient.prescriptions.show', $prescription) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i> عرض الروشته
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-prescription fa-3x text-muted mb-3"></i>
                        <h4>لا توجد روشتات طبية</h4>
                        <p class="text-muted">ستظهر الروشتات هنا بعد زيارة الطبيب</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
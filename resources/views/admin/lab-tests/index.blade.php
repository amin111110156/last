@extends('layouts.admin')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-flask"></i> إدارة التحاليل والأشعة</h2>
            <a href="{{ route('admin.lab-tests.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> طلب تحليل جديد
            </a>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>رقم الطلب</th>
                                <th>المريض</th>
                                <th>الطبيب</th>
                                <th>نوع التحليل</th>
                                <th>اسم التحليل</th>
                                <th>الحالة</th>
                                <th>تاريخ الطلب</th>
                                <th>الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($labTests as $test)
                            <tr>
                                <td>{{ $test->id }}</td>
                                <td>{{ $test->appointment->patient->user->name }}</td>
                                <td>{{ $test->appointment->doctor->user->name }}</td>
                                <td>
                                    @switch($test->test_type)
                                        @case('lab') مختبر @break
                                        @case('xray') أشعة @break
                                        @case('mri') رنين مغناطيسي @break
                                        @case('ct_scan') أشعة مقطعية @break
                                        @case('ultrasound') سونار @break
                                    @endswitch
                                </td>
                                <td>{{ $test->test_name }}</td>
                                <td>
                                    @switch($test->status)
                                        @case('requested')
                                            <span class="badge bg-warning">مطلوب</span>
                                            @break
                                        @case('in_progress')
                                            <span class="badge bg-info">قيد التنفيذ</span>
                                            @break
                                        @case('completed')
                                            <span class="badge bg-success">مكتمل</span>
                                            @break
                                        @case('cancelled')
                                            <span class="badge bg-danger">ملغى</span>
                                            @break
                                    @endswitch
                                </td>
                                <td>{{ $test->requested_at->format('Y-m-d') }}</td>
                                <td>
                                    <a href="{{ route('admin.lab-tests.edit', $test) }}" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i> تعديل
                                    </a>
                                    <a href="{{ route('admin.lab-tests.show', $test) }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i> عرض
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center">لا توجد طلبات تحاليل</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
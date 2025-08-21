@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="fas fa-clock"></i> المواعيد القادمة</h2>
                <div class="btn-group">
                    <a href="{{ route('admin.appointments.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> حجز موعد جديد
                    </a>
                    <a href="{{ route('admin.appointments.index') }}" class="btn btn-secondary">
                        <i class="fas fa-list"></i> جميع المواعيد
                    </a>
                    <a href="{{ route('admin.appointments.followups') }}" class="btn btn-info">
                        <i class="fas fa-redo"></i> مواعيد المراجعة
                    </a>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4><i class="fas fa-calendar-alt"></i> المواعيد القادمة</h4>
                        <form action="{{ route('admin.appointments.upcoming') }}" method="GET" class="d-flex">
                            <select name="doctor_id" class="form-control me-2">
                                <option value="">جميع الأطباء</option>
                                @foreach($doctors as $doctor)
                                    <option value="{{ $doctor->id }}" {{ request()->get('doctor_id') == $doctor->id ? 'selected' : '' }}>
                                        {{ $doctor->user->name }}
                                    </option>
                                @endforeach
                            </select>
                            <select name="patient_id" class="form-control me-2">
                                <option value="">جميع المرضى</option>
                                @foreach($patients as $patient)
                                    <option value="{{ $patient->id }}" {{ request()->get('patient_id') == $patient->id ? 'selected' : '' }}>
                                        {{ $patient->user->name }}
                                    </option>
                                @endforeach
                            </select>
                            <select name="appointment_type" class="form-control me-2">
                                <option value="">جميع الأنواع</option>
                                <option value="regular" {{ request()->get('appointment_type') == 'regular' ? 'selected' : '' }}>مواعيد عادية</option>
                                <option value="followup" {{ request()->get('appointment_type') == 'followup' ? 'selected' : '' }}>مواعيد مراجعة</option>
                            </select>
                            <button type="submit" class="btn btn-secondary">
                                <i class="fas fa-filter"></i> فلترة
                            </button>
                        </form>
                    </div>
                </div>
                <div class="card-body">
                    @if($appointments->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>المريض</th>
                                        <th>الطبيب</th>
                                        <th>الخدمة</th>
                                        <th>تاريخ ووقت الموعد</th>
                                        <th>نوع الموعد</th>
                                        <th>الحالة</th>
                                        <th>الملاحظات</th>
                                        <th>الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($appointments as $appointment)
                                        <tr>
                                            <td>
                                                <strong>{{ $appointment->patient->user->name }}</strong><br>
                                                <small class="text-muted">{{ $appointment->patient->user->email }}</small>
                                            </td>
                                            <td>
                                                <strong>{{ $appointment->doctor->user->name }}</strong><br>
                                                <small class="text-muted">{{ $appointment->doctor->specialization ?? 'طبيب عام' }}</small>
                                            </td>
                                            <td>
                                                @if($appointment->service)
                                                    {{ $appointment->service->name }}<br>
                                                    <small class="text-muted">{{ $appointment->service->price }} ريال</small>
                                                @else
                                                    <span class="text-muted">غير محدد</span>
                                                @endif
                                            </td>
                                            <td>
                                                <strong>{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('Y-m-d') }}</strong><br>
                                                <small class="text-primary">{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('H:i') }}</small><br>
                                                <small class="text-muted">{{ \Carbon\Carbon::parse($appointment->appointment_time)->diffForHumans() }}</small>
                                            </td>
                                            <td>
                                                @if(str_contains($appointment->notes, 'موعد مراجعة'))
                                                    <span class="badge bg-info">مراجعة</span>
                                                @else
                                                    <span class="badge bg-primary">عادي</span>
                                                @endif
                                            </td>
                                            <td>
                                                @switch($appointment->status)
                                                    @case('pending')
                                                        <span class="badge bg-warning">معلق</span>
                                                        @break
                                                    @case('confirmed')
                                                        <span class="badge bg-success">مؤكد</span>
                                                        @break
                                                    @case('completed')
                                                        <span class="badge bg-primary">مكتمل</span>
                                                        @break
                                                    @case('cancelled')
                                                        <span class="badge bg-danger">ملغى</span>
                                                        @break
                                                @endswitch
                                            </td>
                                            <td>
                                                @if($appointment->notes)
                                                    <small>{{ Str::limit($appointment->notes, 50) }}</small>
                                                @else
                                                    <span class="text-muted">لا توجد ملاحظات</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('admin.appointments.show', $appointment) }}" 
                                                       class="btn btn-sm btn-info" title="عرض">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('admin.appointments.edit', $appointment) }}" 
                                                       class="btn btn-sm btn-warning" title="تعديل">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <a href="{{ route('admin.appointments.manage', $appointment) }}" 
                                                       class="btn btn-sm btn-success" title="إدارة الحالة">
                                                        <i class="fas fa-cogs"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-center">
                            {{ $appointments->appends(request()->query())->links() }}
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">لا توجد مواعيد قادمة</h5>
                            <p class="text-muted">لم يتم العثور على أي مواعيد قادمة بناءً على الفلاتر المحددة.</p>
                            <a href="{{ route('admin.appointments.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus"></i> حجز موعد جديد
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="fas fa-redo"></i> مواعيد المراجعة</h2>
                <div class="btn-group">
                    <a href="{{ route('admin.appointments.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> حجز موعد جديد
                    </a>
                    <a href="{{ route('admin.appointments.index') }}" class="btn btn-secondary">
                        <i class="fas fa-list"></i> جميع المواعيد
                    </a>
                    <a href="{{ route('admin.appointments.upcoming') }}" class="btn btn-info">
                        <i class="fas fa-clock"></i> المواعيد القادمة
                    </a>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4><i class="fas fa-calendar-alt"></i> مواعيد المراجعة</h4>
                        <form action="{{ route('admin.appointments.followups') }}" method="GET" class="d-flex">
                            <input type="date" name="start_date" class="form-control me-2"
                                   value="{{ request()->get('start_date', Carbon\Carbon::now()->startOfMonth()->format('Y-m-d')) }}">
                            <input type="date" name="end_date" class="form-control me-2"
                                   value="{{ request()->get('end_date', Carbon\Carbon::now()->endOfMonth()->format('Y-m-d')) }}">
                            <select name="doctor_id" class="form-control me-2">
                                <option value="">جميع الأطباء</option>
                                @foreach($doctors as $doctor)
                                    <option value="{{ $doctor->id }}" {{ request()->get('doctor_id') == $doctor->id ? 'selected' : '' }}>
                                        {{ $doctor->user->name }}
                                    </option>
                                @endforeach
                            </select>
                            <select name="status" class="form-control me-2">
                                <option value="">جميع الحالات</option>
                                <option value="pending" {{ request()->get('status') == 'pending' ? 'selected' : '' }}>معلق</option>
                                <option value="confirmed" {{ request()->get('status') == 'confirmed' ? 'selected' : '' }}>مؤكد</option>
                                <option value="completed" {{ request()->get('status') == 'completed' ? 'selected' : '' }}>مكتمل</option>
                                <option value="cancelled" {{ request()->get('status') == 'cancelled' ? 'selected' : '' }}>ملغى</option>
                            </select>
                            <button type="submit" class="btn btn-secondary">
                                <i class="fas fa-filter"></i> فلترة
                            </button>
                        </form>
                    </div>
                </div>
                <div class="card-body">
                    @if($appointments->count() > 0)
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i>
                            <strong>ملاحظة:</strong> هذه الصفحة تعرض فقط مواعيد المراجعة التي تم إنشاؤها تلقائياً من الروشتات الطبية.
                        </div>

                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>المريض</th>
                                        <th>الطبيب</th>
                                        <th>الخدمة</th>
                                        <th>تاريخ ووقت الموعد</th>
                                        <th>سبب المراجعة</th>
                                        <th>الحالة</th>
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
                                                @if(\Carbon\Carbon::parse($appointment->appointment_time)->isFuture())
                                                    <small class="text-success">{{ \Carbon\Carbon::parse($appointment->appointment_time)->diffForHumans() }}</small>
                                                @else
                                                    <small class="text-muted">{{ \Carbon\Carbon::parse($appointment->appointment_time)->diffForHumans() }}</small>
                                                @endif
                                            </td>
                                            <td>
                                                @if($appointment->notes)
                                                    <small class="text-info">{{ str_replace('موعد مراجعة - ', '', $appointment->notes) }}</small>
                                                @else
                                                    <span class="text-muted">متابعة الحالة</span>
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
                            <h5 class="text-muted">لا توجد مواعيد مراجعة</h5>
                            <p class="text-muted">لم يتم العثور على أي مواعيد مراجعة بناءً على الفلاتر المحددة.</p>
                            <p class="text-info">
                                <i class="fas fa-lightbulb"></i>
                                <strong>نصيحة:</strong> يتم إنشاء مواعيد المراجعة تلقائياً عند إضافة تاريخ المراجعة في الروشتات الطبية.
                            </p>
                            <a href="{{ route('admin.prescriptions.create') }}" class="btn btn-primary">
                                <i class="fas fa-prescription"></i> إنشاء روشتة جديدة
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


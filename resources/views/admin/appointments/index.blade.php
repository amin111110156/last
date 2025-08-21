@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="fas fa-calendar-check"></i> إدارة المواعيد</h2>
                <div class="btn-group">
                    <a href="{{ route('admin.appointments.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> حجز موعد جديد
                    </a>
                    <a href="{{ route('admin.doctors.schedule.index') }}" class="btn btn-info">
                        <i class="fas fa-calendar-alt"></i> جداول الأطباء
                    </a>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4><i class="fas fa-calendar-alt"></i> قائمة المواعيد</h4>
                        <form action="{{ route('admin.appointments.index') }}" method="GET" class="d-flex">
                            <input type="date" name="start_date" class="form-control me-2"
                                   value="{{ request()->get('start_date', Carbon\Carbon::now()->startOfMonth()->format('Y-m-d')) }}">
                            <input type="date" name="end_date" class="form-control me-2"
                                   value="{{ request()->get('end_date', Carbon\Carbon::now()->endOfMonth()->format('Y-m-d')) }}">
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
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>المريض</th>
                                        <th>الطبيب</th>
                                        <th>الخدمة</th>
                                        <th>تاريخ ووقت الموعد</th>
                                        <th>الحالة</th>
                                        <th>الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($appointments as $appointment)
                                    <tr>
                                        <td>
                                            <strong>{{ $appointment->patient->user->name }}</strong>
                                            <br>
                                            <small class="text-muted">{{ $appointment->patient->phone }}</small>
                                        </td>
                                        <td>
                                            <strong>{{ $appointment->doctor->user->name }}</strong>
                                            <br>
                                            <small class="text-muted">{{ $appointment->doctor->specialization }}</small>
                                        </td>
                                        <td>
                                            @if($appointment->service)
                                                {{ $appointment->service->name }}
                                                <br>
                                                <small class="text-muted">{{ number_format($appointment->service->price, 2) }} ج.م</small>
                                            @else
                                                <span class="text-muted">بدون خدمة</span>
                                            @endif
                                        </td>
                                        <td>
                                            <strong>{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('Y-m-d') }}</strong>
                                            <br>
                                            <small class="text-primary">{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('g:i A') }}</small>
                                        </td>
                                        <td>
                                            @if($appointment->status === 'pending')
                                                <span class="badge bg-warning">معلق</span>
                                            @elseif($appointment->status === 'confirmed')
                                                <span class="badge bg-primary">مؤكد</span>
                                            @elseif($appointment->status === 'completed')
                                                <span class="badge bg-success">مكتمل</span>
                                            @elseif($appointment->status === 'cancelled')
                                                <span class="badge bg-danger">ملغى</span>
                                            @else
                                                <span class="badge bg-secondary">{{ $appointment->status }}</span>
                                            @endif
                                            
                                            @if($appointment->is_today)
                                                <br><small class="badge bg-info">اليوم</small>
                                            @endif
                                            
                                            @if($appointment->is_past && $appointment->status !== 'completed' && $appointment->status !== 'cancelled')
                                                <br><small class="badge bg-danger">متأخر</small>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm" role="group">
                                                <a href="{{ route('admin.appointments.show', $appointment) }}" class="btn btn-sm btn-info" title="عرض">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.appointments.edit', $appointment) }}" class="btn btn-sm btn-warning" title="تعديل">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                
                                                @if($appointment->status !== 'completed' && $appointment->status !== 'cancelled')
                                                    <a href="{{ route('admin.appointments.manage', $appointment) }}" class="btn btn-sm btn-success" title="إدارة الحالة">
                                                        <i class="fas fa-cog"></i>
                                                    </a>
                                                @endif
                                                
                                                <form action="{{ route('admin.appointments.destroy', $appointment) }}" method="POST" style="display: inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" title="حذف"
                                                            onclick="return confirm('هل أنت متأكد من حذف هذا الموعد؟')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                            
                                            @if($appointment->prescription)
                                                <br>
                                                <a href="{{ route('admin.prescriptions.show', $appointment->prescription) }}" class="btn btn-sm btn-primary mt-1" title="الروشة">
                                                    <i class="fas fa-prescription"></i> روشة
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="d-flex justify-content-center">
                            {{ $appointments->appends(request()->query())->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                            <h4 class="text-muted">لا توجد مواعيد</h4>
                            <p class="text-muted">لا توجد مواعيد مجدولة في الفترة المحددة</p>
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
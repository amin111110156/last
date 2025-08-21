@extends('layouts.admin')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-user-clock"></i> إدارة الحضور والانصراف - {{ $employee->user->name }}</h2>
            <a href="{{ route('admin.employees.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> رجوع
            </a>
        </div>

        {{-- أزرار الحضور والانصراف --}}
        <div class="mb-4">
            <form action="{{ route('admin.employees.checkIn', $employee) }}" method="POST" class="d-inline-block me-2">
                @csrf
                <input type="hidden" name="date" value="{{ now()->format('Y-m-d') }}">
                <input type="time" name="check_in" class="form-control d-inline-block w-auto" required>
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-sign-in-alt"></i> تسجيل حضور
                </button>
            </form>

            <form action="{{ route('admin.employees.checkOut', $employee) }}" method="POST" class="d-inline-block">
                @csrf
                <input type="hidden" name="date" value="{{ now()->format('Y-m-d') }}">
                <input type="time" name="check_out" class="form-control d-inline-block w-auto" required>
                <button type="submit" class="btn btn-warning">
                    <i class="fas fa-sign-out-alt"></i> تسجيل انصراف
                </button>
            </form>
        </div>

        {{-- جدول الحضور --}}
        <div class="card">
            <div class="card-header">
                <h4><i class="fas fa-calendar-check"></i> سجل الحضور والانصراف</h4>
            </div>
            <div class="card-body">
                @if($attendances->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>التاريخ</th>
                                    <th>وقت الحضور</th>
                                    <th>وقت الانصراف</th>
                                    <th>الحالة</th>
                                    <th>المدة</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($attendances as $attendance)
                                <tr>
                                    <td>{{ $attendance->date->format('Y-m-d') }}</td>
                                    <td>{{ $attendance->check_in ? $attendance->check_in->format('H:i') : '-' }}</td>
                                    <td>{{ $attendance->check_out ? $attendance->check_out->format('H:i') : '-' }}</td>
                                    <td>
                                        @switch($attendance->status)
                                            @case('present')
                                                <span class="badge bg-success">حاضر</span>
                                                @break
                                            @case('absent')
                                                <span class="badge bg-danger">غائب</span>
                                                @break
                                            @case('late')
                                                <span class="badge bg-warning">متأخر</span>
                                                @break
                                            @case('early_leave')
                                                <span class="badge bg-info">انصراف مبكر</span>
                                                @break
                                        @endswitch
                                    </td>
                                    <td>
                                        @if($attendance->check_in && $attendance->check_out)
                                            {{ $attendance->check_out->diffInHours($attendance->check_in) }} ساعة
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('admin.employees.attendance.edit', [$employee, $attendance]) }}" 
                                               class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i> تعديل
                                            </a>
                                            <form action="{{ route('admin.employees.attendance.destroy', [$employee, $attendance]) }}" 
                                                  method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" 
                                                        onclick="return confirm('هل أنت متأكد من حذف هذا السجل؟')">
                                                    <i class="fas fa-trash"></i> حذف
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-center mt-4">
                        {{ $attendances->links() }}
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-user-clock fa-3x text-muted mb-3"></i>
                        <h4>لا توجد سجلات حضور وانصراف</h4>
                        <p class="text-muted">يمكنك تسجيل الحضور والانصراف باستخدام الأزرار أعلاه</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

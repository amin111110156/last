@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">

            {{-- العنوان وزر الرجوع --}}
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="fas fa-user-clock"></i> حضور وانصراف الموظف - {{ $employee->user->name }}</h2>
                <a href="{{ route('admin.employees.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-right"></i> رجوع
                </a>
            </div>

            {{-- فلترة السجلات --}}
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4><i class="fas fa-calendar-check"></i> سجل الحضور والانصراف</h4>
                    <form action="{{ route('admin.employees.attendance', $employee) }}" method="GET" class="d-flex">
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
                                        <td>{{ \Carbon\Carbon::parse($attendance->date)->format('Y-m-d') }}</td>
                                        <td>{{ $attendance->check_in ? \Carbon\Carbon::parse($attendance->check_in)->format('H:i') : '-' }}</td>
                                        <td>{{ $attendance->check_out ? \Carbon\Carbon::parse($attendance->check_out)->format('H:i') : '-' }}</td>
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
                                            @php
                                                $checkIn = $attendance->check_in ? \Carbon\Carbon::parse($attendance->check_in) : null;
                                                $checkOut = $attendance->check_out ? \Carbon\Carbon::parse($attendance->check_out) : null;

                                                if($checkIn && $checkOut){
                                                    // إذا كان وقت الانصراف قبل وقت الحضور، أضف يوم كامل
                                                    if ($checkOut->lt($checkIn)) {
                                                        $checkOut->addDay();
                                                    }

                                                    $diff = $checkOut->diff($checkIn);
                                                    $hours = $diff->h + ($diff->days * 24);
                                                    $minutes = $diff->i;
                                                }
                                            @endphp
                                            {{ $checkIn && $checkOut ? $hours . ' ساعة ' . $minutes . ' دقيقة' : '-' }}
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
                            <p class="text-muted">يمكنك تسجيل الحضور أو الانصراف يدويًا</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- تسجيل الحضور والانصراف منفصل --}}
            <div class="card mb-4">
                <div class="card-header">
                    <h4><i class="fas fa-plus-circle"></i> تسجيل الحضور أو الانصراف</h4>
                </div>
                <div class="card-body">
                    {{-- تسجيل حضور --}}
                    <form action="{{ route('admin.employees.checkIn', $employee) }}" method="POST" class="mb-4">
                        @csrf
                        <div class="row g-3 align-items-end">
                            <div class="col-md-4">
                                <label for="check_in_date" class="form-label">التاريخ</label>
                                <input type="date" name="date" id="check_in_date" class="form-control" 
                                       value="{{ now()->format('Y-m-d') }}" required>
                            </div>
                            <div class="col-md-4">
                                <label for="check_in_time" class="form-label">وقت الحضور</label>
                                <input type="time" name="check_in" id="check_in_time" class="form-control">
                            </div>
                            <div class="col-md-4 d-flex align-items-end">
                                <button type="submit" class="btn btn-success w-100">
                                    <i class="fas fa-sign-in-alt"></i> تسجيل حضور
                                </button>
                            </div>
                        </div>
                    </form>

                    <hr>

                    {{-- تسجيل انصراف --}}
                    <form action="{{ route('admin.employees.checkOut', $employee) }}" method="POST">
                        @csrf
                        <div class="row g-3 align-items-end">
                            <div class="col-md-4">
                                <label for="check_out_date" class="form-label">التاريخ</label>
                                <input type="date" name="date" id="check_out_date" class="form-control" 
                                       value="{{ now()->format('Y-m-d') }}" required>
                            </div>
                            <div class="col-md-4">
                                <label for="check_out_time" class="form-label">وقت الانصراف</label>
                                <input type="time" name="check_out" id="check_out_time" class="form-control">
                            </div>
                            <div class="col-md-4 d-flex align-items-end">
                                <button type="submit" class="btn btn-danger w-100">
                                    <i class="fas fa-sign-out-alt"></i> تسجيل انصراف
                                </button>
                            </div>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection

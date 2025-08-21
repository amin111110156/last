@extends('layouts.admin')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-umbrella-beach"></i> إجازات الموظف - {{ $employee->first_name }} {{ $employee->last_name }}</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#leaveModal">
                <i class="fas fa-plus"></i> تقديم طلب إجازة جديد
            </button>
        </div>

        <div class="card">
            <div class="card-body">
                <h5><i class="fas fa-list"></i> سجل الإجازات</h5>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>نوع الإجازة</th>
                                <th>من تاريخ</th>
                                <th>إلى تاريخ</th>
                                <th>عدد الأيام</th>
                                <th>السبب</th>
                                <th>الحالة</th>
                                <th>الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($leaves as $leave)
                            <tr>
                                <td>{{ $leave->leave_type }}</td>
                                <td>{{ $leave->start_date->format('Y-m-d') }}</td>
                                <td>{{ $leave->end_date->format('Y-m-d') }}</td>
                                <td>{{ $leave->start_date->diffInDays($leave->end_date) + 1 }} يوم</td>
                                <td>{{ $leave->reason }}</td>
                                <td>
                                    @switch($leave->status)
                                        @case('pending')
                                            <span class="badge bg-warning">معلق</span>
                                            @break
                                        @case('approved')
                                            <span class="badge bg-success">موافق عليه</span>
                                            @break
                                        @case('rejected')
                                            <span class="badge bg-danger">مرفوض</span>
                                            @break
                                    @endswitch
                                </td>
                                <td>
                                    @if($leave->status == 'pending')
                                        <form action="{{ route('admin.employees.approveLeave', $leave) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success">
                                                <i class="fas fa-check"></i> موافقة
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.employees.rejectLeave', $leave) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="fas fa-times"></i> رفض
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center">لا توجد إجازات مسجلة</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-between mt-3">
            <a href="{{ route('admin.employees.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-right"></i> رجوع للموظفين
            </a>
        </div>
    </div>
</div>

<!-- Modal تقديم طلب إجازة -->
<div class="modal fade" id="leaveModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.employees.storeLeave', $employee) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">طلب إجازة جديد</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="leave_type" class="form-label">نوع الإجازة</label>
                        <select name="leave_type" id="leave_type" class="form-select" required>
                            <option value="">اختر نوع الإجازة</option>
                            <option value="annual">إجازة سنوية</option>
                            <option value="sick">إجازة مرضية</option>
                            <option value="casual">إجازة عارضة</option>
                            <option value="maternity">إجازة أمومة</option>
                            <option value="paternity">إجازة أبوة</option>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="start_date" class="form-label">من تاريخ</label>
                                <input type="date" name="start_date" id="start_date" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="end_date" class="form-label">إلى تاريخ</label>
                                <input type="date" name="end_date" id="end_date" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="reason" class="form-label">السبب</label>
                        <textarea name="reason" id="reason" class="form-control" rows="3" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-primary">تقديم الطلب</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
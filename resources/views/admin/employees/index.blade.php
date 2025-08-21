@extends('layouts.admin')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-users"></i> إدارة الموظفين</h2>
            <a href="{{ route('admin.employees.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> إضافة موظف جديد
            </a>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>رقم الموظف</th>
                                <th>الاسم</th>
                                <th>البريد الإلكتروني</th>
                                <th>الهاتف</th>
                                <th>القسم</th>
                                <th>المنصب</th>
                                <th>الراتب</th>
                                <th>تاريخ التوظيف</th>
                                <th>الحالة</th>
                                <th>الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($employees as $employee)
                            <tr>
                                <td>{{ $employee->employee_id }}</td>
                                <td>{{ $employee->first_name }} {{ $employee->last_name }}</td>
                                <td>{{ $employee->email }}</td>
                                <td>{{ $employee->phone }}</td>
                                <td>{{ $employee->department }}</td>
                                <td>{{ $employee->position }}</td>
                                <td>{{ number_format($employee->salary, 2) }} ج.م</td>
                                <td>{{ $employee->hire_date->format('Y-m-d') }}</td>
                                <td>
                                    @switch($employee->status)
                                        @case('active')
                                            <span class="badge bg-success">نشط</span>
                                            @break
                                        @case('inactive')
                                            <span class="badge bg-secondary">غير نشط</span>
                                            @break
                                        @case('suspended')
                                            <span class="badge bg-danger">موقوف</span>
                                            @break
                                    @endswitch
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.employees.edit', $employee) }}" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i> تعديل
                                        </a>
                                        <a href="{{ route('admin.employees.attendance', $employee) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-clock"></i> الحضور
                                        </a>
                                        <a href="{{ route('admin.employees.leaves', $employee) }}" class="btn btn-sm btn-success">
                                            <i class="fas fa-umbrella-beach"></i> الإجازات
                                        </a>
                                        <a href="{{ route('admin.employees.salaries', $employee) }}" class="btn btn-sm btn-primary">
                                            <i class="fas fa-money-bill"></i> الرواتب
                                        </a>
                                        <form action="{{ route('admin.employees.destroy', $employee) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد من حذف هذا الموظف؟')">
                                                <i class="fas fa-trash"></i> حذف
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="10" class="text-center">لا توجد موظفين</td>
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

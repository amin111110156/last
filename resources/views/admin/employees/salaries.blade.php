@extends('layouts.admin')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-money-bill"></i> رواتب الموظف - {{ $employee->first_name }} {{ $employee->last_name }}</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#salaryModal">
                <i class="fas fa-plus"></i> إضافة راتب جديد
            </button>
        </div>

        <div class="card">
            <div class="card-body">
                <h5><i class="fas fa-list"></i> سجل الرواتب</h5>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>شهر الراتب</th>
                                <th>الراتب الأساسي</th>
                                <th>البدلات</th>
                                <th>الخصومات</th>
                                <th>الراتب الصافي</th>
                                <th>تاريخ الدفع</th>
                                <th>طريقة الدفع</th>
                                <th>الحالة</th>
                                <th>الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($salaries as $salary)
                            <tr>
                                <td>{{ $salary->salary_month->format('Y-m') }}</td>
                                <td>{{ number_format($salary->basic_salary, 2) }} ج.م</td>
                                <td>{{ number_format($salary->allowances, 2) }} ج.م</td>
                                <td>{{ number_format($salary->deductions, 2) }} ج.م</td>
                                <td>{{ number_format($salary->net_salary, 2) }} ج.م</td>
                                <td>{{ $salary->payment_date ? $salary->payment_date->format('Y-m-d') : '-' }}</td>
                                <td>{{ $salary->payment_method ?? '-' }}</td>
                                <td>
                                    @switch($salary->status)
                                        @case('pending')
                                            <span class="badge bg-warning">معلق</span>
                                            @break
                                        @case('paid')
                                            <span class="badge bg-success">مدفوع</span>
                                            @break
                                        @case('cancelled')
                                            <span class="badge bg-danger">ملغى</span>
                                            @break
                                    @endswitch
                                </td>
                                <td>
                                    @if($salary->status == 'pending')
                                        <form action="{{ route('admin.employees.paySalary', $salary) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success">
                                                <i class="fas fa-check"></i> دفع
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="text-center">لا توجد رواتب مسجلة</td>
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

<!-- Modal إضافة راتب جديد -->
<div class="modal fade" id="salaryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.employees.storeSalary', $employee) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">إضافة راتب جديد</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="salary_month" class="form-label">شهر الراتب</label>
                        <input type="month" name="salary_month" id="salary_month" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="basic_salary" class="form-label">الراتب الأساسي</label>
                        <input type="number" step="0.01" name="basic_salary" id="basic_salary" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="allowances" class="form-label">البدلات</label>
                        <input type="number" step="0.01" name="allowances" id="allowances" class="form-control" value="0">
                    </div>
                    <div class="mb-3">
                        <label for="deductions" class="form-label">الخصومات</label>
                        <input type="number" step="0.01" name="deductions" id="deductions" class="form-control" value="0">
                    </div>
                    <div class="mb-3">
                        <label for="payment_method" class="form-label">طريقة الدفع</label>
                        <select name="payment_method" id="payment_method" class="form-select">
                            <option value="">اختر طريقة الدفع</option>
                            <option value="cash">نقداً</option>
                            <option value="bank_transfer">تحويل بنكي</option>
                            <option value="check">شيك</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-primary">حفظ الراتب</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
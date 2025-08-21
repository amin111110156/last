@extends('layouts.admin')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4><i class="fas fa-user-edit"></i> تعديل الموظف #{{ $employee->employee_id }}</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.employees.update', $employee) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="first_name" class="form-label">الاسم الأول</label>
                                <input type="text" name="first_name" id="first_name" class="form-control" value="{{ $employee->first_name }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="last_name" class="form-label">اسم العائلة</label>
                                <input type="text" name="last_name" id="last_name" class="form-control" value="{{ $employee->last_name }}" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="email" class="form-label">البريد الإلكتروني</label>
                                <input type="email" name="email" id="email" class="form-control" value="{{ $employee->email }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="phone" class="form-label">رقم الهاتف</label>
                                <input type="text" name="phone" id="phone" class="form-control" value="{{ $employee->phone }}" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="department" class="form-label">القسم</label>
                                <input type="text" name="department" id="department" class="form-control" value="{{ $employee->department }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="position" class="form-label">المنصب</label>
                                <input type="text" name="position" id="position" class="form-control" value="{{ $employee->position }}" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="salary" class="form-label">الراتب الأساسي</label>
                                <input type="number" step="0.01" name="salary" id="salary" class="form-control" value="{{ $employee->salary }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="hire_date" class="form-label">تاريخ التوظيف</label>
                                <input type="date" name="hire_date" id="hire_date" class="form-control" value="{{ $employee->hire_date->format('Y-m-d') }}" required>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="birth_date" class="form-label">تاريخ الميلاد</label>
                        <input type="date" name="birth_date" id="birth_date" class="form-control" value="{{ $employee->birth_date->format('Y-m-d') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label">العنوان</label>
                        <textarea name="address" id="address" class="form-control" rows="3" required>{{ $employee->address }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">الحالة</label>
                        <select name="status" id="status" class="form-select" required>
                            <option value="active" {{ $employee->status == 'active' ? 'selected' : '' }}>نشط</option>
                            <option value="inactive" {{ $employee->status == 'inactive' ? 'selected' : '' }}>غير نشط</option>
                            <option value="suspended" {{ $employee->status == 'suspended' ? 'selected' : '' }}>موقوف</option>
                        </select>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.employees.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-right"></i> رجوع
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> تحديث الموظف
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
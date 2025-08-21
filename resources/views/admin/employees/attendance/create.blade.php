@extends('layouts.admin')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4><i class="fas fa-plus-circle"></i> تسجيل حضور وانصراف جديد - {{ $employee->user->name }}</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.employees.recordAttendance', $employee) }}" method="POST">
                    @csrf
                    
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="date" class="form-label">التاريخ</label>
                                <input type="date" name="date" id="date" class="form-control" value="{{ old('date', now()->format('Y-m-d')) }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="status" class="form-label">الحالة</label>
                                <select name="status" id="status" class="form-select" required>
                                    <option value="">اختر الحالة</option>
                                    <option value="present">حاضر</option>
                                    <option value="absent">غائب</option>
                                    <option value="late">متأخر</option>
                                    <option value="early_leave">انصراف مبكر</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="check_in" class="form-label">وقت الحضور</label>
                                <input type="time" name="check_in" id="check_in" class="form-control" value="{{ old('check_in') }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="check_out" class="form-label">وقت الانصراف</label>
                                <input type="time" name="check_out" id="check_out" class="form-control" value="{{ old('check_out') }}">
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.employees.attendance', $employee) }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-right"></i> رجوع
                        </a>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save"></i> تسجيل الحضور
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
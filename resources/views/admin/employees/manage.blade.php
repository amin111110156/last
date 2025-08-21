@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4><i class="fas fa-user-clock"></i> إدارة حالة الحضور - {{ $employee->user->name }}</h4>
                    <a href="{{ route('admin.employees.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-right"></i> رجوع
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.employees.update-status', $employee) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label for="status" class="form-label">اختر حالة الحضور</label>
                            <select name="status" id="status" class="form-select" required>
                                <option value="">اختر الحالة</option>
                                <option value="present" {{ old('status', $employee->status) == 'present' ? 'selected' : '' }}>حضر</option>
                                <option value="absent" {{ old('status', $employee->status) == 'absent' ? 'selected' : '' }}>غياب</option>
                                <option value="late" {{ old('status', $employee->status) == 'late' ? 'selected' : '' }}>تأخر</option>
                                <option value="early_leave" {{ old('status', $employee->status) == 'early_leave' ? 'selected' : '' }}>انصراف مبكر</option>
                            </select>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.employees.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-right"></i> رجوع
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save"></i> حفظ الحالة
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
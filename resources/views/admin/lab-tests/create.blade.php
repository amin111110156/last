@extends('layouts.admin')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4><i class="fas fa-flask"></i> طلب تحليل جديد</h4>
                <a href="{{ route('admin.lab-tests.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-right"></i> رجوع
                </a>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.lab-tests.store') }}" method="POST">
                    @csrf
                    
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="appointment_id" class="form-label">اختر الموعد</label>
                                <select name="appointment_id" id="appointment_id" class="form-select" required>
                                    <option value="">اختر الموعد</option>
                                    @foreach($appointments as $appointment)
                                        <option value="{{ $appointment->id }}">
                                            #{{ $appointment->id }} - {{ $appointment->patient->user->name }} - 
                                            {{ $appointment->doctor->user->name }} - 
                                            {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('Y-m-d H:i') }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="test_type" class="form-label">نوع التحليل</label>
                                <select name="test_type" id="test_type" class="form-select" required>
                                    <option value="">اختر نوع التحليل</option>
                                    <option value="lab">مختبر</option>
                                    <option value="xray">أشعة</option>
                                    <option value="mri">رنين مغناطيسي</option>
                                    <option value="ct_scan">أشعة مقطعية</option>
                                    <option value="ultrasound">سونار</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="test_name" class="form-label">اسم التحليل</label>
                                <input type="text" name="test_name" id="test_name" class="form-control" required>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label">الوصف</label>
                        <textarea name="description" id="description" class="form-control" rows="3"></textarea>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.lab-tests.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-right"></i> رجوع
                        </a>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save"></i> حفظ الطلب
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
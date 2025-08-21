@extends('layouts.admin')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4><i class="fas fa-video-plus"></i> جدولة استشارة عن بُعد</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.teleconsultations.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="patient_id" class="form-label">اختر المريض</label>
                        <select name="patient_id" id="patient_id" class="form-select" required>
                            <option value="">اختر المريض</option>
                            @foreach($patients as $patient)
                                <option value="{{ $patient->id }}">{{ $patient->user->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="doctor_id" class="form-label">اختر الطبيب</label>
                        <select name="doctor_id" id="doctor_id" class="form-select" required>
                            <option value="">اختر الطبيب</option>
                            @foreach($doctors as $doctor)
                                <option value="{{ $doctor->id }}">{{ $doctor->user->name }} - {{ $doctor->specialization }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="scheduled_at" class="form-label">تاريخ ووقت الاستشارة</label>
                        <input type="datetime-local" name="scheduled_at" id="scheduled_at" class="form-control" required min="{{ now()->addHour()->format('Y-m-d\TH:i') }}">
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="form-label">ملاحظات</label>
                        <textarea name="notes" id="notes" class="form-control" rows="3"></textarea>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.teleconsultations.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-right"></i> رجوع
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-calendar-plus"></i> جدولة الاستشارة
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
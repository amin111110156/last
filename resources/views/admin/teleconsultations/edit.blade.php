@extends('layouts.admin')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4><i class="fas fa-edit"></i> تعديل الاستشارة #{{ $teleconsultation->id }}</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.teleconsultations.update', $teleconsultation) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="patient_id" class="form-label">اختر المريض</label>
                        <select name="patient_id" id="patient_id" class="form-select" required>
                            @foreach($patients as $patient)
                                <option value="{{ $patient->id }}" {{ $teleconsultation->patient_id == $patient->id ? 'selected' : '' }}>{{ $patient->user->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="doctor_id" class="form-label">اختر الطبيب</label>
                        <select name="doctor_id" id="doctor_id" class="form-select" required>
                            @foreach($doctors as $doctor)
                                <option value="{{ $doctor->id }}" {{ $teleconsultation->doctor_id == $doctor->id ? 'selected' : '' }}>{{ $doctor->user->name }} - {{ $doctor->specialization }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="scheduled_at" class="form-label">تاريخ ووقت الاستشارة</label>
                        <input type="datetime-local" name="scheduled_at" id="scheduled_at" class="form-control" 
                               value="{{ $teleconsultation->scheduled_at->format('Y-m-d\TH:i') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">الحالة</label>
                        <select name="status" id="status" class="form-select" required>
                            <option value="scheduled" {{ $teleconsultation->status == 'scheduled' ? 'selected' : '' }}>مجدولة</option>
                            <option value="in_progress" {{ $teleconsultation->status == 'in_progress' ? 'selected' : '' }}>قيد التنفيذ</option>
                            <option value="completed" {{ $teleconsultation->status == 'completed' ? 'selected' : '' }}>مكتملة</option>
                            <option value="cancelled" {{ $teleconsultation->status == 'cancelled' ? 'selected' : '' }}>ملغاة</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="form-label">ملاحظات</label>
                        <textarea name="notes" id="notes" class="form-control" rows="3">{{ $teleconsultation->notes }}</textarea>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.teleconsultations.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-right"></i> رجوع
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> تحديث الاستشارة
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
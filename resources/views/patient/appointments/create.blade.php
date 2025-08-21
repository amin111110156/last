@extends('layouts.patient')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4><i class="fas fa-calendar-plus"></i> حجز موعد جديد</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('patient.appointments.store') }}" method="POST">
                    @csrf
                    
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
                        <label for="service_id" class="form-label">اختر الخدمة (اختياري)</label>
                        <select name="service_id" id="service_id" class="form-select">
                            <option value="">بدون خدمة محددة</option>
                            @foreach($services as $service)
                                <option value="{{ $service->id }}">{{ $service->name }} - {{ number_format($service->price, 2) }} ج.م</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="appointment_time" class="form-label">تاريخ ووقت الموعد</label>
                        <input type="datetime-local" name="appointment_time" id="appointment_time" class="form-control" required min="{{ now()->addHour()->format('Y-m-d\TH:i') }}">
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('patient.appointments.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-right"></i> رجوع
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-calendar-check"></i> حجز الموعد
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@extends('layouts.patient')

@section('content')
<div class="container">
    <h1>مرحباً {{ auth()->user()->name }}</h1>
    <p>هذه لوحة التحكم الخاصة بك</p>

    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">المواعيد القادمة</div>
                <div class="card-body">
                    @forelse($appointments as $appointment)
                        <div class="mb-2">
                            <strong>{{ $appointment->doctor->user->name }}</strong><br>
                            {{ $appointment->appointment_time }}<br>
                            <span class="badge bg-{{ $appointment->status == 'confirmed' ? 'success' : 'warning' }}">
                                {{ $appointment->status == 'confirmed' ? 'مؤكد' : 'معلق' }}
                            </span>
                        </div>
                    @empty
                        <p>لا توجد مواعيد قادمة</p>
                    @endforelse
                    <a href="{{ route('patient.appointments.index') }}" class="btn btn-primary btn-sm">عرض الكل</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">آخر الروشتات</div>
                <div class="card-body">
                    @forelse($prescriptions as $prescription)
                        <div class="mb-2">
                            <strong>روشته رقم: {{ $prescription->id }}</strong><br>
                            الطبيب: {{ $prescription->appointment->doctor->user->name }}<br>
                            {{ $prescription->created_at->format('Y-m-d') }}
                        </div>
                    @empty
                        <p>لا توجد روشتات</p>
                    @endforelse
                    <a href="{{ route('patient.prescriptions.index') }}" class="btn btn-primary btn-sm">عرض الكل</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">الفواتير</div>
                <div class="card-body">
                    @forelse($invoices as $invoice)
                        <div class="mb-2">
                            <strong>فاتورة رقم: {{ $invoice->id }}</strong><br>
                            المبلغ: {{ number_format($invoice->total_amount, 2) }} ج.م<br>
                            <span class="badge bg-{{ $invoice->status == 'paid' ? 'success' : ($invoice->status == 'partial' ? 'warning' : 'danger') }}">
                                {{ $invoice->status == 'paid' ? 'مدفوعة' : ($invoice->status == 'partial' ? 'مدفوعة جزئياً' : 'غير مدفوعة') }}
                            </span>
                        </div>
                    @empty
                        <p>لا توجد فواتير</p>
                    @endforelse
                    <a href="{{ route('patient.invoices.index') }}" class="btn btn-primary btn-sm">عرض الكل</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
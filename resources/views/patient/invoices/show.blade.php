@extends('layouts.patient')

@section('content')
<div class="row">
    <div class="col-md-10 mx-auto">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4><i class="fas fa-file-invoice-dollar"></i> فاتورة رقم #{{ $invoice->id }}</h4>
                <button onclick="window.print()" class="btn btn-outline-primary">
                    <i class="fas fa-print"></i> طباعة
                </button>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h5><i class="fas fa-user"></i> معلومات المريض</h5>
                        <p><strong>الاسم:</strong> {{ $invoice->appointment->patient->user->name }}</p>
                        <p><strong>رقم الهاتف:</strong> {{ $invoice->appointment->patient->phone }}</p>
                    </div>
                    <div class="col-md-6">
                        <h5><i class="fas fa-info-circle"></i> معلومات الفاتورة</h5>
                        <p><strong>رقم الفاتورة:</strong> {{ $invoice->id }}</p>
                        <p><strong>التاريخ:</strong> {{ $invoice->created_at->format('Y-m-d') }}</p>
                        <p><strong>الحالة:</strong> 
                            @switch($invoice->status)
                                @case('paid')
                                    <span class="badge bg-success">مدفوعة</span>
                                    @break
                                @case('partial')
                                    <span class="badge bg-warning">مدفوعة جزئياً</span>
                                    @break
                                @case('unpaid')
                                    <span class="badge bg-danger">غير مدفوعة</span>
                                    @break
                            @endswitch
                        </p>
                    </div>
                </div>

                <h5><i class="fas fa-file-medical"></i> تفاصيل الخدمة</h5>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>الخدمة</th>
                                <th>السعر</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>{{ $invoice->appointment->service->name ?? 'بدون خدمة' }}</td>
                                <td>{{ number_format($invoice->appointment->service->price ?? 0, 2) }} ج.م</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <h5><i class="fas fa-money-bill-wave"></i> تفاصيل الدفع</h5>
                        @if($invoice->payments->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>التاريخ</th>
                                            <th>المبلغ</th>
                                            <th>الطريقة</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($invoice->payments as $payment)
                                        <tr>
                                            <td>{{ $payment->created_at->format('Y-m-d') }}</td>
                                            <td>{{ number_format($payment->amount, 2) }} ج.م</td>
                                            <td>
                                                @switch($payment->method)
                                                    @case('cash')
                                                        نقداً
                                                        @break
                                                    @case('card')
                                                        بطاقة
                                                        @break
                                                    @case('bank')
                                                        تحويل بنكي
                                                        @break
                                                @endswitch
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-muted">لا توجد مدفوعات حتى الآن</p>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <h5><i class="fas fa-calculator"></i> الإجماليات</h5>
                        <table class="table">
                            <tr>
                                <td><strong>المبلغ الإجمالي:</strong></td>
                                <td>{{ number_format($invoice->total_amount, 2) }} ج.م</td>
                            </tr>
                            <tr>
                                <td><strong>الخصم:</strong></td>
                                <td>{{ number_format($invoice->discount, 2) }} ج.م</td>
                            </tr>
                            <tr>
                                <td><strong>الضريبة:</strong></td>
                                <td>{{ number_format($invoice->tax, 2) }} ج.م</td>
                            </tr>
                            <tr>
                                <td><strong>المدفوع:</strong></td>
                                <td>{{ number_format($invoice->payments->sum('amount'), 2) }} ج.م</td>
                            </tr>
                            <tr class="table-info">
                                <td><strong>المتبقي:</strong></td>
                                <td><strong>{{ number_format($invoice->total_amount - $invoice->payments->sum('amount'), 2) }} ج.م</strong></td>
                            </tr>
                        </table>
                    </div>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('patient.invoices.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-right"></i> رجوع
                    </a>
                    @if($invoice->status != 'paid')
                        <a href="{{ route('patient.invoices.pay', $invoice) }}" class="btn btn-success">
                            <i class="fas fa-money-bill"></i> دفع المبلغ المتبقي
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    body * {
        visibility: hidden;
    }
    .card, .card * {
        visibility: visible;
    }
    .card {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
    }
    .btn {
        display: none !important;
    }
}
</style>
@endsection
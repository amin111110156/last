@extends('layouts.patient')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-file-invoice-dollar"></i> الفواتير</h2>
        </div>

        <div class="card">
            <div class="card-body">
                @if($invoices->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>رقم الفاتورة</th>
                                    <th>الخدمة</th>
                                    <th>المبلغ الإجمالي</th>
                                    <th>المدفوع</th>
                                    <th>المتبقي</th>
                                    <th>الحالة</th>
                                    <th>التاريخ</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($invoices as $invoice)
                                <tr>
                                    <td>{{ $invoice->id }}</td>
                                    <td>{{ $invoice->appointment->service->name ?? 'بدون خدمة' }}</td>
                                    <td>{{ number_format($invoice->total_amount, 2) }} ج.م</td>
                                    <td>{{ number_format($invoice->payments->sum('amount'), 2) }} ج.م</td>
                                    <td>{{ number_format($invoice->total_amount - $invoice->payments->sum('amount'), 2) }} ج.م</td>
                                    <td>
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
                                    </td>
                                    <td>{{ $invoice->created_at->format('Y-m-d') }}</td>
                                    <td>
                                        <a href="{{ route('patient.invoices.show', $invoice) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i> عرض
                                        </a>
                                        @if($invoice->status != 'paid')
                                            <a href="{{ route('patient.invoices.pay', $invoice) }}" class="btn btn-sm btn-success">
                                                <i class="fas fa-money-bill"></i> دفع
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-file-invoice fa-3x text-muted mb-3"></i>
                        <h4>لا توجد فواتير</h4>
                        <p class="text-muted">ستظهر الفواتير هنا بعد زيارة الطبيب</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
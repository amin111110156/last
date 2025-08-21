@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="fas fa-file-invoice-dollar"></i> التقرير المالي</h2>
                <a href="{{ route('admin.reports.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-right"></i> رجوع
                </a>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <h4><i class="fas fa-filter"></i> فلترة البيانات</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.reports.financial') }}" method="GET" class="d-flex">
                        <input type="date" name="start_date" class="form-control me-2" 
                               value="{{ $startDate ?? now()->startOfMonth()->format('Y-m-d') }}">
                        <input type="date" name="end_date" class="form-control me-2" 
                               value="{{ $endDate ?? now()->endOfMonth()->format('Y-m-d') }}">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="fas fa-filter"></i> فلترة
                        </button>
                        <div class="btn-group" role="group">
                            <a href="{{ route('admin.export.financial', ['start_date' => $startDate ?? now()->startOfMonth()->format('Y-m-d'), 'end_date' => $endDate ?? now()->endOfMonth()->format('Y-m-d'), 'format' => 'excel']) }}" 
                               class="btn btn-success">
                                <i class="fas fa-file-excel"></i> Excel
                            </a>
                            <a href="{{ route('admin.export.financial', ['start_date' => $startDate ?? now()->startOfMonth()->format('Y-m-d'), 'end_date' => $endDate ?? now()->endOfMonth()->format('Y-m-d'), 'format' => 'pdf']) }}" 
                               class="btn btn-danger">
                                <i class="fas fa-file-pdf"></i> PDF
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="row">
                <div class="col-md-3">
                    <div class="card text-white bg-primary mb-3">
                        <div class="card-body">
                            <h5 class="card-title"><i class="fas fa-money-bill-wave"></i> إجمالي الإيرادات</h5>
                            <p class="card-text display-4">{{ number_format($totalRevenue ?? 0, 2) }} ج.م</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-white bg-success mb-3">
                        <div class="card-body">
                            <h5 class="card-title"><i class="fas fa-file-invoice"></i> إجمالي الفواتير</h5>
                            <p class="card-text display-4">{{ number_format($totalInvoices ?? 0, 2) }} ج.م</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-white bg-warning mb-3">
                        <div class="card-body">
                            <h5 class="card-title"><i class="fas fa-percentage"></i> إجمالي الخصومات</h5>
                            <p class="card-text display-4">{{ number_format($totalDiscounts ?? 0, 2) }} ج.م</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-white bg-info mb-3">
                        <div class="card-body">
                            <h5 class="card-title"><i class="fas fa-file-invoice-dollar"></i> إجمالي الضرائب</h5>
                            <p class="card-text display-4">{{ number_format($totalTaxes ?? 0, 2) }} ج.م</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h4><i class="fas fa-list"></i> تفاصيل الفواتير</h4>
                        </div>
                        <div class="card-body">
                            @if(isset($invoices) && $invoices->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>رقم الفاتورة</th>
                                                <th>المريض</th>
                                                <th>الطبيب</th>
                                                <th>الخدمة</th>
                                                <th>المبلغ الإجمالي</th>
                                                <th>الخصم</th>
                                                <th>الضريبة</th>
                                                <th>المدفوع</th>
                                                <th>المتبقي</th>
                                                <th>الحالة</th>
                                                <th>التاريخ</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($invoices as $invoice)
                                            <tr>
                                                <td>{{ $invoice->id }}</td>
                                                <td>{{ $invoice->appointment->patient->user->name ?? '-' }}</td>
                                                <td>{{ $invoice->appointment->doctor->user->name ?? '-' }}</td>
                                                <td>{{ $invoice->appointment->service->name ?? 'بدون خدمة' }}</td>
                                                <td>{{ number_format($invoice->total_amount ?? 0, 2) }} ج.م</td>
                                                <td>{{ number_format($invoice->discount ?? 0, 2) }} ج.م</td>
                                                <td>{{ number_format($invoice->tax ?? 0, 2) }} ج.م</td>
                                                <td>{{ number_format($invoice->payments->sum('amount') ?? 0, 2) }} ج.م</td>
                                                <td>{{ number_format(($invoice->total_amount ?? 0) - ($invoice->payments->sum('amount') ?? 0), 2) }} ج.م</td>
                                                <td>
                                                    @switch($invoice->status ?? 'pending')
                                                        @case('paid')
                                                            <span class="badge bg-success">مدفوعة</span>
                                                            @break
                                                        @case('partial')
                                                            <span class="badge bg-warning">مدفوعة جزئياً</span>
                                                            @break
                                                        @case('unpaid')
                                                            <span class="badge bg-danger">غير مدفوعة</span>
                                                            @break
                                                        @default
                                                            <span class="badge bg-secondary">معلقة</span>
                                                    @endswitch
                                                </td>
                                                <td>{{ $invoice->created_at->format('Y-m-d') ?? '-' }}</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-5">
                                    <i class="fas fa-file-invoice-dollar fa-3x text-muted mb-3"></i>
                                    <h4>لا توجد فواتير</h4>
                                    <p class="text-muted">يمكنك فلترة البيانات لعرض الفواتير</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@extends('layouts.patient')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4><i class="fas fa-money-bill"></i> دفع الفاتورة #{{ $invoice->id }}</h4>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <h5>معلومات الفاتورة</h5>
                    <p><strong>المبلغ الإجمالي:</strong> {{ number_format($invoice->total_amount, 2) }} ج.م</p>
                    <p><strong>المدفوع مسبقاً:</strong> {{ number_format($invoice->payments->sum('amount'), 2) }} ج.م</p>
                    <p><strong>المتبقي:</strong> <strong>{{ number_format($invoice->total_amount - $invoice->payments->sum('amount'), 2) }} ج.م</strong></p>
                </div>

                <form action="{{ route('patient.invoices.processPayment', $invoice) }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="amount" class="form-label">المبلغ المراد دفعه</label>
                        <input type="number" step="0.01" name="amount" id="amount" class="form-control" 
                               max="{{ $invoice->total_amount - $invoice->payments->sum('amount') }}" 
                               value="{{ $invoice->total_amount - $invoice->payments->sum('amount') }}" required>
                        <div class="form-text">الحد الأقصى: {{ number_format($invoice->total_amount - $invoice->payments->sum('amount'), 2) }} ج.م</div>
                    </div>

                    <div class="mb-3">
                        <label for="method" class="form-label">طريقة الدفع</label>
                        <select name="method" id="method" class="form-select" required>
                            <option value="">اختر طريقة الدفع</option>
                            <option value="cash">نقداً</option>
                            <option value="card">بطاقة ائتمان</option>
                            <option value="bank">تحويل بنكي</option>
                        </select>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('patient.invoices.show', $invoice) }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-right"></i> رجوع
                        </a>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-check"></i> تأكيد الدفع
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
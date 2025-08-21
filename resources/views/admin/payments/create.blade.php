@extends('layouts.admin')

@section('content')
<div class="container">
    <h2>تسجيل دفع جديد</h2>
    
    <form action="{{ route('admin.payments.store') }}" method="POST">
        @csrf
        <div class="form-group mb-3">
            <label for="invoice_id">اختر الفاتورة</label>
            <select name="invoice_id" class="form-control" required>
                <option value="">اختر الفاتورة</option>
                @foreach($invoices as $invoice)
                    <option value="{{ $invoice->id }}">
                        #{{ $invoice->id }} - {{ $invoice->appointment->patient->user->name }} - 
                        {{ number_format($invoice->total_amount - $invoice->payments->sum('amount'), 2) }} ج.م متبقي
                    </option>
                @endforeach
            </select>
        </div>
        
        <div class="form-group mb-3">
            <label for="amount">المبلغ</label>
            <input type="number" step="0.01" class="form-control" name="amount" required>
        </div>
        
        <div class="form-group mb-3">
            <label for="method">طريقة الدفع</label>
            <select name="method" class="form-control" required>
                <option value="cash">نقداً</option>
                <option value="card">بطاقة</option>
                <option value="bank">تحويل بنكي</option>
            </select>
        </div>
        
        <div class="form-group mb-3">
            <label for="notes">ملاحظات</label>
            <textarea name="notes" class="form-control"></textarea>
        </div>
        
        <button type="submit" class="btn btn-success">تسجيل الدفع</button>
        <a href="{{ route('admin.payments.index') }}" class="btn btn-secondary">إلغاء</a>
    </form>
</div>
@endsection
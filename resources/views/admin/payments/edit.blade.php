@extends('layouts.admin')

@section('content')
<div class="container">
    <h2>تعديل الدفع #{{ $payment->id }}</h2>
    
    <form action="{{ route('admin.payments.update', $payment) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group mb-3">
            <label for="invoice_id">اختر الفاتورة</label>
            <select name="invoice_id" class="form-control" required>
                @foreach($invoices as $invoice)
                    <option value="{{ $invoice->id }}" {{ $payment->invoice_id == $invoice->id ? 'selected' : '' }}>
                        #{{ $invoice->id }} - {{ $invoice->appointment->patient->user->name }}
                    </option>
                @endforeach
            </select>
        </div>
        
        <div class="form-group mb-3">
            <label for="amount">المبلغ</label>
            <input type="number" step="0.01" class="form-control" name="amount" value="{{ $payment->amount }}" required>
        </div>
        
        <div class="form-group mb-3">
            <label for="method">طريقة الدفع</label>
            <select name="method" class="form-control" required>
                <option value="cash" {{ $payment->method == 'cash' ? 'selected' : '' }}>نقداً</option>
                <option value="card" {{ $payment->method == 'card' ? 'selected' : '' }}>بطاقة</option>
                <option value="bank" {{ $payment->method == 'bank' ? 'selected' : '' }}>تحويل بنكي</option>
            </select>
        </div>
        
        <div class="form-group mb-3">
            <label for="notes">ملاحظات</label>
            <textarea name="notes" class="form-control">{{ $payment->notes }}</textarea>
        </div>
        
        <button type="submit" class="btn btn-success">تحديث الدفع</button>
        <a href="{{ route('admin.payments.index') }}" class="btn btn-secondary">إلغاء</a>
    </form>
</div>
@endsection
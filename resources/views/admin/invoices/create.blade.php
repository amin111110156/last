@extends('layouts.admin')

@section('content')
<div class="container">
    <h2>إنشاء فاتورة جديدة</h2>
    
    <form action="{{ route('admin.invoices.store') }}" method="POST">
        @csrf
        <div class="row">
            <div class="col-md-6">
                <div class="form-group mb-3">
                    <label for="appointment_id">اختر الموعد</label>
                    <select name="appointment_id" class="form-control" required>
                        <option value="">اختر الموعد</option>
                        @foreach($appointments as $appointment)
                            <option value="{{ $appointment->id }}">
                                #{{ $appointment->id }} - {{ $appointment->patient->user->name }} - 
                                {{ $appointment->service->name ?? 'بدون خدمة' }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label for="discount">الخصم</label>
                    <input type="number" step="0.01" class="form-control" name="discount" value="0">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label for="tax">الضريبة</label>
                    <input type="number" step="0.01" class="form-control" name="tax" value="0">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label for="status">الحالة</label>
                    <select name="status" class="form-control" required>
                        <option value="paid">مدفوعة</option>
                        <option value="unpaid" selected>غير مدفوعة</option>
                        <option value="partial">مدفوعة جزئياً</option>
                    </select>
                </div>
            </div>
        </div>
        
        <button type="submit" class="btn btn-success">إنشاء الفاتورة</button>
        <a href="{{ route('admin.invoices.index') }}" class="btn btn-secondary">إلغاء</a>
    </form>
</div>
@endsection
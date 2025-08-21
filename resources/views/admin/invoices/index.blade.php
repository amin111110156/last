@extends('layouts.admin')

@section('content')
<div class="container">
    <h2>إدارة الفواتير</h2>
    <a href="{{ route('admin.invoices.create') }}" class="btn btn-primary mb-3">إنشاء فاتورة جديدة</a>
    
    <table class="table table-striped">
        <thead>
            <tr>
                <th>رقم الفاتورة</th>
                <th>المريض</th>
                <th>الخدمة</th>
                <th>المبلغ الإجمالي</th>
                <th>الحالة</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoices as $invoice)
            <tr>
                <td>{{ $invoice->id }}</td>
                <td>{{ $invoice->appointment->patient->user->name }}</td>
                <td>{{ $invoice->appointment->service->name ?? 'بدون خدمة' }}</td>
                <td>{{ number_format($invoice->total_amount, 2) }} ج.م</td>
                <td>
                    @switch($invoice->status)
                        @case('paid')
                            <span class="badge bg-success">مدفوعة</span>
                            @break
                        @case('unpaid')
                            <span class="badge bg-danger">غير مدفوعة</span>
                            @break
                        @case('partial')
                            <span class="badge bg-warning">مدفوعة جزئياً</span>
                            @break
                    @endswitch
                </td>
                <td>
                    <a href="{{ route('admin.invoices.show', $invoice) }}" class="btn btn-sm btn-info">عرض</a>
                    <a href="{{ route('admin.invoices.edit', $invoice) }}" class="btn btn-sm btn-warning">تعديل</a>
                    <form action="{{ route('admin.invoices.destroy', $invoice) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد؟')">حذف</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
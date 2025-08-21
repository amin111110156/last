@extends('layouts.admin')

@section('content')
<div class="container">
    <h2>إدارة المدفوعات</h2>
    <a href="{{ route('admin.payments.create') }}" class="btn btn-primary mb-3">تسجيل دفع جديد</a>
    
    <table class="table table-striped">
        <thead>
            <tr>
                <th>رقم الفاتورة</th>
                <th>المريض</th>
                <th>المبلغ</th>
                <th>طريقة الدفع</th>
                <th>التاريخ</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            @foreach($payments as $payment)
            <tr>
                <td>{{ $payment->invoice->id }}</td>
                <td>{{ $payment->invoice->appointment->patient->user->name }}</td>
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
                <td>{{ $payment->created_at->format('Y-m-d') }}</td>
                <td>
                    <a href="{{ route('admin.payments.edit', $payment) }}" class="btn btn-sm btn-warning">تعديل</a>
                    <form action="{{ route('admin.payments.destroy', $payment) }}" method="POST" style="display:inline;">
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
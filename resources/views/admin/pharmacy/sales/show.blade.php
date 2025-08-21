@extends('layouts.app')

@section('content')
<div class="container">
    <h1>تفاصيل البيع #{{ $sale->id }}</h1>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>الدواء</th>
                <th>الكمية</th>
                <th>سعر الوحدة</th>
                <th>الإجمالي</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sale->items as $item)
                <tr>
                    <td>{{ $item->medication->medication_name ?? 'غير معروف' }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ number_format($item->sale_price ?? $item->unit_price,2) }}</td>
                    <td>{{ number_format(($item->sale_price ?? $item->unit_price) * $item->quantity,2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p>الخصم: {{ number_format($sale->discount,2) }}</p>
    <p>الضريبة: {{ number_format($sale->tax,2) }}</p>
    <p>الحالة: {{ ucfirst($sale->status) }}</p>
    <p>ملاحظات: {{ $sale->notes ?? '-' }}</p>

    {{-- تعديل البيع --}}
    <a href="{{ route('admin.pharmacy.sales.edit', [$pharmacy->id, $sale->id]) }}" class="btn btn-primary">تعديل البيع</a>
    <a href="{{ route('admin.pharmacy.sales', $pharmacy->id) }}" class="btn btn-secondary">عودة للقائمة</a>
</div>
@endsection

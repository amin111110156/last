@extends('layouts.admin')

@section('content')
<div class="container">
    <h1>تحليل الإيرادات</h1>
    <p>من: {{ $startDate->format('Y-m-d') }} - إلى: {{ $endDate->format('Y-m-d') }}</p>
    
    @if($monthlyRevenue->count() > 0)
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>التاريخ</th>
                        <th>الإيرادات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($monthlyRevenue as $data)
                    <tr>
                        <td>{{ $data->year }}-{{ str_pad($data->month, 2, '0', STR_PAD_LEFT) }}</td>
                        <td>{{ number_format($data->total, 2) }} ج.م</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="alert alert-info">
            <p class="mb-0">لا توجد بيانات إيرادات خلال الفترة المحددة.</p>
        </div>
    @endif
    
    <a href="{{ route('admin.reports.index') }}" class="btn btn-secondary mt-3">
        <i class="fas fa-arrow-left"></i> رجوع
    </a>
</div>
@endsection

@section('scripts')
<script>
    // يمكنك إضافة سكربتات مخصصة لاحقًا، مثل رسم بياني
</script>
@endsection
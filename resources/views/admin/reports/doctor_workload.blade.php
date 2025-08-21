@extends('layouts.admin')

@section('content')
<div class="container">
    <h1>تحليل حمل عمل الأطباء</h1>
    <p>من: {{ $startDate->format('Y-m-d') }} - إلى: {{ $endDate->format('Y-m-d') }}</p>
    
    @if($doctors->count() > 0)
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>الطبيب</th>
                        <th>عدد المواعيد</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($doctors as $doctor)
                    <tr>
                        <td>{{ $doctor->user->name }}</td>
                        <td>{{ $doctor->appointments_count }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <p>لا توجد بيانات للعرض</p>
    @endif
    
    <a href="{{ route('admin.reports.index') }}" class="btn btn-secondary">رجوع</a>
</div>
@endsection
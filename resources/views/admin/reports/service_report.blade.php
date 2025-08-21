@extends('layouts.admin')

@section('content')
<div class="container">
    <h1 class="mb-4">تقرير الخدمات</h1>

    <!-- فلتر التواريخ -->
    <form method="GET" class="mb-4 bg-light p-3 rounded">
        <div class="row">
            <div class="col-md-4">
                <label for="start_date" class="form-label">تاريخ البدء</label>
                <input type="date" name="start_date" id="start_date" class="form-control"
                       value="{{ request('start_date', $startDate->format('Y-m-d')) }}">
            </div>
            <div class="col-md-4">
                <label for="end_date" class="form-label">تاريخ الانتهاء</label>
                <input type="date" name="end_date" id="end_date" class="form-control"
                       value="{{ request('end_date', $endDate->format('Y-m-d')) }}">
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-primary">تحديث التقرير</button>
            </div>
        </div>
    </form>

    <!-- معلومات الفترة -->
    <p class="text-muted">
        <strong>الفترة:</strong>
        من: <strong>{{ $startDate->format('Y-m-d') }}</strong>
        إلى: <strong>{{ $endDate->format('Y-m-d') }}</strong>
    </p>

    @if($services->isEmpty())
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> لا توجد بيانات للخدمات خلال الفترة المحددة.
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>اسم الخدمة</th>
                        <th class="text-center">عدد المواعيد</th>
                        <th class="text-end">إجمالي الإيرادات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($services as $index => $service)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $service->name }}</td>
                            <td class="text-center">
                                <span class="badge bg-primary">{{ $service->appointment_count }}</span>
                            </td>
                            <td class="text-end">
                                <strong>{{ number_format($service->revenue ?? 0, 2) }}</strong> ج.م
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="fw-bold table-secondary">
                        <td colspan="2">الإجمالي</td>
                        <td class="text-center">
                            {{ $services->sum('appointment_count') }}
                        </td>
                        <td class="text-end">
                            {{ number_format($services->sum('revenue'), 2) }} ج.م
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    @endif

    <!-- زر الرجوع -->
    <div class="mt-3">
        <a href="{{ route('admin.reports.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> رجوع إلى التقارير
        </a>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // يمكنك لاحقًا إضافة مخططات باستخدام Chart.js
    // مثال:
    // const ctx = document.getElementById('revenueChart').getContext('2d');
    // new Chart(ctx, { ... });
</script>
@endsection
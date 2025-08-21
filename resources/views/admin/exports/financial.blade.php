@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="fas fa-file-export"></i> تصدير التقرير المالي</h2>
                <a href="{{ route('admin.reports.financial') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-right"></i> رجوع
                </a>
            </div>

            <div class="card">
                <div class="card-header">
                    <h4><i class="fas fa-filter"></i> فلترة البيانات</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.export.financial') }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="start_date" class="form-label">من تاريخ</label>
                                    <input type="date" name="start_date" id="start_date" class="form-control" 
                                           value="{{ old('start_date', now()->subMonth()->format('Y-m-d')) }}" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="end_date" class="form-label">إلى تاريخ</label>
                                    <input type="date" name="end_date" id="end_date" class="form-control" 
                                           value="{{ old('end_date', now()->format('Y-m-d')) }}" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="format" class="form-label">اختر التنسيق</label>
                                    <select name="format" id="format" class="form-select" required>
                                        <option value="">اختر التنسيق</option>
                                        <option value="excel" {{ old('format') == 'excel' ? 'selected' : '' }}>Excel</option>
                                        <option value="pdf" {{ old('format') == 'pdf' ? 'selected' : '' }}>PDF</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.reports.financial') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-right"></i> رجوع
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-file-export"></i> تصدير التقرير
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4><i class="fas fa-chart-bar"></i> معاينة التقرير المالي</h4>
                            <div class="btn-group">
                                <a href="{{ route('admin.export.financial', ['format' => 'excel']) }}" class="btn btn-outline-success">
                                    <i class="fas fa-file-excel"></i> Excel
                                </a>
                                <a href="{{ route('admin.export.financial', ['format' => 'pdf']) }}" class="btn btn-outline-danger">
                                    <i class="fas fa-file-pdf"></i> PDF
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            @if(isset($financialData) && $financialData->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>التاريخ</th>
                                                <th>الإيرادات</th>
                                                <th>المصروفات</th>
                                                <th>الصافي</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($financialData as $data)
                                            <tr>
                                                <td>{{ $data->date->format('Y-m-d') }}</td>
                                                <td>{{ number_format($data->revenue, 2) }} ج.م</td>
                                                <td>{{ number_format($data->expenses, 2) }} ج.م</td>
                                                <td>{{ number_format($data->net, 2) }} ج.م</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-5">
                                    <i class="fas fa-file-invoice-dollar fa-3x text-muted mb-3"></i>
                                    <h4>لا توجد بيانات مالية</h4>
                                    <p class="text-muted">يمكنك فلترة البيانات لعرض التقرير المالي</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // إضافة مستمع لتغيير التنسيق
    document.getElementById('format').addEventListener('change', function() {
        const startDate = document.getElementById('start_date').value;
        const endDate = document.getElementById('end_date').value;
        const format = this.value;
        
        if (startDate && endDate && format) {
            // تحديث رابط التصدير
            const exportUrl = `{{ route('admin.export.financial') }}?start_date=${startDate}&end_date=${endDate}&format=${format}`;
            document.getElementById('export-btn').href = exportUrl;
        }
    });
});
</script>
@endsection
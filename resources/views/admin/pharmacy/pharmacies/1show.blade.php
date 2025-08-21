@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="fas fa-pills"></i> تفاصيل الصيدلية #{{ $pharmacy->id }}</h2>
                <a href="{{ route('admin.pharmacy.pharmacies') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-right"></i> رجوع
                </a>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h4><i class="fas fa-info-circle"></i> معلومات الصيدلية</h4>
                        </div>
                        <div class="card-body">
                            <p><strong>اسم الصيدلية:</strong> {{ $pharmacy->name }}</p>
                            <p><strong>العنوان:</strong> {{ $pharmacy->address }}</p>
                            <p><strong>رقم الهاتف:</strong> {{ $pharmacy->phone }}</p>
                            <p><strong>رقم الترخيص:</strong> {{ $pharmacy->license_number }}</p>
                            <p><strong>مدير الصيدلية:</strong> {{ $pharmacy->manager_name }}</p>
                            <p><strong>الحالة:</strong> 
                                @if($pharmacy->status === 'active')
                                    <span class="badge bg-success">نشطة</span>
                                @else
                                    <span class="badge bg-danger">غير نشطة</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h4><i class="fas fa-chart-bar"></i> إحصائيات الصيدلية</h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <h5><i class="fas fa-pills"></i> إجمالي الأدوية</h5>
                                        <p class="display-4">{{ number_format($pharmacy->medications->count()) }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <h5><i class="fas fa-money-bill-wave"></i> إجمالي المبيعات</h5>
                                        <p class="display-4">{{ number_format($pharmacy->sales->count()) }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4><i class="fas fa-list"></i> قائمة الأدوية</h4>
                            <div class="btn-group">
                                <!-- زر عرض الأدوية -->
                                <a href="{{ route('admin.pharmacy.medications', $pharmacy) }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-eye"></i> عرض الأدوية
                                </a>
                                <!-- زر بيع الأدوية -->
                                <a href="{{ route('admin.pharmacy.sales.create', $pharmacy) }}" class="btn btn-success btn-sm">
                                    <i class="fas fa-shopping-cart"></i> بيع الأدوية
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            @if($pharmacy->medications->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>اسم الدواء</th>
                                                <th>الوصف</th>
                                                <th>السعر</th>
                                                <th>الكمية المتوفرة</th>
                                                <th>تاريخ الانتهاء</th>
                                                <th>رقم الدفعة</th>
                                                <th>الإجراءات</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($pharmacy->medications as $medication)
                                            <tr>
                                                <td>{{ $medication->medication_name }}</td>
                                                <td>{{ $medication->description ?? '-' }}</td>
                                                <td>{{ number_format($medication->price, 2) }} ج.م</td>
                                                <td>{{ number_format($medication->stock_quantity) }}</td>
                                                <td>{{ $medication->expiry_date ? \Carbon\Carbon::parse($medication->expiry_date)->format('Y-m-d') : '-' }}</td>
                                                <td>{{ $medication->batch_number ?? '-' }}</td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <a href="{{ route('admin.pharmacy.medications.show', [$pharmacy, $medication]) }}" 
                                                           class="btn btn-sm btn-info">
                                                            <i class="fas fa-eye"></i> عرض
                                                        </a>
                                                        <a href="{{ route('admin.pharmacy.medications.edit', [$pharmacy, $medication]) }}" 
                                                           class="btn btn-sm btn-warning">
                                                            <i class="fas fa-edit"></i> تعديل
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-5">
                                    <i class="fas fa-pills fa-3x text-muted mb-3"></i>
                                    <h4>لا توجد أدوية</h4>
                                    <p class="text-muted">يمكنك إضافة دواء جديد</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('admin.pharmacy.pharmacies') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-right"></i> رجوع
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

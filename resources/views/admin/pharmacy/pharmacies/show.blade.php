@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            {{-- العنوان والأزرار --}}
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="fas fa-pills"></i> تفاصيل الصيدلية #{{ $pharmacy->id }}</h2>
                <div class="btn-group">
                    <a href="{{ route('admin.pharmacy.pharmacies') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-right"></i> رجوع
                    </a>
                    <a href="{{ route('admin.pharmacy.medications.create', $pharmacy) }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> إضافة دواء جديد
                    </a>
                    <a href="{{ route('admin.pharmacy.sales.create', $pharmacy) }}" class="btn btn-success">
                        <i class="fas fa-plus"></i> بيع دواء جديد
                    </a>
                    <a href="{{ url('admin/pharmacy/' . $pharmacy->id . '/sales') }}" class="btn btn-info">
                        <i class="fas fa-shopping-cart"></i> عرض المبيعات
                    </a>
                </div>
            </div>

            {{-- باقي الصفحة كما هي --}}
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
                            <p><strong>تاريخ الإنشاء:</strong> {{ $pharmacy->created_at->format('Y-m-d H:i') }}</p>
                            <p><strong>آخر تحديث:</strong> {{ $pharmacy->updated_at->format('Y-m-d H:i') }}</p>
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
                                        <p><strong>عدد الأدوية:</strong> {{ number_format($pharmacy->medications->count()) }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <p><strong>عدد المبيعات:</strong> {{ number_format($pharmacy->sales->count()) }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <p><strong>إجمالي الإيرادات:</strong> {{ number_format($pharmacy->sales->sum('total_amount'), 2) }} ج.م</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <p><strong>متوسط السعر:</strong> {{ number_format($pharmacy->medications->avg('price') ?? 0, 2) }} ج.م</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- الأدوية المتوفرة --}}
            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4><i class="fas fa-pills"></i> الأدوية المتوفرة</h4>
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
                                                <td>{{ $medication->expiry_date ? $medication->expiry_date->format('Y-m-d') : '-' }}</td>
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
                                                        <form action="{{ route('admin.pharmacy.medications.destroy', [$pharmacy, $medication]) }}" 
                                                              method="POST" style="display:inline;">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-danger" 
                                                                    onclick="return confirm('هل أنت متأكد من حذف هذا الدواء؟')">
                                                                <i class="fas fa-trash"></i> حذف
                                                            </button>
                                                        </form>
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
                                    <p class="text-muted">يمكنك إضافة دواء جديد بالضغط على الزر أعلاه</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- أحدث المبيعات --}}
            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h4><i class="fas fa-shopping-cart"></i> أحدث المبيعات</h4>
                        </div>
                        <div class="card-body">
                            @if($pharmacy->sales->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>رقم البيع</th>
                                                <th>اسم الدواء</th>
                                                <th>الكمية</th>
                                                <th>السعر للوحدة</th>
                                                <th>المبلغ الإجمالي</th>
                                                <th>اسم العميل</th>
                                                <th>رقم الهاتف</th>
                                                <th>التاريخ</th>
                                                <th>الإجراءات</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($pharmacy->sales->take(5) as $sale)
                                            <tr>
                                                <td>{{ $sale->id }}</td>
                                                <td>{{ $sale->medication->medication_name ?? '-' }}</td>
                                                <td>{{ number_format($sale->quantity) }}</td>
                                                <td>{{ number_format($sale->sale_price, 2) }} ج.م</td>
                                                <td>{{ number_format($sale->total_amount, 2) }} ج.م</td>
                                                <td>{{ $sale->customer_name }}</td>
                                                <td>{{ $sale->customer_phone ?? '-' }}</td>
                                                <td>{{ $sale->created_at->format('Y-m-d H:i') }}</td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <a href="{{ route('admin.pharmacy.sales.show', [$pharmacy, $sale]) }}" 
                                                           class="btn btn-sm btn-info">
                                                            <i class="fas fa-eye"></i> عرض
                                                        </a>
                                                        <a href="{{ route('admin.pharmacy.sales.edit', [$pharmacy, $sale]) }}" 
                                                           class="btn btn-sm btn-warning">
                                                            <i class="fas fa-edit"></i> تعديل
                                                        </a>
                                                        <form action="{{ route('admin.pharmacy.sales.destroy', [$pharmacy, $sale]) }}" 
                                                              method="POST" style="display:inline;">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-danger" 
                                                                    onclick="return confirm('هل أنت متأكد من حذف هذه المبيعات؟')">
                                                                <i class="fas fa-trash"></i> حذف
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-5">
                                    <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                                    <h4>لا توجد مبيعات</h4>
                                    <p class="text-muted">يمكنك بيع دواء جديد بالضغط على الزر أعلاه</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- أزرار أسفل الصفحة --}}
            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('admin.pharmacy.pharmacies') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-right"></i> رجوع
                </a>
                <div class="btn-group">
                    <a href="{{ route('admin.pharmacy.pharmacies.edit', $pharmacy) }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i> تعديل
                    </a>
                    <form action="{{ route('admin.pharmacy.pharmacies.destroy', $pharmacy) }}" 
                          method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" 
                                onclick="return confirm('هل أنت متأكد من حذف هذه الصيدلية؟')">
                            <i class="fas fa-trash"></i> حذف
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

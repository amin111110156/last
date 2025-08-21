@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">

            <!-- العنوان -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="fas fa-pills"></i> تفاصيل الدواء - {{ e($medication->medication_name) }}</h2>
                <a href="{{ route('admin.pharmacy.medications', $pharmacy) }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-right"></i> رجوع
                </a>
            </div>

            <div class="row">
                <!-- معلومات الدواء -->
                <div class="col-md-6">
                    <div class="card mb-4 shadow-sm rounded-3">
                        <div class="card-header">
                            <h4><i class="fas fa-info-circle"></i> معلومات الدواء</h4>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-sm-4"><strong>معرف الدواء:</strong></div>
                                <div class="col-sm-8">
                                    <span class="badge bg-primary fs-6">{{ $medication->medication_id }}</span>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-4"><strong>اسم الدواء:</strong></div>
                                <div class="col-sm-8">{{ e($medication->medication_name) }}</div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-4"><strong>الوصف:</strong></div>
                                <div class="col-sm-8">{!! $medication->description ?? '-' !!}</div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-4"><strong>السعر:</strong></div>
                                <div class="col-sm-8">
                                    <span class="text-success fw-bold">{{ number_format($medication->price, 2) }} ج.م</span>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-4"><strong>الكمية المتوفرة:</strong></div>
                                <div class="col-sm-8">
                                    <span class="badge {{ $medication->stock_quantity <= 10 ? 'bg-warning' : 'bg-success' }} fs-6">
                                        {{ number_format($medication->stock_quantity) }}
                                    </span>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-4"><strong>تاريخ الانتهاء:</strong></div>
                                <div class="col-sm-8">
                                    @if($medication->expiry_date)
                                        @php
                                            $expiryDate = \Carbon\Carbon::parse($medication->expiry_date);
                                            $isExpired = $expiryDate->isPast();
                                            $isExpiringSoon = $expiryDate->diffInDays(now()) <= 30 && !$isExpired;
                                        @endphp
                                        <span class="badge {{ $isExpired ? 'bg-danger' : ($isExpiringSoon ? 'bg-warning' : 'bg-success') }} fs-6">
                                            {{ $expiryDate->format('Y-m-d') }}
                                        </span>
                                        @if($isExpired)
                                            <small class="text-danger d-block">منتهي منذ {{ $expiryDate->diffForHumans() }}</small>
                                        @elseif($isExpiringSoon)
                                            <small class="text-warning d-block">ينتهي خلال {{ $expiryDate->diffForHumans() }}</small>
                                        @endif
                                    @else
                                        -
                                    @endif
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-4"><strong>رقم الدفعة:</strong></div>
                                <div class="col-sm-8">{{ $medication->batch_number ?? '-' }}</div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-4"><strong>تاريخ الإضافة:</strong></div>
                                <div class="col-sm-8">{{ $medication->created_at->format('Y-m-d H:i') }}</div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-4"><strong>آخر تحديث:</strong></div>
                                <div class="col-sm-8">{{ $medication->updated_at->format('Y-m-d H:i') }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- الإحصائيات -->
                <div class="col-md-6">
                    <div class="card mb-4 shadow-sm rounded-3">
                        <div class="card-header">
                            <h4><i class="fas fa-chart-bar"></i> إحصائيات الدواء</h4>
                        </div>
                        <div class="card-body">
                            <div class="row text-center">
                                <div class="col-md-6 mb-3">
                                    <i class="fas fa-shopping-cart fa-2x text-primary mb-2"></i>
                                    <h6>إجمالي المبيعات</h6>
                                    <h4 class="text-primary">{{ number_format($medication->sales->count()) }}</h4>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <i class="fas fa-money-bill-wave fa-2x text-success mb-2"></i>
                                    <h6>إجمالي الإيرادات</h6>
                                    <h4 class="text-success">{{ number_format($medication->sales->sum('total_amount'), 2) }} ج.م</h4>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <i class="fas fa-boxes fa-2x text-info mb-2"></i>
                                    <h6>الكمية المباعة</h6>
                                    <h4 class="text-info">{{ number_format($medication->sales->sum('quantity')) }}</h4>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <i class="fas fa-chart-line fa-2x text-warning mb-2"></i>
                                    <h6>متوسط السعر</h6>
                                    <h4 class="text-warning">
                                        {{ $medication->sales->count() > 0 ? number_format($medication->sales->avg('sale_price'), 2) : '0.00' }} ج.م
                                    </h4>
                                </div>
                            </div>

                            <hr>

                            <!-- حالة الدواء -->
                            <div class="mt-3">
                                <h6>حالة الدواء:</h6>
                                @php
                                    $isExpired = $medication->expiry_date && \Carbon\Carbon::parse($medication->expiry_date)->isPast();
                                    $isLowStock = $medication->stock_quantity <= 10;
                                    $isOutOfStock = $medication->stock_quantity == 0;
                                @endphp
                                @if($isOutOfStock)
                                    <span class="badge bg-danger fs-6"><i class="fas fa-times-circle"></i> نفد المخزون</span>
                                @elseif($isExpired)
                                    <span class="badge bg-danger fs-6"><i class="fas fa-ban"></i> منتهي الصلاحية</span>
                                @elseif($isLowStock)
                                    <span class="badge bg-warning fs-6"><i class="fas fa-exclamation-triangle"></i> مخزون قليل</span>
                                @else
                                    <span class="badge bg-success fs-6"><i class="fas fa-check-circle"></i> متوفر</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- الإجراءات -->
                    <div class="card shadow-sm rounded-3">
                        <div class="card-header">
                            <h4><i class="fas fa-cogs"></i> الإجراءات</h4>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <a href="{{ route('admin.pharmacy.medications.edit', [$pharmacy, $medication]) }}" 
                                   class="btn btn-warning">
                                    <i class="fas fa-edit"></i> تعديل الدواء
                                </a>
                                <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal">
                                    <i class="fas fa-trash"></i> حذف الدواء
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- سجل المبيعات -->
            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="card shadow-sm rounded-3">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4><i class="fas fa-list"></i> سجل المبيعات</h4>
                        </div>
                        <div class="card-body">
                            @if($medication->sales->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover">
                                        <thead>
                                            <tr>
                                                <th>رقم البيع</th>
                                                <th>اسم العميل</th>
                                                <th>رقم الهاتف</th>
                                                <th>الكمية</th>
                                                <th>السعر للوحدة</th>
                                                <th>الإجمالي</th>
                                                <th>التاريخ</th>
                                                <th>الحالة</th>
                                                <th>الإجراءات</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($medication->sales->sortByDesc('created_at') as $sale)
                                            <tr>
                                                <td><strong>#{{ $sale->id }}</strong></td>
                                                <td>{{ e($sale->customer_name) }}</td>
                                                <td>{{ $sale->customer_phone ?? '-' }}</td>
                                                <td><span class="badge bg-info">{{ number_format($sale->quantity) }}</span></td>
                                                <td>{{ number_format($sale->sale_price, 2) }} ج.م</td>
                                                <td><strong class="text-success">{{ number_format($sale->total_amount, 2) }} ج.م</strong></td>
                                                <td>
                                                    {{ $sale->created_at->format('Y-m-d H:i') }}
                                                    <br><small class="text-muted">({{ $sale->created_at->diffForHumans() }})</small>
                                                </td>
                                                <td>
                                                    @switch($sale->status ?? 'completed')
                                                        @case('pending')   <span class="badge bg-warning">معلق</span>   @break
                                                        @case('completed') <span class="badge bg-success">مكتمل</span> @break
                                                        @case('cancelled') <span class="badge bg-danger">ملغى</span>   @break
                                                        @default          <span class="badge bg-success">مكتمل</span>
                                                    @endswitch
                                                </td>
                                                <td>
                                                    <div class="btn-group btn-group-sm">
                                                        <a href="{{ route('admin.pharmacy.sales.show', [$pharmacy, $sale]) }}" 
                                                           class="btn btn-outline-primary" title="عرض التفاصيل">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                        <a href="{{ route('admin.pharmacy.sales.invoice', [$pharmacy, $sale]) }}" 
                                                           class="btn btn-outline-info" title="طباعة الفاتورة">
                                                            <i class="fas fa-print"></i>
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
                                    <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                                    <h4>لا توجد مبيعات</h4>
                                    <p class="text-muted">لم يتم بيع هذا الدواء بعد</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- أزرار أسفل -->
            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('admin.pharmacy.medications', $pharmacy) }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-right"></i> رجوع إلى قائمة الأدوية
                </a>
                <div class="btn-group">
                    <a href="{{ route('admin.pharmacy.medications.edit', [$pharmacy, $medication]) }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i> تعديل
                    </a>
                    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal">
                        <i class="fas fa-trash"></i> حذف
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal تأكيد الحذف -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteModalLabel"><i class="fas fa-exclamation-triangle"></i> تأكيد حذف الدواء</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>هل أنت متأكد من حذف الدواء <strong>{{ e($medication->medication_name) }}</strong>؟</p>
                <p class="text-danger"><i class="fas fa-ban"></i> هذا الإجراء لا يمكن التراجع عنه!</p>
                @if($medication->sales->count() > 0)
                    <div class="alert alert-warning">
                        <i class="fas fa-info-circle"></i> تنبيه: لهذا الدواء <strong>{{ $medication->sales->count() }}</strong> عملية بيع. 
                        حذفه قد يؤثر على التقارير المالية.
                    </div>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <form action="{{ route('admin.pharmacy.medications.destroy', [$pharmacy, $medication]) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash"></i> حذف نهائياً
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

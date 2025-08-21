@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="fas fa-pills"></i> إدارة الأدوية - {{ $pharmacy->name }}</h2>
                <div class="btn-group">
                    <a href="{{ route('admin.pharmacy.medications.create', $pharmacy) }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> إضافة دواء جديد
                    </a>
                    <a href="{{ route('admin.pharmacy.sales.create', $pharmacy) }}" class="btn btn-success">
                        <i class="fas fa-cash-register"></i> بيع جديد
                    </a>
                    <a href="{{ route('admin.pharmacy.pharmacies') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-right"></i> رجوع
                    </a>
                </div>
            </div>

            <!-- قسم البحث والفلترة -->
            <div class="card mb-4">
                <div class="card-header">
                    <h4><i class="fas fa-search"></i> البحث والفلترة</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.pharmacy.medications', $pharmacy) }}" method="GET" class="row g-3">
                        <!-- حقل البحث -->
                        <div class="col-md-4">
                            <label for="search" class="form-label">البحث بالاسم أو رقم المريض...</label>
                            <input type="text" name="search" id="search" class="form-control"
                                placeholder="البحث بالاسم أو رقم المريض..."
                                value="{{ request('search') }}">
                        </div>

                        <!-- فلترة بالتاريخ -->
                        <div class="col-md-3">
                            <label for="start_date" class="form-label">من تاريخ</label>
                            <input type="date" name="start_date" id="start_date" class="form-control"
                                value="{{ request('start_date', now()->subMonth()->format('Y-m-d')) }}">
                        </div>

                        <div class="col-md-3">
                            <label for="end_date" class="form-label">إلى تاريخ</label>
                            <input type="date" name="end_date" id="end_date" class="form-control"
                                value="{{ request('end_date', now()->format('Y-m-d')) }}">
                        </div>

                        <!-- فلترة حسب حالة المخزون -->
                        <div class="col-md-2">
                            <label for="stock_status" class="form-label">حالة المخزون</label>
                            <select name="stock_status" id="stock_status" class="form-select">
                                <option value="">الكل</option>
                                <option value="available" {{ request('stock_status') == 'available' ? 'selected' : '' }}>متوفر</option>
                                <option value="low" {{ request('stock_status') == 'low' ? 'selected' : '' }}>مخزون قليل</option>
                                <option value="expired" {{ request('stock_status') == 'expired' ? 'selected' : '' }}>منتهي الصلاحية</option>
                            </select>
                        </div>

                        <!-- أزرار -->
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary me-2">
                                <i class="fas fa-search"></i> بحث
                            </button>
                            <a href="{{ route('admin.pharmacy.medications', $pharmacy) }}" class="btn btn-outline-secondary">
                                <i class="fas fa-undo"></i> إعادة تعيين
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- جدول الأدوية -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4><i class="fas fa-list"></i> قائمة الأدوية</h4>
                    @if(request()->hasAny(['search', 'start_date', 'end_date', 'stock_status']))
                        <span class="badge bg-info">
                            {{ $medications->count() }} نتيجة من أصل {{ $pharmacy->medications->count() }}
                        </span>
                    @endif
                </div>
                <div class="card-body">
                    @if($medications->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>معرف الدواء</th>
                                        <th>اسم الدواء</th>
                                        <th>الوصف</th>
                                        <th>السعر</th>
                                        <th>الكمية المتوفرة</th>
                                        <th>تاريخ الانتهاء</th>
                                        <th>رقم الدفعة</th>
                                        <th>الحالة</th>
                                        <th>الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($medications as $medication)
                                    <tr>
                                        <td><strong class="text-primary">{{ $medication->medication_id }}</strong></td>
                                        <td>{{ $medication->medication_name }}</td>
                                        <td>{{ $medication->description ?? '-' }}</td>
                                        <td>{{ number_format($medication->price, 2) }} ج.م</td>
                                        <td>
                                            <span class="badge {{ $medication->stock_quantity <= 10 ? 'bg-warning' : 'bg-success' }}">
                                                {{ number_format($medication->stock_quantity) }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($medication->expiry_date)
                                                @php
                                                    $expiryDate = \Carbon\Carbon::parse($medication->expiry_date);
                                                    $isExpired = $expiryDate->isPast();
                                                    $isExpiringSoon = $expiryDate->diffInDays(now()) <= 30 && !$isExpired;
                                                @endphp
                                                <span class="badge {{ $isExpired ? 'bg-danger' : ($isExpiringSoon ? 'bg-warning' : 'bg-success') }}">
                                                    {{ $expiryDate->format('Y-m-d') }}
                                                </span>
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>{{ $medication->batch_number ?? '-' }}</td>
                                        <td>
                                            @php
                                                $isExpired = $medication->expiry_date && \Carbon\Carbon::parse($medication->expiry_date)->isPast();
                                                $isLowStock = $medication->stock_quantity <= 10;
                                            @endphp
                                            @if($isExpired)
                                                <span class="badge bg-danger">منتهي الصلاحية</span>
                                            @elseif($isLowStock)
                                                <span class="badge bg-warning">مخزون قليل</span>
                                            @else
                                                <span class="badge bg-success">متوفر</span>
                                            @endif
                                        </td>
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

                        <!-- إحصائيات -->
                        <div class="row mt-4">
                            <div class="col-md-3">
                                <div class="card text-center">
                                    <div class="card-body">
                                        <h5 class="card-title text-primary">إجمالي الأدوية</h5>
                                        <h3 class="text-primary">{{ $medications->count() }}</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card text-center">
                                    <div class="card-body">
                                        <h5 class="card-title text-success">متوفر</h5>
                                        <h3 class="text-success">
                                            {{ $medications->where('stock_quantity', '>', 10)->where('expiry_date', '>', now())->count() }}
                                        </h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card text-center">
                                    <div class="card-body">
                                        <h5 class="card-title text-warning">مخزون قليل</h5>
                                        <h3 class="text-warning">{{ $medications->where('stock_quantity', '<=', 10)->count() }}</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card text-center">
                                    <div class="card-body">
                                        <h5 class="card-title text-danger">منتهي الصلاحية</h5>
                                        <h3 class="text-danger">
                                            {{ $medications->filter(fn($med) => $med->expiry_date && \Carbon\Carbon::parse($med->expiry_date)->isPast())->count() }}
                                        </h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-pills fa-3x text-muted mb-3"></i>
                            @if(request()->hasAny(['search', 'start_date', 'end_date', 'stock_status']))
                                <h4>لا توجد نتائج</h4>
                                <p class="text-muted">لم يتم العثور على أدوية تطابق معايير البحث</p>
                                <a href="{{ route('admin.pharmacy.medications', $pharmacy) }}" class="btn btn-outline-primary">
                                    <i class="fas fa-undo"></i> عرض جميع الأدوية
                                </a>
                            @else
                                <h4>لا توجد أدوية</h4>
                                <p class="text-muted">يمكنك إضافة دواء جديد بالضغط على الزر أعلاه</p>
                            @endif
                        </div>
                    @endif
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

<script>
// البحث السريع
document.getElementById('search').addEventListener('input', function() {
    const searchTerm = this.value;
    if (searchTerm.length >= 2) {
        console.log('البحث عن: ' + searchTerm);
    }
});

// تطبيق الفلاتر تلقائياً
document.getElementById('stock_status').addEventListener('change', function() {
    this.form.submit();
});
</script>
@endsection

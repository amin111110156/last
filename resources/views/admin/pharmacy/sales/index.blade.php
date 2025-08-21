@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="fas fa-shopping-cart"></i> مبيعات الصيدلية #{{ $pharmacy->id }}</h2>
                <a href="{{ route('admin.pharmacy.pharmacies') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-right"></i> رجوع
                </a>
            </div>

            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4><i class="fas fa-list"></i> قائمة المبيعات</h4>
                    <a href="{{ route('admin.pharmacy.sales.create', $pharmacy) }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> بيع دواء جديد
                    </a>
                </div>
                <div class="card-body">
                    @if($sales->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>رقم البيع</th>
                                        <th>الأدوية</th>
                                        <th>الكمية</th>
                                        <th>السعر للوحدة</th>
                                        <th>المبلغ الإجمالي</th>
                                        <th>الحالة</th>
                                        <th>التاريخ</th>
                                        <th>الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($sales as $sale)
                                    <tr>
                                        <td>{{ $sale->id }}</td>
                                        <!-- عرض جميع الأدوية في قائمة -->
                                        <td>
                                            <ul class="mb-0">
                                                @foreach($sale->items as $item)
                                                    <li>{{ $item->medication->medication_name ?? 'تم الحذف' }}</li>
                                                @endforeach
                                            </ul>
                                        </td>
                                        <!-- عرض الكميات لكل دواء -->
                                        <td>
                                            <ul class="mb-0">
                                                @foreach($sale->items as $item)
                                                    <li>{{ number_format($item->quantity) }}</li>
                                                @endforeach
                                            </ul>
                                        </td>
                                        <!-- عرض سعر الوحدة لكل دواء -->
                                        <td>
                                            <ul class="mb-0">
                                                @foreach($sale->items as $item)
                                                    <li>{{ number_format($item->unit_price, 2) }} ج.م</li>
                                                @endforeach
                                            </ul>
                                        </td>
                                        <!-- المبلغ الإجمالي للفاتورة -->
                                        <td>{{ number_format($sale->total_amount, 2) }} ج.م</td>
                                        <!-- الحالة -->
                                        <td>
                                            @switch($sale->status)
                                                @case('pending')
                                                    <span class="badge bg-warning">معلق</span>
                                                    @break
                                                @case('completed')
                                                    <span class="badge bg-success">مكتمل</span>
                                                    @break
                                                @case('cancelled')
                                                    <span class="badge bg-danger">ملغى</span>
                                                    @break
                                                @default
                                                    <span class="badge bg-secondary">{{ $sale->status }}</span>
                                            @endswitch
                                        </td>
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
                                                            onclick="return confirm('هل أنت متأكد من حذف هذه العملية؟')">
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

            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('admin.pharmacy.pharmacies') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-right"></i> رجوع
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

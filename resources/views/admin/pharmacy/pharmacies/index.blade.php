@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="fas fa-pills"></i> إدارة الصيدليات</h2>
                <a href="{{ route('admin.pharmacy.pharmacies.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> إضافة صيدلية جديدة
                </a>
            </div>

            <div class="card">
                <div class="card-header">
                    <h4><i class="fas fa-list"></i> قائمة الصيدليات</h4>
                </div>
                <div class="card-body">
                    @if($pharmacies->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>اسم الصيدلية</th>
                                        <th>العنوان</th>
                                        <th>رقم الهاتف</th>
                                        <th>رقم الترخيص</th>
                                        <th>مدير الصيدلية</th>
                                        <th>الحالة</th>
                                        <th>الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pharmacies as $pharmacy)
                                    <tr>
                                        <td>{{ $pharmacy->name }}</td>
                                        <td>{{ $pharmacy->address }}</td>
                                        <td>{{ $pharmacy->phone }}</td>
                                        <td>{{ $pharmacy->license_number }}</td>
                                        <td>{{ $pharmacy->manager_name }}</td>
                                        <td>
                                            @if($pharmacy->status === 'active')
                                                <span class="badge bg-success">نشطة</span>
                                            @else
                                                <span class="badge bg-danger">غير نشطة</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('admin.pharmacy.pharmacies.show', $pharmacy) }}" 
                                                   class="btn btn-sm btn-info">
                                                    <i class="fas fa-eye"></i> عرض
                                                </a>
                                                <a href="{{ route('admin.pharmacy.pharmacies.edit', $pharmacy) }}" 
                                                   class="btn btn-sm btn-warning">
                                                    <i class="fas fa-edit"></i> تعديل
                                                </a>
                                                <form action="{{ route('admin.pharmacy.pharmacies.destroy', $pharmacy) }}" 
                                                      method="POST" style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" 
                                                            onclick="return confirm('هل أنت متأكد من حذف هذه الصيدلية؟')">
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
                            <h4>لا توجد صيدليات</h4>
                            <p class="text-muted">يمكنك إضافة صيدلية جديدة بالضغط على الزر أعلاه</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
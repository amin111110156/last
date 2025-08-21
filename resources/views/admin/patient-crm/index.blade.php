@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4><i class="fas fa-users"></i> إدارة علاقات المرضى (CRM)</h4>
                    <a href="{{ route('admin.patient-crm.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-right"></i> رجوع
                    </a>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    <!-- البحث في المرضى -->
                    <div class="mb-4">
                        <form action="{{ route('admin.patient-crm.index') }}" method="GET" class="d-flex gap-2">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="ابحث عن مريض..." class="form-control flex-grow-1">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search"></i> بحث
                            </button>
                        </form>
                    </div>

                    <!-- جدول المرضى -->
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>اسم المريض</th>
                                    <th>رقم الهاتف</th>
                                    <th>آخر زيارة</th>
                                    <th>الزيارات الإجمالية</th>
                                    <th>الإنفاق الإجمالي</th>
                                    <th>نقط الولاء</th>
                                    <th>الطبيب المفضل</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($patients as $patient)
                                    <tr>
                                        <td>{{ $patient->user->name }}</td>
                                        <td>{{ $patient->phone }}</td>
                                        <td>
                                            @if($patient->crm && $patient->crm->last_visit)
                                                {{ \Carbon\Carbon::parse($patient->crm->last_visit)->format('Y-m-d') }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>{{ $patient->crm ? $patient->crm->total_visits : 0 }}</td>
                                        <td>{{ number_format($patient->crm ? $patient->crm->total_spent : 0, 2) }} ج.م</td>
                                        <td>{{ $patient->crm ? $patient->crm->loyalty_points : 0 }}</td>
                                        <td>
                                            @if($patient->crm && $patient->crm->preferredDoctor)
                                                {{ $patient->crm->preferredDoctor->user->name }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td class="d-flex gap-1">
                                            <a href="{{ route('admin.patient-crm.show', $patient) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i> عرض
                                            </a>
                                            <!-- ✅ تم تصحيح الرابط هنا -->
                                            <a href="{{ route('admin.patient-crm.editProfile', $patient) }}" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i> تعديل
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-muted">لا توجد بيانات لعرضها</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- التصفح -->
                    @if($patients instanceof \Illuminate\Pagination\LengthAwarePaginator)
                        <div class="d-flex justify-content-center mt-3">
                            {{ $patients->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
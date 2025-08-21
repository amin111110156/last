@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-user-md"></i> إدارة الأطباء</h2>
        <div>
            <a href="{{ route('admin.doctors.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> إضافة طبيب جديد
            </a>
            <a href="{{ url('admin/doctors/doctors/schedule') }}" class="btn btn-info">
                <i class="fas fa-calendar-alt"></i> جداول الأطباء
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            @if($doctors->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>الاسم</th>
                                <th>البريد الإلكتروني</th>
                                <th>التخصص</th>
                                <th>رقم الترخيص</th>
                                <th>رقم الهاتف</th>
                                <th>الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($doctors as $doctor)
                            <tr>
                                <td>{{ $doctor->user->name }}</td>
                                <td>{{ $doctor->user->email }}</td>
                                <td>{{ $doctor->specialization }}</td>
                                <td>{{ $doctor->license_number }}</td>
                                <td>{{ $doctor->phone }}</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.doctors.show', $doctor) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i> عرض
                                        </a>
                                        <a href="{{ route('admin.doctors.edit', $doctor) }}" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i> تعديل
                                        </a>
                                        <form action="{{ route('admin.doctors.destroy', $doctor) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد من حذف هذا الطبيب؟')">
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
                    <i class="fas fa-user-md fa-3x text-muted mb-3"></i>
                    <h4>لا توجد أطباء</h4>
                    <p class="text-muted">يمكنك إضافة طبيب جديد بالضغط على الزر أعلاه</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

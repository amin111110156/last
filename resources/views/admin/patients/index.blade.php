@extends('layouts.admin')

@section('title', 'إدارة المرضى')

{{-- ==================== يبدأ التعديل من هنا ==================== --}}
@section('styles')
<style>
    /* 
     * تم تعديل هذا الكود لتطبيق التدرج اللوني (gradient)
     * الموجود في صفحة تسجيل الدخول على رأس الجدول.
     */
    .table-custom-header {
        /* تطبيق التدرج اللوني من اليسار إلى اليمين */
        background: linear-gradient(to left, #00c6ff, #563d7c);
        color: white;
    }
</style>
@endsection
{{-- ==================== ينتهي التعديل هنا ==================== --}}


@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800">
        <i class="fas fa-user-injured"></i> إدارة المرضى
    </h1>
    <a href="{{ route('admin.patients.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> إضافة مريض جديد
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">قائمة المرضى</h6>
    </div>
    <div class="card-body">
        
        <form action="{{ route('admin.patients.index') }}" method="GET" class="mb-4">
            <div class="input-group">
                <input type="text" name="search" class="form-control" placeholder="ابحث بالاسم أو رقم المريض..." value="{{ request('search') }}">
                <button class="btn btn-primary" type="submit">
                    <i class="fas fa-search"></i> بحث
                </button>
                @if(request('search'))
                    <a href="{{ route('admin.patients.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-times"></i> إلغاء
                    </a>
                @endif
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover" width="100%" cellspacing="0">
                {{-- تم استخدام نفس الكلاس المخصص ولكن بتصميم مختلف --}}
                <thead class="table-custom-header">
                    <tr>
                        <th>#</th>
                        <th>الاسم</th>
                        <th>البريد الإلكتروني</th>
                        <th>رقم الهاتف</th>
                        <!-- ✅ استبدال تاريخ الميلاد بالعمر -->
                        <th>العمر</th>
                        <th>الجنس</th>
                        <th style="width: 150px;">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($patients as $patient)
                        <tr>
                            <td>{{ $patient->id }}</td>
                            <td>{{ $patient->user->name }}</td>
                            <td>{{ $patient->user->email }}</td>
                            <td>{{ $patient->phone }}</td>
                            <!-- ✅ عرض العمر -->
                            <td>{{ $patient->age }} سنة</td>
                            <td>{{ $patient->gender == 'male' ? 'ذكر' : 'أنثى' }}</td>
                            <td>
                                <a href="{{ route('admin.patients.show', $patient->id) }}" class="btn btn-info btn-sm" title="عرض">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.patients.edit', $patient->id) }}" class="btn btn-warning btn-sm" title="تعديل">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.patients.destroy', $patient->id) }}" method="POST" class="d-inline" onsubmit="return confirm('هل أنت متأكد من رغبتك في حذف هذا المريض؟');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="حذف">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">
                                @if(request('search'))
                                    لا توجد نتائج للبحث عن "{{ request('search') }}".
                                @else
                                    لا يوجد مرضى مسجلون حاليًا.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
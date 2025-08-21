@extends('layouts.admin')

@section('content')
<div class="container">
    <h2>إدارة الخدمات</h2>
    <a href="{{ route('admin.services.create') }}" class="btn btn-primary mb-3">إضافة خدمة جديدة</a>
    
    <table class="table table-striped">
        <thead>
            <tr>
                <th>اسم الخدمة</th>
                <th>الوصف</th>
                <th>السعر</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            @foreach($services as $service)
            <tr>
                <td>{{ $service->name }}</td>
                <td>{{ $service->description }}</td>
                <td>{{ number_format($service->price, 2) }} ج.م</td>
                <td>
                    <a href="{{ route('admin.services.edit', $service) }}" class="btn btn-sm btn-warning">تعديل</a>
                    <form action="{{ route('admin.services.destroy', $service) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد؟')">حذف</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
@extends('layouts.admin')

@section('content')
<div class="container">
    <h2>إضافة خدمة جديدة</h2>
    
    <form action="{{ route('admin.services.store') }}" method="POST">
        @csrf
        <div class="form-group mb-3">
            <label for="name">اسم الخدمة</label>
            <input type="text" class="form-control" name="name" required>
        </div>
        <div class="form-group mb-3">
            <label for="description">الوصف</label>
            <textarea name="description" class="form-control"></textarea>
        </div>
        <div class="form-group mb-3">
            <label for="price">السعر</label>
            <input type="number" step="0.01" class="form-control" name="price" required>
        </div>
        <button type="submit" class="btn btn-success">حفظ</button>
        <a href="{{ route('admin.services.index') }}" class="btn btn-secondary">إلغاء</a>
    </form>
</div>
@endsection
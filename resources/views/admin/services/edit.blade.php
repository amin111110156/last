@extends('layouts.admin')

@section('content')
<div class="container">
    <h2>تعديل الخدمة</h2>
    
    <form action="{{ route('admin.services.update', $service) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group mb-3">
            <label for="name">اسم الخدمة</label>
            <input type="text" class="form-control" name="name" value="{{ $service->name }}" required>
        </div>
        <div class="form-group mb-3">
            <label for="description">الوصف</label>
            <textarea name="description" class="form-control">{{ $service->description }}</textarea>
        </div>
        <div class="form-group mb-3">
            <label for="price">السعر</label>
            <input type="number" step="0.01" class="form-control" name="price" value="{{ $service->price }}" required>
        </div>
        <button type="submit" class="btn btn-success">تحديث</button>
        <a href="{{ route('admin.services.index') }}" class="btn btn-secondary">إلغاء</a>
    </form>
</div>
@endsection
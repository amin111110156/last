@extends('layouts.admin')

@section('content')
<div class="container">
    <h2>تعديل المستخدم</h2>
    
    <form action="{{ route('admin.users.update', $user) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group mb-3">
            <label for="name">الاسم</label>
            <input type="text" class="form-control" name="name" value="{{ $user->name }}" required>
        </div>
        <div class="form-group mb-3">
            <label for="email">البريد الإلكتروني</label>
            <input type="email" class="form-control" name="email" value="{{ $user->email }}" required>
        </div>
        <div class="form-group mb-3">
            <label for="password">كلمة المرور (اتركها فارغة إذا لم ترد التغيير)</label>
            <input type="password" class="form-control" name="password">
        </div>
        <div class="form-group mb-3">
            <label for="password_confirmation">تأكيد كلمة المرور</label>
            <input type="password" class="form-control" name="password_confirmation">
        </div>
        <div class="form-group mb-3">
            <label for="role">الصلاحية</label>
            <select name="role" class="form-control" required>
                <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>مدير النظام</option>
                <option value="doctor" {{ $user->role == 'doctor' ? 'selected' : '' }}>طبيب</option>
                <option value="receptionist" {{ $user->role == 'receptionist' ? 'selected' : '' }}>موظف استقبال</option>
                <option value="patient" {{ $user->role == 'patient' ? 'selected' : '' }}>مريض</option>
            </select>
        </div>
        <button type="submit" class="btn btn-success">تحديث</button>
        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">إلغاء</a>
    </form>
</div>
@endsection
@extends('layouts.admin')

@section('content')
<div class="container">
    <h2>إنشاء مستخدم جديد</h2>
    
    <form action="{{ route('admin.users.store') }}" method="POST">
        @csrf
        <div class="form-group mb-3">
            <label for="name">الاسم</label>
            <input type="text" class="form-control" name="name" required>
        </div>
        <div class="form-group mb-3">
            <label for="email">البريد الإلكتروني</label>
            <input type="email" class="form-control" name="email" required>
        </div>
        <div class="form-group mb-3">
            <label for="password">كلمة المرور</label>
            <input type="password" class="form-control" name="password" required>
        </div>
        <div class="form-group mb-3">
            <label for="password_confirmation">تأكيد كلمة المرور</label>
            <input type="password" class="form-control" name="password_confirmation" required>
        </div>
        <div class="form-group mb-3">
            <label for="role">الصلاحية</label>
            <select name="role" class="form-control" required>
                <option value="">اختر الصلاحية</option>
                <option value="admin">مدير النظام</option>
                <option value="doctor">طبيب</option>
                <option value="receptionist">موظف استقبال</option>
                <option value="patient">مريض</option>
            </select>
        </div>
        <button type="submit" class="btn btn-success">إنشاء</button>
        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">إلغاء</a>
    </form>
</div>
@endsection
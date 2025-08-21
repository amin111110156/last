@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="fas fa-bell"></i> إدارة الإشعارات</h2>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-right"></i> رجوع
                </a>
            </div>

            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4><i class="fas fa-list"></i> قائمة الإشعارات</h4>
                    <div class="btn-group">
                        <a href="{{ route('admin.notifications.settings') }}" class="btn btn-info">
                            <i class="fas fa-cog"></i> إعدادات الإشعارات
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if(auth()->user()->notifications->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>الرسالة</th>
                                        <th>التاريخ</th>
                                        <th>الحالة</th>
                                        <th>الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach(auth()->user()->notifications as $notification)
                                    <tr>
                                        <td>{{ $notification->data['message'] ?? 'إشعار جديد' }}</td>
                                        <td>{{ $notification->created_at->format('Y-m-d H:i') }}</td>
                                        <td>
                                            @if($notification->read_at)
                                                <span class="badge bg-success">مقروء</span>
                                            @else
                                                <span class="badge bg-warning">غير مقروء</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                @if(!$notification->read_at)
                                                    <form action="{{ route('admin.notifications.read', $notification->id) }}" method="POST" style="display:inline;">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-primary">
                                                            <i class="fas fa-check"></i> وضع علامة كمقروء
                                                        </button>
                                                    </form>
                                                @endif
                                                <form action="{{ route('admin.notifications.destroy', $notification->id) }}" method="POST" style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد من حذف هذا الإشعار؟')">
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
                            <i class="fas fa-bell-slash fa-3x text-muted mb-3"></i>
                            <h4>لا توجد إشعارات</h4>
                            <p class="text-muted">ستظهر الإشعارات هنا عند وصولها</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-right"></i> رجوع
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

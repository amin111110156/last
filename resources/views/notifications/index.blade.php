@extends('layouts.' . (auth()->user()->role == 'patient' ? 'patient' : 'admin'))

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-bell"></i> الإشعارات</h2>
            @if(auth()->user()->unreadNotifications->count() > 0)
                <form action="{{ route('notifications.readAll') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-primary">
                        <i class="fas fa-check-double"></i> وضع علامة على الكل كمقروء
                    </button>
                </form>
            @endif
        </div>

        <div class="card">
            <div class="card-body">
                @if($notifications->count() > 0)
                    <div class="list-group">
                        @foreach($notifications as $notification)
                        <div class="list-group-item {{ $notification->read_at ? '' : 'list-group-item-info' }}">
                            <div class="d-flex justify-content-between">
                                <div>
                                    @if(!$notification->read_at)
                                        <span class="badge bg-danger">جديد</span>
                                    @endif
                                    {{ $notification->data['message'] ?? 'إشعار جديد' }}
                                    <br>
                                    <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                                </div>
                                <div>
                                    <form action="{{ route('notifications.destroy', $notification->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('هل أنت متأكد من حذف هذا الإشعار؟')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                    @if(!$notification->read_at)
                                        <form action="{{ route('notifications.read', $notification->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-success">
                                                <i class="fas fa-check"></i> قراءة
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <div class="mt-4">
                        {{ $notifications->links() }}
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
    </div>
</div>
@endsection
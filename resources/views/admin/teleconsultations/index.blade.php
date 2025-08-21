@extends('layouts.admin')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-video"></i> الاستشارات عن بُعد</h2>
            <a href="{{ route('admin.teleconsultations.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> جدولة استشارة جديدة
            </a>
        </div>

        <div class="card">
            <div class="card-body">
                @if($teleconsultations->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>رقم الاستشارة</th>
                                    <th>المريض</th>
                                    <th>الطبيب</th>
                                    <th>التاريخ والوقت</th>
                                    <th>المدة</th>
                                    <th>الحالة</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($teleconsultations as $teleconsultation)
                                <tr>
                                    <td>{{ $teleconsultation->id }}</td>
                                    <td>{{ $teleconsultation->patient->user->name }}</td>
                                    <td>{{ $teleconsultation->doctor->user->name }}</td>
                                    <td>{{ $teleconsultation->scheduled_at->format('Y-m-d H:i') }}</td>
                                    <td>{{ $teleconsultation->duration ? $teleconsultation->duration . ' دقيقة' : '-' }}</td>
                                    <td>
                                        @switch($teleconsultation->status)
                                            @case('scheduled')
                                                <span class="badge bg-warning">مجدولة</span>
                                                @break
                                            @case('in_progress')
                                                <span class="badge bg-info">قيد التنفيذ</span>
                                                @break
                                            @case('completed')
                                                <span class="badge bg-success">مكتملة</span>
                                                @break
                                            @case('cancelled')
                                                <span class="badge bg-danger">ملغاة</span>
                                                @break
                                        @endswitch
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('admin.teleconsultations.show', $teleconsultation) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i> عرض
                                            </a>
                                            <a href="{{ route('admin.teleconsultations.edit', $teleconsultation) }}" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i> تعديل
                                            </a>
                                            @if($teleconsultation->status == 'scheduled')
                                                <form action="{{ route('admin.teleconsultations.start', $teleconsultation) }}" method="POST" style="display:inline;">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-success">
                                                        <i class="fas fa-play"></i> بدء
                                                    </button>
                                                </form>
                                            @elseif($teleconsultation->status == 'in_progress')
                                                <form action="{{ route('admin.teleconsultations.end', $teleconsultation) }}" method="POST" style="display:inline;">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-danger">
                                                        <i class="fas fa-stop"></i> إنهاء
                                                    </button>
                                                </form>
                                            @endif
                                            <form action="{{ route('admin.teleconsultations.destroy', $teleconsultation) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد من حذف هذه الاستشارة؟')">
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
                        <i class="fas fa-video fa-3x text-muted mb-3"></i>
                        <h4>لا توجد استشارات عن بُعد</h4>
                        <p class="text-muted">يمكنك جدولة استشارة جديدة بالضغط على الزر أعلاه</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
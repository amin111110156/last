@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4><i class="fas fa-bell"></i> التذكيرات لـ {{ $patient->user->name }}</h4>
                    <a href="{{ route('admin.patient-crm.show', $patient) }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> العودة للملف
                    </a>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- إضافة تذكير جديد -->
                    <div class="mb-4">
                        <form action="{{ route('admin.patient-crm.storeReminder', $patient) }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-3">
                                    <label for="reminder_type" class="form-label">نوع التذكير</label>
                                    <select name="reminder_type" id="reminder_type" class="form-select" required>
                                        <option value="appointment">موعد طبي</option>
                                        <option value="medication">دواء</option>
                                        <option value="followup">متابعة</option>
                                        <option value="birthday">عيد ميلاد</option>
                                        <option value="general">عام</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label for="title" class="form-label">العنوان</label>
                                    <input type="text" name="title" id="title" class="form-control" required>
                                </div>
                                <div class="col-md-3">
                                    <label for="reminder_date" class="form-label">التاريخ</label>
                                    <input type="date" name="reminder_date" id="reminder_date" class="form-control" required>
                                </div>
                                <div class="col-md-3">
                                    <label for="reminder_time" class="form-label">الوقت</label>
                                    <input type="time" name="reminder_time" id="reminder_time" class="form-control">
                                </div>
                            </div>
                            <div class="mt-3">
                                <label for="description" class="form-label">الوصف</label>
                                <textarea name="description" id="description" class="form-control" rows="3"></textarea>
                            </div>
                            <div class="mt-3">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-plus"></i> إضافة تذكير
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- قائمة التذكيرات -->
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>العنوان</th>
                                    <th>النوع</th>
                                    <th>التاريخ والوقت</th>
                                    <th>الحالة</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($reminders as $reminder)
                                    <tr>
                                        <td>{{ $reminder->title }}</td>
                                        <td>
                                            @switch($reminder->reminder_type)
                                                @case('appointment')
                                                    <span class="badge bg-primary">موعد طبي</span>
                                                    @break
                                                @case('medication')
                                                    <span class="badge bg-success">دواء</span>
                                                    @break
                                                @case('followup')
                                                    <span class="badge bg-warning">متابعة</span>
                                                    @break
                                                @case('birthday')
                                                    <span class="badge bg-danger">عيد ميلاد</span>
                                                    @break
                                                @default
                                                    <span class="badge bg-info">عام</span>
                                            @endswitch
                                        </td>
                                        <td>
                                            {{ \Carbon\Carbon::parse($reminder->reminder_date)->format('Y-m-d') }}
                                            @if($reminder->reminder_time)
                                                {{ $reminder->reminder_time }}
                                            @endif
                                        </td>
                                        <td>
                                            @if($reminder->status == 'pending')
                                                <span class="badge bg-secondary">قيد الانتظار</span>
                                            @elseif($reminder->status == 'sent')
                                                <span class="badge bg-success">تم الإرسال</span>
                                            @else
                                                <span class="badge bg-danger">{{ $reminder->status }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($reminder->status == 'pending')
                                                <a href="{{ route('admin.patient-crm.markReminderAsSent', $reminder) }}" class="btn btn-sm btn-success">
                                                    <i class="fas fa-paper-plane"></i> إرسال
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">لا توجد تذكيرات</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
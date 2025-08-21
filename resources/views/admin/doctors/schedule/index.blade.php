@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4><i class="fas fa-calendar-alt"></i> جداول الأطباء</h4>
                    <a href="{{ route('admin.doctors.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-right"></i> رجوع
                    </a>
                </div>
                <div class="card-body">
                    @if($doctors->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>الطبيب</th>
                                        <th>التخصص</th>
                                        <th>أيام العمل</th>
                                        <th>ساعات العمل</th>
                                        <th>فترة الاستراحة</th>
                                        <th>إعدادات السلاوت</th>
                                        <th>الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($doctors as $doctor)
                                    <tr>
                                        <td>{{ $doctor->user->name }}</td>
                                        <td>{{ $doctor->specialization }}</td>
                                        <td>
                                            @if($doctor->work_days)
                                                @php
                                                    $days = json_decode($doctor->work_days, true);
                                                    $dayNames = [
                                                        'sunday' => 'الأحد',
                                                        'monday' => 'الاثنين',
                                                        'tuesday' => 'الثلاثاء',
                                                        'wednesday' => 'الأربعاء',
                                                        'thursday' => 'الخميس',
                                                        'friday' => 'الجمعة',
                                                        'saturday' => 'السبت'
                                                    ];
                                                    $selectedDays = [];
                                                    if(is_array($days)) {
                                                        foreach($days as $day => $active) {
                                                            if($active) {
                                                                $selectedDays[] = $dayNames[$day] ?? $day;
                                                            }
                                                        }
                                                    }
                                                @endphp
                                                @if(count($selectedDays) > 0)
                                                    {{ implode(', ', $selectedDays) }}
                                                @else
                                                    <span class="text-muted">غير محدد</span>
                                                @endif
                                            @else
                                                <span class="text-muted">غير محدد</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($doctor->start_work_time && $doctor->end_work_time)
                                                {{ date('g:i A', strtotime($doctor->start_work_time)) }} - 
                                                {{ date('g:i A', strtotime($doctor->end_work_time)) }}
                                            @else
                                                <span class="text-danger">غير محدد</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($doctor->break_start && $doctor->break_end)
                                                {{ date('g:i A', strtotime($doctor->break_start)) }} - 
                                                {{ date('g:i A', strtotime($doctor->break_end)) }}
                                            @else
                                                <span class="text-muted">لا توجد</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($doctor->slot_duration && $doctor->buffer_time)
                                                كشف: {{ $doctor->slot_duration }} دقيقة<br>
                                                فاصل: {{ $doctor->buffer_time }} دقيقة
                                            @else
                                                <span class="text-danger">غير محدد</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.doctors.schedule.edit', $doctor) }}" 
                                               class="btn btn-primary btn-sm">
                                                <i class="fas fa-edit"></i> تعديل
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-user-md fa-3x text-muted mb-3"></i>
                            <h4 class="text-muted">لا توجد أطباء</h4>
                            <a href="{{ route('admin.doctors.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus"></i> إضافة طبيب جديد
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
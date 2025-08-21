@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4><i class="fas fa-calendar-alt"></i> تعديل جدول الطبيب: {{ $doctor->user->name }}</h4>
                    <a href="{{ route('admin.doctors.schedule.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-right"></i> رجوع
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.doctors.schedule.update', $doctor) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <!-- === أيام العمل === -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <div class="form-group">
                                    <label><i class="fas fa-calendar-week"></i> أيام العمل</label>
                                    @php
                                        $workDays = $doctor->work_days ? json_decode($doctor->work_days, true) : [];
                                        $days = [
                                            'sunday' => 'الأحد',
                                            'monday' => 'الاثنين',
                                            'tuesday' => 'الثلاثاء',
                                            'wednesday' => 'الأربعاء',
                                            'thursday' => 'الخميس',
                                            'friday' => 'الجمعة',
                                            'saturday' => 'السبت'
                                        ];
                                    @endphp
                                    <div class="row">
                                        @foreach($days as $key => $name)
                                            <div class="col-md-3 col-sm-4 col-6 mb-2 d-flex justify-content-end">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" 
                                                           name="work_days[{{ $key }}]" 
                                                           id="day_{{ $key }}"
                                                           value="1"
                                                           {{ (isset($workDays[$key]) && $workDays[$key]) ? 'checked' : '' }}>
                                                    <label class="form-check-label mr-2" for="day_{{ $key }}">
                                                        {{ $name }}
                                                    </label>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- === ساعات العمل === -->
                        <div class="row mb-4">
                            <div class="col-md-6 order-2">
                                <div class="form-group">
                                    <label for="start_work_time"><i class="fas fa-clock"></i> وقت بدء العمل</label>
                                    <input type="time" class="form-control" id="start_work_time" 
                                           name="start_work_time" 
                                           value="{{ old('start_work_time', $doctor->start_work_time ? date('H:i', strtotime($doctor->start_work_time)) : '') }}" 
                                           required>
                                </div>
                            </div>
                            <div class="col-md-6 order-1">
                                <div class="form-group">
                                    <label for="end_work_time"><i class="fas fa-clock"></i> وقت إنهاء العمل</label>
                                    <input type="time" class="form-control" id="end_work_time" 
                                           name="end_work_time" 
                                           value="{{ old('end_work_time', $doctor->end_work_time ? date('H:i', strtotime($doctor->end_work_time)) : '') }}" 
                                           required>
                                </div>
                            </div>
                        </div>

                        <!-- === فترة الاستراحة === -->
                        <div class="row mb-4">
                            <div class="col-md-6 order-2">
                                <div class="form-group">
                                    <label for="break_start"><i class="fas fa-coffee"></i> بداية فترة الاستراحة (اختياري)</label>
                                    <input type="time" class="form-control" id="break_start" 
                                           name="break_start" 
                                           value="{{ old('break_start', $doctor->break_start ? date('H:i', strtotime($doctor->break_start)) : '') }}">
                                </div>
                            </div>
                            <div class="col-md-6 order-1">
                                <div class="form-group">
                                    <label for="break_end"><i class="fas fa-coffee"></i> نهاية فترة الاستراحة (اختياري)</label>
                                    <input type="time" class="form-control" id="break_end" 
                                           name="break_end" 
                                           value="{{ old('break_end', $doctor->break_end ? date('H:i', strtotime($doctor->break_end)) : '') }}">
                                </div>
                            </div>
                        </div>

                        <!-- === إعدادات السلاوت === -->
                        <div class="row mb-4">
                            <div class="col-md-6 order-2">
                                <div class="form-group">
                                    <label for="slot_duration"><i class="fas fa-hourglass-half"></i> مدة الكشف (بالدقائق)</label>
                                    <input type="number" class="form-control" id="slot_duration" 
                                           name="slot_duration" 
                                           value="{{ old('slot_duration', $doctor->slot_duration ?? 20) }}" 
                                           min="5" max="120" required>
                                    <small class="form-text text-muted">مثلاً: 20 دقيقة</small>
                                </div>
                            </div>
                            <div class="col-md-6 order-1">
                                <div class="form-group">
                                    <label for="buffer_time"><i class="fas fa-pause"></i> الفاصل بين الكشوفات (بالدقائق)</label>
                                    <input type="number" class="form-control" id="buffer_time" 
                                           name="buffer_time" 
                                           value="{{ old('buffer_time', $doctor->buffer_time ?? 5) }}" 
                                           min="0" max="30" required>
                                    <small class="form-text text-muted">مثلاً: 5 دقائق</small>
                                </div>
                            </div>
                        </div>

                        <!-- === معلومات مهمة === -->
                        <div class="alert alert-info">
                            <h5><i class="fas fa-info-circle"></i> معلومات مهمة:</h5>
                            <ul class="mb-0">
                                <li>اختر أيام العمل التي يعمل فيها الطبيب</li>
                                <li>كل سلاوت = مدة الكشف + الفاصل</li>
                                <li>مثال: كشف 20 دقيقة + فاصل 5 دقائق = سلاوت 25 دقيقة</li>
                                <li>فترة الاستراحة تُعرض كـ "غير متاحة" للمريض</li>
                            </ul>
                        </div>

                        <!-- === الأزرار === -->
                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save"></i> حفظ الإعدادات
                            </button>
                            <a href="{{ route('admin.doctors.schedule.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-right"></i> رجوع
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
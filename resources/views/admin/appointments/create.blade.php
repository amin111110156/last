@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4><i class="fas fa-calendar-plus"></i> حجز موعد جديد</h4>
                    <a href="{{ route('admin.appointments.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-right"></i> رجوع
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.appointments.store') }}" method="POST" id="appointmentForm">
                        @csrf
                        
                        <!-- === 1. اختيار الطبيب والمريض === -->
                        <div class="row mb-4">
                            <div class="col-md-6 order-2">
                                <div class="form-group">
                                    <label for="patient_id"><i class="fas fa-user"></i> اختر المريض</label>
                                    <select name="patient_id" id="patient_id" class="form-control select2" required>
                                        <option value="">اختر المريض من القائمة</option>
                                        @foreach($patients as $patient)
                                            <option value="{{ $patient->id }}">{{ $patient->user->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            
                            <div class="col-md-6 order-1">
                                <div class="form-group">
                                    <label for="doctor_id"><i class="fas fa-user-md"></i> اختر الطبيب</label>
                                    <select name="doctor_id" id="doctor_id" class="form-control" required>
                                        <option value="">اختر الطبيب</option>
                                        @foreach($doctors as $doctor)
                                            <option value="{{ $doctor->id }}"
                                                    data-slot-duration="{{ $doctor->slot_duration ?? 20 }}"
                                                    data-buffer-time="{{ $doctor->buffer_time ?? 5 }}"
                                                    data-start-time="{{ $doctor->start_work_time ? date('H:i', strtotime($doctor->start_work_time)) : '' }}"
                                                    data-end-time="{{ $doctor->end_work_time ? date('H:i', strtotime($doctor->end_work_time)) : '' }}"
                                                    data-break-start="{{ $doctor->break_start ? date('H:i', strtotime($doctor->break_start)) : '' }}"
                                                    data-break-end="{{ $doctor->break_end ? date('H:i', strtotime($doctor->break_end)) : '' }}"
                                                    data-work-days="{{ $doctor->work_days ?? '{}' }}">
                                                {{ $doctor->user->name }} - {{ $doctor->specialization }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div id="doctor_info" class="mt-2 p-3 bg-light rounded" style="display: none;">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <small>
                                                    <i class="fas fa-clock"></i> <strong>ساعات العمل:</strong><br>
                                                    <span id="working_hours" class="text-primary"></span>
                                                </small>
                                            </div>
                                            <div class="col-md-4">
                                                <small>
                                                    <i class="fas fa-coffee"></i> <strong>فترة الاستراحة:</strong><br>
                                                    <span id="break_time" class="text-warning"></span>
                                                </small>
                                            </div>
                                            <div class="col-md-4">
                                                <small>
                                                    <i class="fas fa-calendar-week"></i> <strong>أيام العمل:</strong><br>
                                                    <span id="work_days" class="text-success"></span>
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- === 2. التاريخ والوقت === -->
                        <div class="row mb-4">
                            <div class="col-md-6 order-2">
                                <div class="form-group">
                                    <label for="appointment_date"><i class="fas fa-calendar"></i> تاريخ الموعد</label>
                                    <input type="date" class="form-control" id="appointment_date" name="appointment_date" required>
                                    <small class="text-muted">سيتم عرض أيام العمل المتاحة تلقائيًا</small>
                                </div>
                            </div>
                            
                            <div class="col-md-6 order-1">
                                <div class="form-group">
                                    <label for="appointment_time"><i class="fas fa-clock"></i> وقت الموعد</label>
                                    <select name="appointment_time" id="appointment_time" class="form-control" required>
                                        <option value="">اختر وقتًا متاحًا</option>
                                    </select>
                                    <div id="loading_slots" class="text-muted mt-2" style="display: none;">
                                        <i class="fas fa-spinner fa-spin"></i> جاري تحميل الأوقات المتاحة...
                                    </div>
                                    <small class="text-muted">سيتم عرض الأوقات المتاحة تلقائيًا</small>
                                </div>
                            </div>
                        </div>

                        <!-- === 3. الخدمة والحالة === -->
                        <div class="row mb-4">
                            <div class="col-md-6 order-2">
                                <div class="form-group">
                                    <label for="service_id"><i class="fas fa-stethoscope"></i> اختر الخدمة (اختياري)</label>
                                    <select name="service_id" class="form-control">
                                        <option value="">بدون خدمة</option>
                                        @foreach($services as $service)
                                            <option value="{{ $service->id }}">{{ $service->name }} - {{ number_format($service->price, 2) }} ج.م</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            
                            <div class="col-md-6 order-1">
                                <div class="form-group">
                                    <label for="status"><i class="fas fa-info-circle"></i> الحالة</label>
                                    <select name="status" class="form-control" required>
                                        <option value="pending" selected>معلق</option>
                                        <option value="confirmed">مؤكد</option>
                                        <option value="completed">مكتمل</option>
                                        <option value="cancelled">ملغى</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- === 4. الملاحظات === -->
                        <div class="form-group mb-4">
                            <label for="notes"><i class="fas fa-comment"></i> الملاحظات</label>
                            <textarea name="notes" id="notes" class="form-control" rows="3" placeholder="أدخل أي ملاحظات إضافية..."></textarea>
                        </div>

                        <!-- === 5. معلومات مهمة === -->
                        <div class="alert alert-info mb-4">
                            <h5><i class="fas fa-info-circle"></i> معلومات مهمة:</h5>
                            <ul class="mb-0">
                                <li><i class="fas fa-check-circle text-success"></i> سيتم عرض الأوقات المتاحة فقط حسب جدول الطبيب</li>
                                <li><i class="fas fa-times-circle text-danger"></i> لا يمكن حجز موعد في فترة الاستراحة أو خارج ساعات العمل</li>
                                <li><i class="fas fa-ban text-warning"></i> لا يمكن حجز موعد في أيام لا يعمل فيها الطبيب</li>
                                <li><i class="fas fa-hourglass-half text-info"></i> كل سلاوت = مدة الكشف + الفاصل بين الكشوفات</li>
                            </ul>
                        </div>

                        <!-- === 6. الأزرار === -->
                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-calendar-check"></i> حجز الموعد
                            </button>
                            <a href="{{ route('admin.appointments.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-right"></i> رجوع
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // تفعيل Select2 على قائمة المرضى
    if (typeof $ !== 'undefined' && $.fn.select2) {
        $('#patient_id').select2({
            placeholder: 'ابحث عن المريض...',
            allowClear: true,
            language: {
                inputTooShort: function () {
                    return 'أدخل اسم المريض';
                },
                searching: function () {
                    return 'جاري البحث...';
                },
                noResults: function () {
                    return 'لم يتم العثور على مريض';
                }
            },
            dir: 'rtl'
        });
    }

    // عند اختيار طبيب
    const doctorSelect = document.getElementById('doctor_id');
    const doctorInfo = document.getElementById('doctor_info');
    const workingHours = document.getElementById('working_hours');
    const breakTime = document.getElementById('break_time');
    const workDaysSpan = document.getElementById('work_days');
    const appointmentDate = document.getElementById('appointment_date');
    const appointmentTime = document.getElementById('appointment_time');
    const loadingSlots = document.getElementById('loading_slots');
    const appointmentForm = document.getElementById('appointmentForm');

    doctorSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        
        if (selectedOption.value) {
            // عرض معلومات الطبيب
            const startTime = selectedOption.dataset.startTime;
            const endTime = selectedOption.dataset.endTime;
            const breakStart = selectedOption.dataset.breakStart;
            const breakEnd = selectedOption.dataset.breakEnd;
            const workDays = selectedOption.dataset.workDays ? JSON.parse(selectedOption.dataset.workDays) : {};
            
            if (startTime && endTime) {
                workingHours.textContent = `${formatTime24To12(startTime)} - ${formatTime24To12(endTime)}`;
            } else {
                workingHours.textContent = 'غير محدد';
            }
            
            if (breakStart && breakEnd) {
                breakTime.textContent = `${formatTime24To12(breakStart)} - ${formatTime24To12(breakEnd)}`;
            } else {
                breakTime.textContent = 'لا توجد فترة استراحة';
            }
            
            // عرض أيام العمل
            const dayNames = {
                'sunday': 'الأحد',
                'monday': 'الاثنين',
                'tuesday': 'الثلاثاء',
                'wednesday': 'الأربعاء',
                'thursday': 'الخميس',
                'friday': 'الجمعة',
                'saturday': 'السبت'
            };
            
            const activeDays = [];
            let hasWorkDays = false;
            
            if (Object.keys(workDays).length > 0) {
                hasWorkDays = true;
                for (const [day, isActive] of Object.entries(workDays)) {
                    if (isActive) {
                        activeDays.push(dayNames[day] || day);
                    }
                }
            }
            
            if (hasWorkDays) {
                if (activeDays.length > 0) {
                    workDaysSpan.textContent = activeDays.join(', ');
                } else {
                    workDaysSpan.textContent = 'لا توجد أيام عمل محددة';
                }
            } else {
                workDaysSpan.textContent = 'جميع الأيام';
            }
            
            doctorInfo.style.display = 'block';
            
            // التحقق من التاريخ الحالي إذا كان محددًا
            if (appointmentDate.value) {
                loadAvailableSlots();
            }
        } else {
            doctorInfo.style.display = 'none';
            resetTimeSlots();
        }
    });

    // تعيين التاريخ الافتراضي ليكون اليوم
    const today = new Date().toISOString().split('T')[0];
    appointmentDate.value = today;
    appointmentDate.min = today;

    // تنسيق الوقت من 24 ساعة إلى 12 ساعة
    function formatTime24To12(timeString) {
        if (!timeString) return '';
        
        try {
            const [hours, minutes] = timeString.split(':');
            let hour = parseInt(hours);
            const ampm = hour >= 12 ? 'م' : 'ص';
            hour = hour % 12;
            hour = hour ? hour : 12;
            return `${hour}:${minutes} ${ampm}`;
        } catch (e) {
            return timeString;
        }
    }

    // تحميل الأوقات المتاحة - التصحيح الأساسي
    function loadAvailableSlots() {
        const selectedDoctor = doctorSelect.options[doctorSelect.selectedIndex];
        const selectedDate = appointmentDate.value;
        
        if (!selectedDoctor.value || !selectedDate) {
            resetTimeSlots();
            return;
        }
        
        // عرض مؤشر التحميل
        loadingSlots.style.display = 'block';
        appointmentTime.disabled = true;
        appointmentTime.innerHTML = '<option value="">جاري التحميل...</option>';
        
        // استخدام route() لضمان المسار الصحيح - التصحيح المطلوب
        const url = "{{ route('admin.appointments.available-slots') }}?doctor_id=" + selectedDoctor.value + "&date=" + selectedDate;
        
        fetch(url)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                loadingSlots.style.display = 'none';
                appointmentTime.disabled = false;
                
                if (data.slots && data.slots.length > 0) {
                    appointmentTime.innerHTML = '<option value="">اختر وقتًا متاحًا</option>';
                    data.slots.forEach(slot => {
                        const option = document.createElement('option');
                        option.value = slot.time;
                        option.textContent = slot.display;
                        appointmentTime.appendChild(option);
                    });
                } else {
                    appointmentTime.innerHTML = '<option value="">لا توجد أوقات متاحة</option>';
                }
            })
            .catch(error => {
                loadingSlots.style.display = 'none';
                appointmentTime.disabled = false;
                appointmentTime.innerHTML = '<option value="">حدث خطأ في جلب الأوقات</option>';
                console.error('Error loading slots:', error);
                // إضافة رسالة تنبيه للمستخدم
                alert('حدث خطأ أثناء تحميل الأوقات المتاحة. يرجى المحاولة مرة أخرى.');
            });
    }
    
    // إعادة تعيين قائمة الأوقات
    function resetTimeSlots() {
        appointmentTime.innerHTML = '<option value="">اختر وقتًا متاحًا</option>';
    }

    // عند تغيير التاريخ
    appointmentDate.addEventListener('change', function() {
        if (doctorSelect.value) {
            loadAvailableSlots();
        } else {
            resetTimeSlots();
        }
    });

    // التحقق قبل إرسال النموذج
    appointmentForm.addEventListener('submit', function(e) {
        const selectedTime = appointmentTime.value;
        if (!selectedTime) {
            e.preventDefault();
            alert('يرجى اختيار وقت الموعد من القائمة المتاحة');
            return false;
        }
    });
});
</script>

<style>
/* Bootstrap RTL Support */
html[dir="rtl"] {
    direction: rtl;
    text-align: right;
}

.card-header {
    background-color: #f8f9fa;
    border-bottom: 1px solid #dee2e6;
}

.form-label {
    font-weight: bold;
    color: #495057;
}

.btn-success {
    background-color: #28a745;
    border-color: #28a745;
}

.select2-container {
    width: 100% !important;
}

.select2-selection {
    height: calc(1.5em + 0.75rem + 2px) !important;
    text-align: right !important;
}

.select2-selection__rendered {
    text-align: right !important;
    padding-right: 12px !important;
    padding-left: 20px !important;
}

.select2-selection__arrow {
    left: 12px !important;
    right: auto !important;
}

#doctor_info {
    background-color: #e9ecef !important;
    padding: 15px;
    border-radius: 8px;
    border: 1px solid #dee2e6;
}

@media (max-width: 768px) {
    .col-md-6 {
        margin-bottom: 15px;
    }
    
    #doctor_info .row > div {
        margin-bottom: 10px;
    }
    
    .order-1, .order-2 {
        order: 0 !important;
    }
}

/* RTL for Select2 */
.select2-container--default .select2-selection--single .select2-selection__rendered {
    text-align: right;
}

.select2-results__option {
    text-align: right;
}
</style>
@endsection
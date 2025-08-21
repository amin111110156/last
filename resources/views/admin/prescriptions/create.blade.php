@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4><i class="fas fa-prescription"></i> إنشاء روشتة جديدة</h4>
                    <a href="{{ route('admin.prescriptions.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-right"></i> رجوع
                    </a>
                </div>

                <div class="card-body">
                    <form action="{{ route('admin.prescriptions.store') }}" method="POST" id="prescriptionForm">
                        @csrf
                        
                        {{-- اختيار الموعد --}}
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="appointment_id" class="form-label fw-bold">اختر الموعد</label>
                                    <select name="appointment_id" id="appointment_id" class="form-select js-appointment-select" required>
                                        <option value="">اختر الموعد</option>
                                        @foreach($appointments as $appointment)
                                            <option 
                                                value="{{ $appointment->id }}"
                                                data-doctor-id="{{ $appointment->doctor_id }}"
                                            >
                                                #{{ $appointment->id }} - {{ $appointment->patient->user->name }} - 
                                                {{ $appointment->doctor->user->name }} - 
                                                {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('Y-m-d H:i') }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="text-muted">سيتم استخدام الطبيب المرتبط بهذا الموعد لحساب أوقات المراجعة المتاحة.</small>
                                </div>
                            </div>
                        </div>

                        {{-- ملاحظات الطبيب --}}
                        <div class="mb-4">
                            <label for="notes" class="form-label fw-bold">ملاحظات الطبيب</label>
                            <textarea name="notes" id="notes" class="form-control" rows="3">{{ old('notes') }}</textarea>
                        </div>

                        <!-- قسم موعد المراجعة (بتحميل الأوقات المتاحة) -->
                        <div class="card bg-light mb-4">
                            <div class="card-header">
                                <h5><i class="fas fa-calendar-check"></i> موعد المراجعة القادم</h5>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label for="followup_date" class="form-label">تاريخ المراجعة</label>
                                        <input type="date" name="followup_date" id="followup_date" class="form-control" value="{{ old('followup_date') }}">
                                        <small class="text-muted">اختر التاريخ أولاً ليتم تحميل الأوقات المتاحة.</small>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="followup_time" class="form-label">وقت المراجعة (الأوقات المتاحة)</label>
                                        <select name="followup_time" id="followup_time" class="form-select" disabled>
                                            <option value="">اختر الوقت</option>
                                        </select>
                                        <div id="loading_slots" class="text-muted mt-2" style="display:none;">
                                            <i class="fas fa-spinner fa-spin"></i> جاري تحميل الأوقات المتاحة...
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="followup_reason" class="form-label">سبب المراجعة</label>
                                        <input type="text" name="followup_reason" id="followup_reason" class="form-control" 
                                               value="{{ old('followup_reason') }}" placeholder="مثال: متابعة التحاليل، إعادة الكشف">
                                    </div>
                                </div>
                                <div class="mt-2">
                                    <small class="text-info d-block">
                                        <i class="fas fa-info-circle"></i>
                                        لا يمكن الحجز في غير أيام العمل، أو أثناء الاستراحة، أو خارج الساعات المحددة للطبيب.
                                    </small>
                                </div>
                            </div>
                        </div>

                        <!-- قسم الأدوية -->
                        <div class="card mb-4">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="mb-0"><i class="fas fa-pills"></i> الأدوية الموصوفة</h5>
                                <button type="button" class="btn btn-sm btn-primary" onclick="addMedicationRow()">
                                    <i class="fas fa-plus"></i> إضافة دواء آخر
                                </button>
                            </div>
                            <div class="card-body">
                                <div id="medications-container">
                                    <div class="medication-item mb-3 border p-3 rounded position-relative">
                                        <button type="button" class="btn btn-sm btn-danger position-absolute" 
                                                style="top: 5px; left: 10px; z-index: 10;" 
                                                onclick="removeMedicationRow(this)" 
                                                title="حذف الدواء">
                                            <i class="fas fa-times"></i>
                                        </button>
                                        <div class="row g-2">
                                            <div class="col-md-3">
                                                <label class="form-label">اختر الدواء</label>
                                                <select name="medications[0][id]" class="form-select js-medication-select" required>
                                                    <option value="">اختر الدواء</option>
                                                    @foreach($medications as $medication)
                                                        <option value="{{ $medication->id }}">
                                                            {{ $medication->medication_name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="d-flex justify-content-between align-items-center mb-1">
                                                    <label class="form-label mb-0">الجرعة</label>
                                                    <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" onclick="addDosageOption(0)" title="إضافة جرعة جديدة">
                                                        <i class="fas fa-plus"></i>
                                                    </button>
                                                </div>
                                                <select name="medications[0][dosage]" class="form-select js-dosage-select" required>
                                                    <option value="">اختر الجرعة</option>
                                                    <option value="125 ملغ">125 ملغ</option>
                                                    <option value="250 ملغ">250 ملغ</option>
                                                    <option value="500 ملغ">500 ملغ</option>
                                                    <option value="750 ملغ">750 ملغ</option>
                                                    <option value="1000 ملغ">1000 ملغ</option>
                                                    <option value="1 ملغ">1 ملغ</option>
                                                    <option value="2 ملغ">2 ملغ</option>
                                                    <option value="5 ملغ">5 ملغ</option>
                                                    <option value="10 ملغ">10 ملغ</option>
                                                    <option value="20 ملغ">20 ملغ</option>
                                                    <option value="1 جرعة">1 جرعة</option>
                                                    <option value="2 جرعة">2 جرعة</option>
                                                    <option value="نصف جرعة">نصف جرعة</option>
                                                    <option value="ربع جرعة">ربع جرعة</option>
                                                    <option value="ثلاثة أرباع الجرعة">ثلاثة أرباع الجرعة</option>
                                                </select>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="d-flex justify-content-between align-items-center mb-1">
                                                    <label class="form-label mb-0">عدد المرات</label>
                                                    <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" onclick="addFrequencyOption(0)" title="إضافة تكرار جديد">
                                                        <i class="fas fa-plus"></i>
                                                    </button>
                                                </div>
                                                <select name="medications[0][frequency]" class="form-select js-frequency-select" required>
                                                    <option value="">اختر التكرار</option>
                                                    <option value="مرة واحدة يومياً">مرة واحدة يومياً</option>
                                                    <option value="مرتين يومياً">مرتين يومياً</option>
                                                    <option value="3 مرات يومياً">3 مرات يومياً</option>
                                                    <option value="4 مرات يومياً">4 مرات يومياً</option>
                                                    <option value="كل 6 ساعات">كل 6 ساعات</option>
                                                    <option value="كل 8 ساعات">كل 8 ساعات</option>
                                                    <option value="كل 12 ساعة">كل 12 ساعة</option>
                                                    <option value="عند الحاجة">عند الحاجة</option>
                                                </select>
                                            </div>
                                            <div class="col-md-2">
                                                <label class="form-label">المدة (أيام)</label>
                                                <input type="number" name="medications[0][duration]" class="form-control" 
                                                       min="1" max="365" required>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="d-flex justify-content-between align-items-center mb-1">
                                                    <label class="form-label mb-0">التعليمات</label>
                                                    <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" onclick="addInstructionOption(0)" title="إضافة تعليمات جديدة">
                                                        <i class="fas fa-plus"></i>
                                                    </button>
                                                </div>
                                                <select name="medications[0][instructions]" class="form-select js-instructions-select">
                                                    <option value="">اختر التعليمات</option>
                                                    <option value="قبل الأكل">قبل الأكل</option>
                                                    <option value="بعد الأكل">بعد الأكل</option>
                                                    <option value="مع الأكل">مع الأكل</option>
                                                    <option value="على معدة فارغة">على معدة فارغة</option>
                                                    <option value="قبل النوم">قبل النوم</option>
                                                    <option value="عند الاستيقاظ">عند الاستيقاظ</option>
                                                    <option value="مع كمية كبيرة من الماء">مع كمية كبيرة من الماء</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div> <!-- /medication-item -->
                                </div> <!-- /medications-container -->
                            </div>
                        </div>

                        <!-- الأزرار -->
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.prescriptions.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-right"></i> رجوع
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save"></i> حفظ الروشتة
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- معلومات مساعدة -->
            <div class="alert alert-info mt-3">
                <h6 class="mb-1"><i class="fas fa-info-circle"></i> معلومات مهمة:</h6>
                <ul class="mb-0">
                    <li>الأوقات المعروضة في "وقت المراجعة" يتم جلبها من جدول عمل الطبيب المرتبط بالموعد المختار.</li>
                    <li>لن تظهر أوقات خارج ساعات العمل أو أثناء الاستراحة أو في أيام العطلة.</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
// ===== Select2 للدواء =====
document.addEventListener('DOMContentLoaded', function () {
    if (typeof $ !== 'undefined' && $.fn.select2) {
        // Select2 لحقل الموعد
        $('.js-appointment-select').select2({
            placeholder: "ابحث عن الموعد...",
            allowClear: true,
            width: '100%',
            language: {
                inputTooShort: () => "أدخل حرفًا واحدًا على الأقل للبحث",
                searching: () => "جارٍ البحث...",
                noResults: () => "لا توجد نتائج"
            },
            dir: 'rtl'
        });
        
        // Select2 للدواء
        $('.js-medication-select').select2({
            placeholder: "ابحث عن الدواء...",
            allowClear: true,
            width: '100%',
            language: {
                inputTooShort: () => "أدخل حرفًا واحدًا على الأقل للبحث",
                searching: () => "جارٍ البحث...",
                noResults: () => "لا توجد نتائج"
            },
            dir: 'rtl'
        });
        
        // Select2 للجرعة
        $('.js-dosage-select').select2({
            placeholder: "اختر الجرعة...",
            allowClear: true,
            width: '100%',
            language: {
                inputTooShort: () => "اكتب للبحث",
                searching: () => "جارٍ البحث...",
                noResults: () => "لا توجد نتائج"
            },
            dir: 'rtl'
        });
        
        // Select2 لعدد المرات
        $('.js-frequency-select').select2({
            placeholder: "اختر التكرار...",
            allowClear: true,
            width: '100%',
            language: {
                inputTooShort: () => "اكتب للبحث",
                searching: () => "جارٍ البحث...",
                noResults: () => "لا توجد نتائج"
            },
            dir: 'rtl'
        });
        
        // Select2 للتعليمات
        $('.js-instructions-select').select2({
            placeholder: "اختر التعليمات...",
            allowClear: true,
            width: '100%',
            language: {
                inputTooShort: () => "اكتب للبحث",
                searching: () => "جارٍ البحث...",
                noResults: () => "لا توجد نتائج"
            },
            dir: 'rtl'
        });
    }
});

// ===== أدوية ديناميكية =====
let medicationIndex = 1;

function addMedicationRow() {
    const container = document.getElementById('medications-container');
    const newItem = document.createElement('div');
    newItem.className = 'medication-item mb-3 border p-3 rounded position-relative';
    newItem.innerHTML = `
        <button type="button" class="btn btn-sm btn-danger position-absolute" 
                style="top: 3px; left: 10px; z-index: 10;" 
                onclick="removeMedicationRow(this)" title="حذف الدواء">
            <i class="fas fa-times"></i>
        </button>
        <div class="row g-2">
            <div class="col-md-3">
                <label class="form-label">اختر الدواء</label>
                <select name="medications[${medicationIndex}][id]" class="form-select js-medication-select" required>
                    <option value="">اختر الدواء</option>
                    @foreach($medications as $medication)
                        <option value="{{ $medication->id }}">{{ $medication->medication_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <label class="form-label mb-0">الجرعة</label>
                    <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" onclick="addDosageOption(${medicationIndex})" title="إضافة جرعة جديدة">
                        <i class="fas fa-plus"></i>
                    </button>
                </div>
                <select name="medications[${medicationIndex}][dosage]" class="form-select js-dosage-select" required>
                    <option value="">اختر الجرعة</option>
                    <option value="125 ملغ">125 ملغ</option>
                    <option value="250 ملغ">250 ملغ</option>
                    <option value="500 ملغ">500 ملغ</option>
                    <option value="750 ملغ">750 ملغ</option>
                    <option value="1000 ملغ">1000 ملغ</option>
                    <option value="1 ملغ">1 ملغ</option>
                    <option value="2 ملغ">2 ملغ</option>
                    <option value="5 ملغ">5 ملغ</option>
                    <option value="10 ملغ">10 ملغ</option>
                    <option value="20 ملغ">20 ملغ</option>
                    <option value="1 جرعة">1 جرعة</option>
                    <option value="2 جرعة">2 جرعة</option>
                    <option value="نصف جرعة">نصف جرعة</option>
                    <option value="ربع جرعة">ربع جرعة</option>
                    <option value="ثلاثة أرباع الجرعة">ثلاثة أرباع الجرعة</option>
                </select>
            </div>
            <div class="col-md-2">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <label class="form-label mb-0">عدد المرات</label>
                    <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" onclick="addFrequencyOption(${medicationIndex})" title="إضافة تكرار جديد">
                        <i class="fas fa-plus"></i>
                    </button>
                </div>
                <select name="medications[${medicationIndex}][frequency]" class="form-select js-frequency-select" required>
                    <option value="">اختر التكرار</option>
                    <option value="مرة واحدة يومياً">مرة واحدة يومياً</option>
                    <option value="مرتين يومياً">مرتين يومياً</option>
                    <option value="3 مرات يومياً">3 مرات يومياً</option>
                    <option value="4 مرات يومياً">4 مرات يومياً</option>
                    <option value="كل 6 ساعات">كل 6 ساعات</option>
                    <option value="كل 8 ساعات">كل 8 ساعات</option>
                    <option value="كل 12 ساعة">كل 12 ساعة</option>
                    <option value="عند الحاجة">عند الحاجة</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">المدة (أيام)</label>
                <input type="number" name="medications[${medicationIndex}][duration]" class="form-control" min="1" max="365" required>
            </div>
            <div class="col-md-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <label class="form-label mb-0">التعليمات</label>
                    <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" onclick="addInstructionOption(${medicationIndex})" title="إضافة تعليمات جديدة">
                        <i class="fas fa-plus"></i>
                    </button>
                </div>
                <select name="medications[${medicationIndex}][instructions]" class="form-select js-instructions-select">
                    <option value="">اختر التعليمات</option>
                    <option value="قبل الأكل">قبل الأكل</option>
                    <option value="بعد الأكل">بعد الأكل</option>
                    <option value="مع الأكل">مع الأكل</option>
                    <option value="على معدة فارغة">على معدة فارغة</option>
                    <option value="قبل النوم">قبل النوم</option>
                    <option value="عند الاستيقاظ">عند الاستيقاظ</option>
                    <option value="مع كمية كبيرة من الماء">مع كمية كبيرة من الماء</option>
                </select>
            </div>
        </div>
    `;
    container.appendChild(newItem);
    medicationIndex++;

    // تفعيل Select2 للعناصر الجديدة
    if (typeof $ !== 'undefined' && $.fn.select2) {
        $(newItem).find('.js-medication-select').select2({
            placeholder: "ابحث عن الدواء...",
            allowClear: true,
            width: '100%',
            language: {
                inputTooShort: () => "أدخل حرفًا واحدًا على الأقل للبحث",
                searching: () => "جارٍ البحث...",
                noResults: () => "لا توجد نتائج"
            },
            dir: 'rtl'
        });
        
        $(newItem).find('.js-dosage-select').select2({
            placeholder: "اختر الجرعة...",
            allowClear: true,
            width: '100%',
            language: {
                inputTooShort: () => "اكتب للبحث",
                searching: () => "جارٍ البحث...",
                noResults: () => "لا توجد نتائج"
            },
            dir: 'rtl'
        });
        
        $(newItem).find('.js-frequency-select').select2({
            placeholder: "اختر التكرار...",
            allowClear: true,
            width: '100%',
            language: {
                inputTooShort: () => "اكتب للبحث",
                searching: () => "جارٍ البحث...",
                noResults: () => "لا توجد نتائج"
            },
            dir: 'rtl'
        });
        
        $(newItem).find('.js-instructions-select').select2({
            placeholder: "اختر التعليمات...",
            allowClear: true,
            width: '100%',
            language: {
                inputTooShort: () => "اكتب للبحث",
                searching: () => "جارٍ البحث...",
                noResults: () => "لا توجد نتائج"
            },
            dir: 'rtl'
        });
    }
}

function removeMedicationRow(button) {
    const container = document.getElementById('medications-container');
    if (container.children.length > 1) {
        button.closest('.medication-item').remove();
    } else {
        alert('يجب أن تحتوي الروشتة على دواء واحد على الأقل');
    }
}

function addDosageOption(index) {
    const newValue = prompt('أدخل جرعة جديدة:');
    if (newValue && newValue.trim() !== '') {
        const trimmedValue = newValue.trim();
        const select = document.querySelector(`select[name="medications[${index}][dosage]"]`);
        
        // التحقق من عدم تكرار القيمة
        let optionExists = false;
        for (let i = 0; i < select.options.length; i++) {
            if (select.options[i].value === trimmedValue) {
                optionExists = true;
                break;
            }
        }
        
        if (!optionExists) {
            const option = new Option(trimmedValue, trimmedValue);
            select.add(option);
        }
        
        // تحديد القيمة الجديدة
        select.value = trimmedValue;
        
        // تحديث Select2 إذا كان متوفرًا
        if (typeof $ !== 'undefined' && $.fn.select2) {
            $(select).trigger('change');
        }
    }
}

function addFrequencyOption(index) {
    const newValue = prompt('أدخل تكرار جديد:');
    if (newValue && newValue.trim() !== '') {
        const trimmedValue = newValue.trim();
        const select = document.querySelector(`select[name="medications[${index}][frequency]"]`);
        
        // التحقق من عدم تكرار القيمة
        let optionExists = false;
        for (let i = 0; i < select.options.length; i++) {
            if (select.options[i].value === trimmedValue) {
                optionExists = true;
                break;
            }
        }
        
        if (!optionExists) {
            const option = new Option(trimmedValue, trimmedValue);
            select.add(option);
        }
        
        // تحديد القيمة الجديدة
        select.value = trimmedValue;
        
        // تحديث Select2 إذا كان متوفرًا
        if (typeof $ !== 'undefined' && $.fn.select2) {
            $(select).trigger('change');
        }
    }
}

function addInstructionOption(index) {
    const newValue = prompt('أدخل تعليمات جديدة:');
    if (newValue && newValue.trim() !== '') {
        const trimmedValue = newValue.trim();
        const select = document.querySelector(`select[name="medications[${index}][instructions]"]`);
        
        // التحقق من عدم تكرار القيمة
        let optionExists = false;
        for (let i = 0; i < select.options.length; i++) {
            if (select.options[i].value === trimmedValue) {
                optionExists = true;
                break;
            }
        }
        
        if (!optionExists) {
            const option = new Option(trimmedValue, trimmedValue);
            select.add(option);
        }
        
        // تحديد القيمة الجديدة
        select.value = trimmedValue;
        
        // تحديث Select2 إذا كان متوفرًا
        if (typeof $ !== 'undefined' && $.fn.select2) {
            $(select).trigger('change');
        }
    }
}

// ===== جلب الأوقات المتاحة لموعد المراجعة =====
document.addEventListener('DOMContentLoaded', function () {
    const appointmentSelect = document.getElementById('appointment_id');
    const followupDate = document.getElementById('followup_date');
    const followupTime = document.getElementById('followup_time');
    const loadingSlots = document.getElementById('loading_slots');

    // اضبط أقل تاريخ اليوم
    const today = new Date().toISOString().split('T')[0];
    followupDate.min = today;

    function resetTimes() {
        followupTime.innerHTML = '<option value="">اختر الوقت</option>';
        followupTime.disabled = true;
    }

    function renderSlots(slots) {
        followupTime.innerHTML = '<option value="">اختر الوقت</option>';

        if (!slots || slots.length === 0) {
            const opt = document.createElement('option');
            opt.value = '';
            opt.textContent = 'لا توجد أوقات متاحة';
            followupTime.appendChild(opt);
            followupTime.disabled = true;
            return;
        }

        // دعم الشكلين: مصفوفة سلاسل أو كائنات {time, display}
        slots.forEach(s => {
            const opt = document.createElement('option');
            if (typeof s === 'string') {
                opt.value = s;
                opt.textContent = s;
            } else {
                opt.value = s.time ?? s.display ?? '';
                opt.textContent = s.display ?? s.time ?? '';
            }
            followupTime.appendChild(opt);
        });

        followupTime.disabled = false;
    }

    function loadAvailableSlots() {
        const selectedOption = appointmentSelect.options[appointmentSelect.selectedIndex];
        const doctorId = selectedOption ? selectedOption.getAttribute('data-doctor-id') : null;
        const date = followupDate.value;

        if (!doctorId || !date) {
            resetTimes();
            return;
        }

        loadingSlots.style.display = 'block';
        followupTime.disabled = true;
        followupTime.innerHTML = '<option value="">جاري التحميل...</option>';

        const url = "{{ route('admin.appointments.available-slots') }}" + `?doctor_id=${doctorId}&date=${date}`;

        fetch(url)
            .then(res => {
                if (!res.ok) throw new Error('Network error');
                return res.json();
            })
            .then(data => {
                loadingSlots.style.display = 'none';
                // يدعم استجابة مثل {slots: [...] } أو مباشرة [...]
                const slots = Array.isArray(data) ? data : (data.slots || []);
                renderSlots(slots);
            })
            .catch(err => {
                console.error('Error loading slots:', err);
                loadingSlots.style.display = 'none';
                followupTime.disabled = false;
                followupTime.innerHTML = '<option value="">حدث خطأ في جلب الأوقات</option>';
                alert('حدث خطأ أثناء تحميل الأوقات المتاحة. يرجى المحاولة مرة أخرى.');
            });
    }

    // عند تغيير الموعد أو التاريخ
    appointmentSelect.addEventListener('change', function () {
        if (followupDate.value) {
            loadAvailableSlots();
        } else {
            resetTimes();
        }
    });

    followupDate.addEventListener('change', function () {
        if (appointmentSelect.value) {
            loadAvailableSlots();
        } else {
            alert('يرجى اختيار الموعد أولاً');
            resetTimes();
        }
    });

    // بدايةً عطّل الأوقات
    resetTimes();
});
</script>

<style>
/* تحسينات بسيطة */
.card-header {
    background-color: #f8f9fa;
}
.medication-item .btn-danger {
    opacity: 0.9;
}
.select2-container { width: 100% !important; }
</style>
@endsection
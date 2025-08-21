@extends('layouts.admin')

@section('content')
@php
    use \Carbon\Carbon;
    $followupDateValue = $prescription->followup_date ? Carbon::parse($prescription->followup_date)->format('Y-m-d') : '';
    $followupTimeValue = $prescription->followup_date ? Carbon::parse($prescription->followup_date)->format('H:i') : '';
@endphp

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4><i class="fas fa-prescription"></i> تعديل الروشته #{{ $prescription->id }}</h4>
                    <a href="{{ route('admin.prescriptions.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-right"></i> رجوع
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.prescriptions.update', $prescription) }}" method="POST" id="prescriptionForm">
                        @csrf
                        @method('PUT')

                        {{-- اختيار الموعد (مهم: اضفنا data-doctor-id لكل خيار) --}}
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="appointment_id" class="form-label">اختر الموعد</label>
                                    <select name="appointment_id" id="appointment_id" class="form-select js-appointment-select" required>
                                        <option value="">اختر الموعد</option>
                                        @foreach($appointments as $appointment)
                                            <option value="{{ $appointment->id }}"
                                                    data-doctor-id="{{ $appointment->doctor_id }}"
                                                    {{ $appointment->id == $prescription->appointment_id ? 'selected' : '' }}>
                                                #{{ $appointment->id }} - {{ $appointment->patient->user->name }} -
                                                {{ $appointment->doctor->user->name }} -
                                                {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('Y-m-d H:i') }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="text-muted d-block mt-1">سيتم استخدام الطبيب المرتبط بهذا الموعد لحساب أوقات المراجعة المتاحة.</small>
                                </div>
                            </div>
                        </div>

                        {{-- ملاحظات --}}
                        <div class="mb-4">
                            <label for="notes" class="form-label">ملاحظات الطبيب</label>
                            <textarea name="notes" id="notes" class="form-control" rows="3">{{ old('notes', $prescription->notes) }}</textarea>
                        </div>

                        <!-- قسم موعد المراجعة -->
                        <div class="card bg-light mb-4">
                            <div class="card-header">
                                <h5><i class="fas fa-calendar-check"></i> موعد المراجعة القادم</h5>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <!-- تاريخ -->
                                    <div class="col-md-4">
                                        <label for="followup_date" class="form-label">تاريخ المراجعة</label>
                                        <input type="date" name="followup_date" id="followup_date" class="form-control"
                                               value="{{ old('followup_date', $followupDateValue) }}">
                                    </div>

                                    <!-- وقت (أوقات متاحة) -->
                                    <div class="col-md-4">
                                        <label for="followup_time" class="form-label">وقت المراجعة (الأوقات المتاحة)</label>
                                        <select name="followup_time" id="followup_time" class="form-select" disabled>
                                            <option value="">اختر الوقت</option>
                                        </select>
                                        <div id="loading_slots" class="text-muted mt-2" style="display:none;">
                                            <i class="fas fa-spinner fa-spin"></i> جاري تحميل الأوقات المتاحة...
                                        </div>
                                    </div>

                                    <!-- سبب المراجعة -->
                                    <div class="col-md-4">
                                        <label for="followup_reason" class="form-label">سبب المراجعة</label>
                                        <input type="text" name="followup_reason" id="followup_reason" class="form-control"
                                               value="{{ old('followup_reason', $prescription->followup_reason) }}"
                                               placeholder="مثال: متابعة التحاليل، إعادة الكشف">
                                    </div>
                                </div>
                                <div class="mt-2">
                                    <small class="text-info">
                                        <i class="fas fa-info-circle"></i>
                                        الأوقات المعروضة تحسب وفق جدول عمل الطبيب المرتبط بالموعد.
                                    </small>
                                </div>
                            </div>
                        </div>

                        <!-- قسم الأدوية -->
                        <div class="card mb-4">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5><i class="fas fa-pills"></i> الأدوية الموصوفة</h5>
                                <button type="button" class="btn btn-sm btn-primary" onclick="addMedicationRow()">
                                    <i class="fas fa-plus"></i> إضافة دواء آخر
                                </button>
                            </div>
                            <div class="card-body">
                                <div id="medications-container">
                                    @foreach($prescription->medications as $index => $medication)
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
                                                <select name="medications[{{ $index }}][medication_id]" class="form-select js-medication-select" required>
                                                    <option value="">اختر الدواء</option>
                                                    @foreach($medications as $med)
                                                        <option value="{{ $med->id }}" {{ $medication->id == $med->id ? 'selected' : '' }}>
                                                            {{ $med->medication_name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="col-md-2">
                                                <div class="d-flex justify-content-between align-items-center mb-1">
                                                    <label class="form-label mb-0">الجرعة</label>
                                                    <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" onclick="addDosageOption({{ $index }})" title="إضافة جرعة جديدة">
                                                        <i class="fas fa-plus"></i>
                                                    </button>
                                                </div>
                                                <select name="medications[{{ $index }}][dosage]" class="form-select js-dosage-select" required>
                                                    @php $dosage = old('medications.' . $index . '.dosage', optional($medication->pivot)->dosage); @endphp
                                                    <option value="">اختر الجرعة</option>
                                                    <option value="125 ملغ" {{ $dosage == '125 ملغ' ? 'selected' : '' }}>125 ملغ</option>
                                                    <option value="250 ملغ" {{ $dosage == '250 ملغ' ? 'selected' : '' }}>250 ملغ</option>
                                                    <option value="500 ملغ" {{ $dosage == '500 ملغ' ? 'selected' : '' }}>500 ملغ</option>
                                                    <option value="750 ملغ" {{ $dosage == '750 ملغ' ? 'selected' : '' }}>750 ملغ</option>
                                                    <option value="1000 ملغ" {{ $dosage == '1000 ملغ' ? 'selected' : '' }}>1000 ملغ</option>
                                                    <option value="1 ملغ" {{ $dosage == '1 ملغ' ? 'selected' : '' }}>1 ملغ</option>
                                                    <option value="2 ملغ" {{ $dosage == '2 ملغ' ? 'selected' : '' }}>2 ملغ</option>
                                                    <option value="5 ملغ" {{ $dosage == '5 ملغ' ? 'selected' : '' }}>5 ملغ</option>
                                                    <option value="10 ملغ" {{ $dosage == '10 ملغ' ? 'selected' : '' }}>10 ملغ</option>
                                                    <option value="20 ملغ" {{ $dosage == '20 ملغ' ? 'selected' : '' }}>20 ملغ</option>
                                                    <option value="1 جرعة" {{ $dosage == '1 جرعة' ? 'selected' : '' }}>1 جرعة</option>
                                                    <option value="2 جرعة" {{ $dosage == '2 جرعة' ? 'selected' : '' }}>2 جرعة</option>
                                                    <option value="نصف جرعة" {{ $dosage == 'نصف جرعة' ? 'selected' : '' }}>نصف جرعة</option>
                                                    <option value="ربع جرعة" {{ $dosage == 'ربع جرعة' ? 'selected' : '' }}>ربع جرعة</option>
                                                    <option value="ثلاثة أرباع الجرعة" {{ $dosage == 'ثلاثة أرباع الجرعة' ? 'selected' : '' }}>ثلاثة أرباع الجرعة</option>
                                                </select>
                                            </div>

                                            <div class="col-md-2">
                                                <div class="d-flex justify-content-between align-items-center mb-1">
                                                    <label class="form-label mb-0">عدد المرات</label>
                                                    <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" onclick="addFrequencyOption({{ $index }})" title="إضافة تكرار جديد">
                                                        <i class="fas fa-plus"></i>
                                                    </button>
                                                </div>
                                                <select name="medications[{{ $index }}][frequency]" class="form-select js-frequency-select" required>
                                                    @php $freq = old('medications.' . $index . '.frequency', optional($medication->pivot)->frequency); @endphp
                                                    <option value="">اختر التكرار</option>
                                                    <option value="مرة واحدة يومياً" {{ $freq == 'مرة واحدة يومياً' ? 'selected' : '' }}>مرة واحدة يومياً</option>
                                                    <option value="مرتين يومياً" {{ $freq == 'مرتين يومياً' ? 'selected' : '' }}>مرتين يومياً</option>
                                                    <option value="3 مرات يومياً" {{ $freq == '3 مرات يومياً' ? 'selected' : '' }}>3 مرات يومياً</option>
                                                    <option value="4 مرات يومياً" {{ $freq == '4 مرات يومياً' ? 'selected' : '' }}>4 مرات يومياً</option>
                                                    <option value="كل 6 ساعات" {{ $freq == 'كل 6 ساعات' ? 'selected' : '' }}>كل 6 ساعات</option>
                                                    <option value="كل 8 ساعات" {{ $freq == 'كل 8 ساعات' ? 'selected' : '' }}>كل 8 ساعات</option>
                                                    <option value="كل 12 ساعة" {{ $freq == 'كل 12 ساعة' ? 'selected' : '' }}>كل 12 ساعة</option>
                                                    <option value="عند الحاجة" {{ $freq == 'عند الحاجة' ? 'selected' : '' }}>عند الحاجة</option>
                                                </select>
                                            </div>

                                            <div class="col-md-2">
                                                <label class="form-label">المدة (أيام)</label>
                                                <input type="number" name="medications[{{ $index }}][duration]" class="form-control"
                                                       value="{{ old('medications.' . $index . '.duration', optional($medication->pivot)->duration_days) }}" min="1" max="365" required>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="d-flex justify-content-between align-items-center mb-1">
                                                    <label class="form-label mb-0">التعليمات</label>
                                                    <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" onclick="addInstructionOption({{ $index }})" title="إضافة تعليمات جديدة">
                                                        <i class="fas fa-plus"></i>
                                                    </button>
                                                </div>
                                                <select name="medications[{{ $index }}][instructions]" class="form-select js-instructions-select">
                                                    @php $ins = old('medications.' . $index . '.instructions', optional($medication->pivot)->instructions); @endphp
                                                    <option value="">اختر التعليمات</option>
                                                    <option value="قبل الأكل" {{ $ins == 'قبل الأكل' ? 'selected' : '' }}>قبل الأكل</option>
                                                    <option value="بعد الأكل" {{ $ins == 'بعد الأكل' ? 'selected' : '' }}>بعد الأكل</option>
                                                    <option value="مع الأكل" {{ $ins == 'مع الأكل' ? 'selected' : '' }}>مع الأكل</option>
                                                    <option value="على معدة فارغة" {{ $ins == 'على معدة فارغة' ? 'selected' : '' }}>على معدة فارغة</option>
                                                    <option value="قبل النوم" {{ $ins == 'قبل النوم' ? 'selected' : '' }}>قبل النوم</option>
                                                    <option value="عند الاستيقاظ" {{ $ins == 'عند الاستيقاظ' ? 'selected' : '' }}>عند الاستيقاظ</option>
                                                    <option value="مع كمية كبيرة من الماء" {{ $ins == 'مع كمية كبيرة من الماء' ? 'selected' : '' }}>مع كمية كبيرة من الماء</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- الأزرار -->
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.prescriptions.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-right"></i> رجوع
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save"></i> تحديث الروشته
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// ===== Select2 للحقول =====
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
let medicationIndex = {{ count($prescription->medications) }};

function addMedicationRow() {
    const container = document.getElementById('medications-container');
    const newItem = document.createElement('div');
    newItem.className = 'medication-item mb-3 border p-3 rounded position-relative';
    newItem.innerHTML = `
        <button type="button" class="btn btn-sm btn-danger position-absolute"
                style="top: 5px; left: 10px; z-index: 10;"
                onclick="removeMedicationRow(this)"
                title="حذف الدواء">
            <i class="fas fa-times"></i>
        </button>
        <div class="row g-2">
            <div class="col-md-3">
                <label class="form-label">اختر الدواء</label>
                <select name="medications[${medicationIndex}][medication_id]" class="form-select js-medication-select" required>
                    <option value="">اختر الدواء</option>
                    @foreach($medications as $med)
                        <option value="{{ $med->id }}">{{ $med->medication_name }}</option>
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
    // عناصر
    const appointmentSelect = document.getElementById('appointment_id');
    const followupDateInput = document.getElementById('followup_date');
    const followupTimeSelect = document.getElementById('followup_time');
    const loadingSlots = document.getElementById('loading_slots');

    // قيم محفوظة (من السيرفر)
    const initialFollowupTime = "{{ $followupTimeValue }}"; // صيغة 24 ساعة 'HH:mm' أو فارغة

    // min لتاريخ اليوم
    const today = new Date().toISOString().split('T')[0];
    if (followupDateInput) followupDateInput.min = today;

    function resetTimes() {
        followupTimeSelect.innerHTML = '<option value="">اختر الوقت</option>';
        followupTimeSelect.disabled = true;
    }

    function renderSlots(slots) {
        followupTimeSelect.innerHTML = '<option value="">اختر الوقت</option>';

        if (!slots || slots.length === 0) {
            const opt = document.createElement('option');
            opt.value = '';
            opt.textContent = 'لا توجد أوقات متاحة';
            followupTimeSelect.appendChild(opt);
            followupTimeSelect.disabled = true;
            return;
        }

        slots.forEach(s => {
            const option = document.createElement('option');
            if (typeof s === 'string') {
                option.value = s;
                option.textContent = s;
            } else {
                option.value = s.time ?? s.display ?? '';
                option.textContent = s.display ?? s.time ?? '';
            }
            followupTimeSelect.appendChild(option);
        });

        followupTimeSelect.disabled = false;

        // حاول نختار الوقت المحفوظ إذا موجود (مطابقة نصية أو بقيمة)
        if (initialFollowupTime) {
            // تحضير صيغ للمطابقة: 24h و 12h AM/PM
            const parts = initialFollowupTime.split(':');
            const hh = parseInt(parts[0] || '0', 10);
            const mm = parts[1] || '00';
            const follow24 = (hh < 10 ? '0' + hh : hh) + ':' + mm; // e.g. "09:30"
            // 12-hour format e.g. "9:30 AM"
            const hour12 = ((hh + 11) % 12 + 1);
            const ampm = hh >= 12 ? 'PM' : 'AM';
            const follow12 = hour12 + ':' + mm + ' ' + ampm;

            // loop options
            for (let i = 0; i < followupTimeSelect.options.length; i++) {
                const opt = followupTimeSelect.options[i];
                const txt = (opt.textContent || opt.innerText).trim();
                const val = (opt.value || '').trim();

                if (val === initialFollowupTime || txt.includes(follow24) || txt.includes(follow12)) {
                    opt.selected = true;
                    break;
                }
            }
        }
    }

    function loadAvailableSlots() {
        const selected = appointmentSelect.options[appointmentSelect.selectedIndex];
        const doctorId = selected ? selected.getAttribute('data-doctor-id') : null;
        const date = followupDateInput.value;

        if (!doctorId || !date) {
            resetTimes();
            return;
        }

        loadingSlots.style.display = 'block';
        followupTimeSelect.disabled = true;
        followupTimeSelect.innerHTML = '<option value="">جاري التحميل...</option>';

        const url = "{{ route('admin.appointments.available-slots') }}" + `?doctor_id=${doctorId}&date=${date}`;

        fetch(url)
            .then(res => {
                if (!res.ok) throw new Error('Network response not ok');
                return res.json();
            })
            .then(data => {
                loadingSlots.style.display = 'none';
                const slots = Array.isArray(data) ? data : (data.slots || []);
                renderSlots(slots);
            })
            .catch(err => {
                console.error('Error loading slots:', err);
                loadingSlots.style.display = 'none';
                followupTimeSelect.disabled = false;
                followupTimeSelect.innerHTML = '<option value="">حدث خطأ في جلب الأوقات</option>';
                alert('حدث خطأ أثناء تحميل الأوقات المتاحة. تحقق من الـ route أو السيرفر.');
            });
    }

    // أحداث
    appointmentSelect.addEventListener('change', function () {
        // إذا كان هناك تاريخ محدد نحمله مباشرة
        if (followupDateInput.value) loadAvailableSlots();
    });

    followupDateInput.addEventListener('change', function () {
        if (!appointmentSelect.value) {
            alert('يرجى اختيار الموعد أولاً');
            resetTimes();
            return;
        }
        loadAvailableSlots();
    });

    // عند التحميل: حاول تحميل السلوات إذا كان هناك تاريخ محفوظ
    if (followupDateInput.value && appointmentSelect.value) {
        loadAvailableSlots();
    } else {
        resetTimes();
    }
});
</script>

<style>
.select2-container { width:100% !important; }
.medication-item .btn-danger { opacity: 0.95; }
</style>
@endsection
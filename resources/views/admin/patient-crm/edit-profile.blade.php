@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4><i class="fas fa-user-edit"></i> تعديل ملف المريض: {{ $patient->user->name }}</h4>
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

                    @if(session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form action="{{ route('admin.patient-crm.updateProfile', $patient) }}" method="POST">
                        @csrf
                        <!-- ✅ تمت إزالة @method('PUT') -->

                        <div class="row">
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header bg-primary text-white">
                                        <h5>معلومات الطبيب المفضل</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label for="preferred_doctor" class="form-label">الطبيب المفضل</label>
                                            <select name="preferred_doctor" id="preferred_doctor" class="form-select">
                                                <option value="">اختر طبيب</option>
                                                @foreach($doctors as $doctor)
                                                    <option value="{{ $doctor->id }}" 
                                                            {{ old('preferred_doctor', $patient->crm->preferred_doctor ?? '') == $doctor->id ? 'selected' : '' }}>
                                                        {{ $doctor->user->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label for="preferred_time" class="form-label">الوقت المفضل</label>
                                            <input type="text" name="preferred_time" id="preferred_time" 
                                                   class="form-control" 
                                                   value="{{ old('preferred_time', $patient->crm->preferred_time ?? '') }}"
                                                   placeholder="مثال: صباحاً، مساءً، إلخ">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header bg-success text-white">
                                        <h5>معلومات التواصل والطوارئ</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label for="emergency_contact" class="form-label">جهة الاتصال الطارئة</label>
                                            <input type="text" name="emergency_contact" id="emergency_contact" 
                                                   class="form-control" 
                                                   value="{{ old('emergency_contact', $patient->crm->emergency_contact ?? $patient->emergency_contact ?? '') }}"
                                                   placeholder="اسم ورقم الهاتف">
                                        </div>

                                        <div class="mb-3">
                                            <label for="insurance_info" class="form-label">معلومات التأمين</label>
                                            <input type="text" name="insurance_info" id="insurance_info" 
                                                   class="form-control" 
                                                   value="{{ old('insurance_info', $patient->crm->insurance_info ?? $patient->insurance_info ?? '') }}"
                                                   placeholder="شركة التأمين ورقم البطاقة">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header bg-warning text-white">
                                        <h5>المعلومات الطبية</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <label for="allergies" class="form-label">الحساسيات</label>
                                                <button type="button" class="btn btn-sm btn-success" onclick="promptAddAllergy()">
                                                    <i class="fas fa-plus"></i> إضافة حساسية
                                                </button>
                                            </div>
                                            <select name="allergies[]" id="allergies" class="form-select" multiple>
                                                <option value="peanuts" {{ in_array('peanuts', old('allergies', $patient->crm->allergies ?? $patient->allergies ?? [])) ? 'selected' : '' }}>الفول السوداني</option>
                                                <option value="shellfish" {{ in_array('shellfish', old('allergies', $patient->crm->allergies ?? $patient->allergies ?? [])) ? 'selected' : '' }}>القشريات</option>
                                                <option value="dairy" {{ in_array('dairy', old('allergies', $patient->crm->allergies ?? $patient->allergies ?? [])) ? 'selected' : '' }}>الألبان</option>
                                                <option value="eggs" {{ in_array('eggs', old('allergies', $patient->crm->allergies ?? $patient->allergies ?? [])) ? 'selected' : '' }}>البيض</option>
                                                <option value="medication" {{ in_array('medication', old('allergies', $patient->crm->allergies ?? $patient->allergies ?? [])) ? 'selected' : '' }}>أدوية معينة</option>
                                                <option value="other" {{ in_array('other', old('allergies', $patient->crm->allergies ?? $patient->allergies ?? [])) ? 'selected' : '' }}>أخرى</option>
                                            </select>
                                            <small class="text-muted">يمكنك اختيار أكثر من حساسية مع الاستمرار في الضغط على Ctrl</small>
                                        </div>

                                        <div class="mb-3">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <label for="chronic_conditions" class="form-label">الحالات المزمنة</label>
                                                <button type="button" class="btn btn-sm btn-success" onclick="promptAddChronicCondition()">
                                                    <i class="fas fa-plus"></i> إضافة حالة
                                                </button>
                                            </div>
                                            <select name="chronic_conditions[]" id="chronic_conditions" class="form-select" multiple>
                                                <option value="diabetes" {{ in_array('diabetes', old('chronic_conditions', $patient->crm->chronic_conditions ?? $patient->chronic_conditions ?? [])) ? 'selected' : '' }}>السكري</option>
                                                <option value="hypertension" {{ in_array('hypertension', old('chronic_conditions', $patient->crm->chronic_conditions ?? $patient->chronic_conditions ?? [])) ? 'selected' : '' }}>ارتفاع ضغط الدم</option>
                                                <option value="asthma" {{ in_array('asthma', old('chronic_conditions', $patient->crm->chronic_conditions ?? $patient->chronic_conditions ?? [])) ? 'selected' : '' }}>الربو</option>
                                                <option value="heart_disease" {{ in_array('heart_disease', old('chronic_conditions', $patient->crm->chronic_conditions ?? $patient->chronic_conditions ?? [])) ? 'selected' : '' }}>أمراض القلب</option>
                                                <option value="thyroid" {{ in_array('thyroid', old('chronic_conditions', $patient->crm->chronic_conditions ?? $patient->chronic_conditions ?? [])) ? 'selected' : '' }}>مشاكل الغدة الدرقية</option>
                                                <option value="other" {{ in_array('other', old('chronic_conditions', $patient->crm->chronic_conditions ?? $patient->chronic_conditions ?? [])) ? 'selected' : '' }}>أخرى</option>
                                            </select>
                                            <small class="text-muted">يمكنك اختيار أكثر من حالة مزمنة مع الاستمرار في الضغط على Ctrl</small>
                                        </div>

                                        <div class="mb-3">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <label for="family_history" class="form-label">التاريخ العائلي للأمراض</label>
                                                <button type="button" class="btn btn-sm btn-success" onclick="promptAddFamilyHistory()">
                                                    <i class="fas fa-plus"></i> إضافة مرض
                                                </button>
                                            </div>
                                            <select name="family_history[]" id="family_history" class="form-select" multiple>
                                                <option value="diabetes" {{ in_array('diabetes', old('family_history', $patient->crm->family_history ?? $patient->family_history ?? [])) ? 'selected' : '' }}>السكري</option>
                                                <option value="cancer" {{ in_array('cancer', old('family_history', $patient->crm->family_history ?? $patient->family_history ?? [])) ? 'selected' : '' }}>السرطان</option>
                                                <option value="heart_disease" {{ in_array('heart_disease', old('family_history', $patient->crm->family_history ?? $patient->family_history ?? [])) ? 'selected' : '' }}>أمراض القلب</option>
                                                <option value="hypertension" {{ in_array('hypertension', old('family_history', $patient->crm->family_history ?? $patient->family_history ?? [])) ? 'selected' : '' }}>ارتفاع ضغط الدم</option>
                                                <option value="mental_health" {{ in_array('mental_health', old('family_history', $patient->crm->family_history ?? $patient->family_history ?? [])) ? 'selected' : '' }}>مشاكل الصحة النفسية</option>
                                                <option value="other" {{ in_array('other', old('family_history', $patient->crm->family_history ?? $patient->family_history ?? [])) ? 'selected' : '' }}>أخرى</option>
                                            </select>
                                            <small class="text-muted">يمكنك اختيار أكثر من مرض مع الاستمرار في الضغط على Ctrl</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save"></i> حفظ التغييرات
                            </button>
                            <a href="{{ route('admin.patient-crm.show', $patient) }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> إلغاء
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// دالة لإضافة حساسية جديدة بإدخال الاسم
function promptAddAllergy() {
    const allergyName = prompt('أدخل اسم الحساسية الجديدة:');
    if (allergyName && allergyName.trim() !== '') {
        const input = document.getElementById('allergies');
        const newOption = document.createElement('option');
        const trimmedName = allergyName.trim();
        newOption.value = trimmedName;
        newOption.textContent = trimmedName;
        input.appendChild(newOption);
        
        // تحديد الخيار الجديد
        newOption.selected = true;
        
        // إضافة إلى قائمة الخيارات المحددة
        const selectedOptions = Array.from(input.selectedOptions);
        input.value = '';
        selectedOptions.forEach(option => option.selected = true);
        newOption.selected = true;
    }
}

// دالة لإضافة حالة مزمنة جديدة بإدخال الاسم
function promptAddChronicCondition() {
    const conditionName = prompt('أدخل اسم الحالة المزمنة الجديدة:');
    if (conditionName && conditionName.trim() !== '') {
        const input = document.getElementById('chronic_conditions');
        const newOption = document.createElement('option');
        const trimmedName = conditionName.trim();
        newOption.value = trimmedName;
        newOption.textContent = trimmedName;
        input.appendChild(newOption);
        
        // تحديد الخيار الجديد
        newOption.selected = true;
    }
}

// دالة لإضافة مرض عائلي جديد بإدخال الاسم
function promptAddFamilyHistory() {
    const diseaseName = prompt('أدخل اسم المرض العائلي الجديد:');
    if (diseaseName && diseaseName.trim() !== '') {
        const input = document.getElementById('family_history');
        const newOption = document.createElement('option');
        const trimmedName = diseaseName.trim();
        newOption.value = trimmedName;
        newOption.textContent = trimmedName;
        input.appendChild(newOption);
        
        // تحديد الخيار الجديد
        newOption.selected = true;
    }
}
</script>
@endsection